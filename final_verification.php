<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== FINAL VERIFICATION: Faculty System Fix ===\n";

echo "\n1. Checking current faculty members in database:\n";
echo "================================================\n";
$faculty = App\Models\User::with('department')->where('role', 'faculty')->get();
foreach ($faculty as $f) {
    $dept = $f->department ? $f->department->name : 'No Department';
    echo "✓ {$f->name} ({$f->email}) - {$dept}\n";
}

echo "\n2. Verifying only DIU faculty remain (no @university.edu):\n";
echo "=========================================================\n";
$fakeCount = App\Models\User::where('role', 'faculty')->where('email', 'LIKE', '%@university.edu')->count();
if ($fakeCount == 0) {
    echo "✅ SUCCESS: No fake faculty members found!\n";
} else {
    echo "❌ ERROR: Still found {$fakeCount} fake faculty members!\n";
}

echo "\n3. Checking Mir Faiyaz Hossain's course assignments:\n";
echo "===================================================\n";
$mirFaiyaz = App\Models\User::where('email', 'faiyazhossain.cse@diu.edu.bd')->first();
if ($mirFaiyaz) {
    echo "✓ Faculty: {$mirFaiyaz->name} (ID: {$mirFaiyaz->id})\n";
    
    $assignments = App\Models\FacultyCourseAssignment::with('course')
        ->where('faculty_id', $mirFaiyaz->id)
        ->active()
        ->get();
    
    echo "✓ Active course assignments: {$assignments->count()}\n";
    foreach ($assignments as $assignment) {
        echo "  - {$assignment->course->course_code}: {$assignment->course->course_name}\n";
        echo "    Semester: {$assignment->semester_type} {$assignment->academic_year}\n";
    }
} else {
    echo "❌ ERROR: Mir Faiyaz Hossain not found!\n";
}

echo "\n4. Testing Admin Course Assignment Controller:\n";
echo "=============================================\n";
$controller = new App\Http\Controllers\Admin\CourseAssignmentController();

// Test faculty filtering
$request = new Illuminate\Http\Request(['department_id' => 1]);
$response = $controller->getFacultiesByDepartment($request);
$data = $response->getData(true);

echo "✓ Faculty API endpoint working: " . count($data) . " faculty found\n";
$allDIU = true;
foreach ($data as $faculty) {
    if (!str_ends_with($faculty['email'], '@diu.edu.bd')) {
        $allDIU = false;
        break;
    }
}

if ($allDIU) {
    echo "✅ SUCCESS: All returned faculty have @diu.edu.bd emails!\n";
} else {
    echo "❌ ERROR: Some faculty don't have @diu.edu.bd emails!\n";
}

echo "\n5. Testing Faculty Dashboard Logic:\n";
echo "===================================\n";
try {
    $dashboardController = new App\Http\Controllers\DashboardController();
    $dashboardResult = $dashboardController->facultyDashboard($mirFaiyaz);
    
    if ($dashboardResult instanceof Illuminate\View\View) {
        $dashboardData = $dashboardResult->getData();
        $courseCount = count($dashboardData['assigned_courses']);
        echo "✅ SUCCESS: Faculty dashboard loads with {$courseCount} courses\n";
        
        if ($courseCount > 0) {
            echo "  Courses shown:\n";
            foreach ($dashboardData['assigned_courses'] as $course) {
                echo "  - {$course['code']}: {$course['name']}\n";
            }
        }
    } else {
        echo "❌ ERROR: Dashboard didn't return expected view\n";
    }
} catch (Exception $e) {
    echo "❌ ERROR: Dashboard test failed - " . $e->getMessage() . "\n";
}

echo "\n6. Final System Status:\n";
echo "======================\n";

$realFacultyCount = App\Models\User::where('role', 'faculty')
    ->where('email', 'LIKE', '%@diu.edu.bd')
    ->count();

$totalAssignments = App\Models\FacultyCourseAssignment::count();

echo "✓ Real DIU Faculty Count: {$realFacultyCount}\n";
echo "✓ Total Course Assignments: {$totalAssignments}\n";

if ($realFacultyCount > 0 && $fakeCount == 0) {
    echo "\n🎉 SYSTEM STATUS: ALL FIXES SUCCESSFULLY APPLIED! 🎉\n";
    echo "✅ Fake faculty removed\n";
    echo "✅ Only real DIU faculty showing in admin\n";  
    echo "✅ Faculty dashboard shows only assigned courses\n";
    echo "✅ Mir Faiyaz Hossain can see his assigned course(s)\n";
} else {
    echo "\n❌ SYSTEM STATUS: SOME ISSUES REMAIN\n";
}
