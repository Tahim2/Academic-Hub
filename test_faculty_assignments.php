<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== Testing Faculty Dashboard Logic ===\n";

// Get Mir Faiyaz Hossain (the real faculty)
$mirFaiyaz = App\Models\User::where('email', 'faiyazhossain.cse@diu.edu.bd')->first();

if (!$mirFaiyaz) {
    echo "ERROR: Mir Faiyaz Hossain not found!\n";
    exit;
}

echo "Faculty: {$mirFaiyaz->name} (ID: {$mirFaiyaz->id})\n";
echo "Email: {$mirFaiyaz->email}\n";
echo "Department: {$mirFaiyaz->department->name}\n\n";

// Get current assignments for this faculty
echo "=== Course Assignments for Mir Faiyaz Hossain ===\n";
$assignments = App\Models\FacultyCourseAssignment::with(['course', 'course.department'])
    ->where('faculty_id', $mirFaiyaz->id)
    ->active()
    ->get();

if ($assignments->count() > 0) {
    echo "Found {$assignments->count()} course assignment(s):\n";
    foreach ($assignments as $assignment) {
        echo "- {$assignment->course->course_code}: {$assignment->course->course_name}\n";
        echo "  Department: {$assignment->course->department->name}\n";
        echo "  Semester: {$assignment->semester_type} {$assignment->academic_year}\n";
        echo "  Active: " . ($assignment->is_active ? 'Yes' : 'No') . "\n\n";
    }
} else {
    echo "No course assignments found for this faculty.\n";
}

// Test current semester filter
echo "=== Current Semester Assignments ===\n";
$currentAssignments = App\Models\FacultyCourseAssignment::with(['course'])
    ->where('faculty_id', $mirFaiyaz->id)
    ->active()
    ->currentSemester()
    ->get();

if ($currentAssignments->count() > 0) {
    echo "Found {$currentAssignments->count()} current semester assignment(s):\n";
    foreach ($currentAssignments as $assignment) {
        echo "- {$assignment->course->course_code}: {$assignment->course->course_name}\n";
    }
} else {
    echo "No current semester assignments found.\n";
}

echo "\n=== Faculty Dashboard Test ===\n";
try {
    // Simulate the dashboard controller logic
    $controller = new App\Http\Controllers\DashboardController();
    
    // Mock authentication for testing
    App\Models\User::unguard();
    auth()->login($mirFaiyaz);
    
    echo "Testing faculty dashboard for: {$mirFaiyaz->name}\n";
    
    // This would be called by the dashboard
    $dashboardData = $controller->facultyDashboard($mirFaiyaz);
    
    if ($dashboardData instanceof Illuminate\View\View) {
        $data = $dashboardData->getData();
        echo "Dashboard loaded successfully!\n";
        echo "Assigned courses count: " . count($data['assigned_courses']) . "\n";
        
        if (count($data['assigned_courses']) > 0) {
            echo "Courses shown in dashboard:\n";
            foreach ($data['assigned_courses'] as $course) {
                echo "- {$course['code']}: {$course['name']}\n";
            }
        }
    }
    
} catch (Exception $e) {
    echo "Error testing dashboard: " . $e->getMessage() . "\n";
}
