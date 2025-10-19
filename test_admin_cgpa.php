<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Test Admin StudentController CGPA calculation
$controller = new App\Http\Controllers\Admin\StudentController();

// Get user with department
$user = App\Models\User::find(3);
if (!$user->department_id) {
    $dept = App\Models\Department::where('code', 'CSE')->first();
    if ($dept) {
        $user->department_id = $dept->id;
        $user->save();
    }
}

echo "Testing Admin Controller CGPA calculation for user: " . $user->name . "\n";
echo "Department ID: " . $user->department_id . "\n";

// Use reflection to call private method
$reflection = new ReflectionClass($controller);
$calculateCGPAMethod = $reflection->getMethod('calculateCGPA');
$calculateCGPAMethod->setAccessible(true);

$adminCgpa = $calculateCGPAMethod->invoke($controller, $user);
echo "Admin Controller CGPA: " . $adminCgpa . "\n";

// Compare with direct calculation
$studentCourses = App\Models\StudentCourse::where('user_id', 3)
    ->with('course')
    ->where('status', 'completed')
    ->get();

$totalCredits = 0;
$totalGradePoints = 0;

foreach ($studentCourses as $course) {
    $credits = $course->course->credits ?? 3;
    $totalCredits += $credits;
    $totalGradePoints += $credits * $course->grade_point;
}

$directCgpa = $totalCredits > 0 ? round($totalGradePoints / $totalCredits, 2) : 0.00;
echo "Direct calculation CGPA: " . $directCgpa . "\n";

echo "Match: " . ($adminCgpa == $directCgpa ? "YES" : "NO") . "\n";
