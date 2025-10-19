<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Course;
use App\Models\FacultyCourseAssignment;
use App\Models\Department;

echo "=== Database Connection Test ===\n";

try {
    // Test database connection
    $userCount = User::count();
    $courseCount = Course::count();
    $assignmentCount = FacultyCourseAssignment::count();
    $departmentCount = Department::count();
    
    echo "✓ Database connection successful!\n";
    echo "✓ Users: {$userCount}\n";
    echo "✓ Courses: {$courseCount}\n";
    echo "✓ Faculty Course Assignments: {$assignmentCount}\n";
    echo "✓ Departments: {$departmentCount}\n";
    
    echo "\n=== User Role Distribution ===\n";
    echo "Admin: " . User::where('role', 'admin')->count() . "\n";
    echo "Faculty: " . User::where('role', 'faculty')->count() . "\n";
    echo "Student: " . User::where('role', 'student')->count() . "\n";
    
    echo "\n=== Faculty Course Assignments ===\n";
    $assignments = FacultyCourseAssignment::with(['faculty', 'course'])->get();
    foreach ($assignments as $assignment) {
        $facultyName = $assignment->faculty->name ?? 'Unknown Faculty';
        $courseName = $assignment->course->course_code ?? 'Unknown Course';
        echo "- {$facultyName} teaches {$courseName}\n";
    }
    
    echo "\n✅ All database functionality is working properly!\n";
    echo "🚀 Ready to test the web application!\n";
    
} catch (Exception $e) {
    echo "❌ Database connection error: " . $e->getMessage() . "\n";
}
