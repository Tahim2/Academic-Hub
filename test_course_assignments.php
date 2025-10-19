<?php

// Simple test script to verify the course assignment system
require_once 'vendor/autoload.php';

// Load Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Course;
use App\Models\FacultyCourseAssignment;

echo "=== Faculty Course Assignment System Test ===\n\n";

// Test 1: Check if faculty users exist
echo "1. Checking faculty users...\n";
$facultyUsers = User::where('role', 'faculty')->count();
echo "   Found {$facultyUsers} faculty users\n\n";

// Test 2: Check if courses exist
echo "2. Checking courses...\n";
$courses = Course::count();
echo "   Found {$courses} courses\n\n";

// Test 3: Check if course assignments exist
echo "3. Checking faculty course assignments...\n";
$assignments = FacultyCourseAssignment::with(['faculty', 'course'])->get();
echo "   Found {$assignments->count()} assignments\n";

foreach ($assignments as $assignment) {
    $facultyName = $assignment->faculty->name ?? 'Unknown Faculty';
    $courseName = $assignment->course->course_code ?? 'Unknown Course';
    $semester = $assignment->full_semester;
    echo "   - {$facultyName} -> {$courseName} ({$semester})\n";
}

echo "\n4. Testing faculty dashboard data...\n";
$firstFaculty = User::where('role', 'faculty')->first();
if ($firstFaculty) {
    echo "   Testing with faculty: {$firstFaculty->name}\n";
    
    $facultyCourses = FacultyCourseAssignment::with('course')
        ->where('faculty_id', $firstFaculty->id)
        ->active()
        ->currentSemester()
        ->get();
    
    echo "   Faculty has {$facultyCourses->count()} assigned courses:\n";
    foreach ($facultyCourses as $course) {
        echo "     - {$course->course->course_code}: {$course->course->course_name}\n";
    }
} else {
    echo "   No faculty users found for testing\n";
}

echo "\n=== Test Complete ===\n";
