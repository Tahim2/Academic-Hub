<?php

require_once 'vendor/autoload.php';

// Load Laravel application
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Course;
use App\Models\StudentCourse;
use App\Models\Department;

echo "=== Grade Save Test ===\n";

try {
    // Get or create department
    $department = Department::firstOrCreate(
        ['code' => 'CSE'],
        ['name' => 'Computer Science and Engineering']
    );
    
    echo "Department ID: " . $department->id . "\n";
    
    // Test creating a course with correct field name
    $course = Course::firstOrCreate(
        ['course_code' => 'CSE-101'],
        [
            'course_name' => 'Introduction to Programming',
            'credits' => 3,
            'level' => 1,
            'term' => 1,
            'department_id' => $department->id,
            'course_type' => 'Core Theory',
            'description' => 'Test course',
            'is_active' => true
        ]
    );
    
    echo "Course created successfully! ID: " . $course->id . "\n";
    echo "Course Name: " . $course->course_name . "\n";
    
    // Test creating student course grade
    $studentCourse = StudentCourse::create([
        'user_id' => 1,
        'course_id' => $course->id,
        'grade' => 'A',
        'grade_point' => 3.75,
        'semester_taken' => 1,
        'year_taken' => 1,
        'status' => 'completed'
    ]);
    
    echo "Student course grade saved! ID: " . $studentCourse->id . "\n";
    
    // Count records
    echo "\nFinal counts:\n";
    echo "Courses: " . Course::count() . "\n";
    echo "Student Courses: " . StudentCourse::count() . "\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    echo "File: " . $e->getFile() . "\n";
}

echo "\n=== Test Complete ===\n";
