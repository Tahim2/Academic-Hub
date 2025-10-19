<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== TESTING VIEW STUDENTS FUNCTIONALITY ===\n\n";

// Test 1: Check if there are any course assignments for faculty
echo "1. Checking faculty course assignments...\n";
$assignments = \App\Models\FacultyCourseAssignment::with(['course', 'faculty'])
    ->where('is_active', true)
    ->get();

echo "   Found " . $assignments->count() . " active course assignments\n";

if ($assignments->count() > 0) {
    echo "   Sample assignments:\n";
    foreach ($assignments->take(3) as $assignment) {
        echo "   - Faculty: {$assignment->faculty->name} -> Course: {$assignment->course->course_code}\n";
    }
}

// Test 2: Check if there are any student enrollments
echo "\n2. Checking student course enrollments...\n";
$enrollments = \App\Models\StudentCourse::with(['user', 'course'])
    ->whereHas('user', function($query) {
        $query->where('role', 'student');
    })
    ->get();

echo "   Found " . $enrollments->count() . " student course enrollments\n";

if ($enrollments->count() > 0) {
    echo "   Sample enrollments:\n";
    foreach ($enrollments->take(3) as $enrollment) {
        echo "   - Student: {$enrollment->user->name} -> Course: {$enrollment->course->course_code}\n";
    }
}

// Test 3: Test the controller logic for a specific course
echo "\n3. Testing controller logic for first available course...\n";

if ($assignments->count() > 0) {
    $firstAssignment = $assignments->first();
    $courseId = $firstAssignment->course_id;
    $facultyId = $firstAssignment->faculty_id;
    
    echo "   Testing for Course ID: {$courseId} (Faculty ID: {$facultyId})\n";
    
    // Get students enrolled in this specific course
    $enrolledStudents = \App\Models\StudentCourse::with(['user'])
        ->where('course_id', $courseId)
        ->whereHas('user', function($query) {
            $query->where('role', 'student');
        })
        ->get();
    
    echo "   Students enrolled in this course: " . $enrolledStudents->count() . "\n";
    
    if ($enrolledStudents->count() > 0) {
        echo "   Enrolled students:\n";
        foreach ($enrolledStudents as $enrollment) {
            echo "   - {$enrollment->user->name} (Status: {$enrollment->status})\n";
        }
    } else {
        echo "   No specific enrollments found. Checking for potential students...\n";
        
        $course = \App\Models\Course::find($courseId);
        $potentialStudents = \App\Models\User::where('role', 'student')
            ->where('department_id', $course->department_id)
            ->orWhere('department_id', null)
            ->limit(5)
            ->get();
            
        echo "   Potential students from department: " . $potentialStudents->count() . "\n";
        foreach ($potentialStudents as $student) {
            echo "   - {$student->name}\n";
        }
    }
}

// Test 4: Check route availability
echo "\n4. Testing route definition...\n";
try {
    $route = route('faculty.course-students', ['course' => 1]);
    echo "   Route generated successfully: {$route}\n";
} catch (Exception $e) {
    echo "   Route generation failed: " . $e->getMessage() . "\n";
}

echo "\n=== TEST COMPLETED ===\n";
