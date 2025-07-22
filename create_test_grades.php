<?php

require_once 'vendor/autoload.php';

// Load Laravel application
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Course;
use App\Models\StudentCourse;
use App\Models\Department;

echo "=== Testing Complete CGPA Tracker System ===\n\n";

try {
    // Create multiple semester grades for testing
    $department = Department::firstOrCreate(
        ['code' => 'CSE'],
        ['name' => 'Computer Science and Engineering']
    );
    
    // Test Level 1 Term 1 courses
    $level1Term1Courses = [
        ['CSE-101', 'Introduction to Programming', 3, 'A'],
        ['CSE-102', 'Computer Fundamentals', 3, 'A-'],
        ['MAT-101', 'Calculus I', 3, 'B+'],
        ['ENG-101', 'English Language', 3, 'A'],
        ['PHY-101', 'Physics I', 3, 'B'],
        ['PHY-102', 'Physics Lab', 1, 'A']
    ];
    
    // Grade point mapping
    $gradePoints = [
        'A+' => 4.00, 'A' => 3.75, 'A-' => 3.50,
        'B+' => 3.25, 'B' => 3.00, 'B-' => 2.75,
        'C+' => 2.50, 'C' => 2.25, 'C-' => 2.00,
        'D+' => 1.75, 'D' => 1.50, 'F' => 0.00
    ];
    
    echo "Creating Level 1 Term 1 courses and grades...\n";
    foreach ($level1Term1Courses as $courseData) {
        $course = Course::firstOrCreate(
            ['course_code' => $courseData[0]],
            [
                'course_name' => $courseData[1],
                'credits' => $courseData[2],
                'level' => 1,
                'term' => 1,
                'department_id' => $department->id,
                'course_type' => 'Core Theory',
                'description' => 'Test course',
                'is_active' => true
            ]
        );
        
        StudentCourse::updateOrCreate(
            [
                'user_id' => 1,
                'course_id' => $course->id
            ],
            [
                'grade' => $courseData[3],
                'grade_point' => $gradePoints[$courseData[3]],
                'semester_taken' => 1,
                'year_taken' => 1,
                'status' => 'completed'
            ]
        );
        
        echo "- {$courseData[0]}: {$courseData[1]} - Grade: {$courseData[3]} ({$gradePoints[$courseData[3]]})\n";
    }
    
    // Test Level 1 Term 2 courses
    $level1Term2Courses = [
        ['CSE-201', 'Object Oriented Programming', 3, 'A+'],
        ['CSE-202', 'Data Structures', 3, 'A'],
        ['MAT-201', 'Calculus II', 3, 'B+'],
        ['ENG-201', 'Technical Writing', 3, 'A-'],
        ['CSE-203', 'Programming Lab', 1, 'A']
    ];
    
    echo "\nCreating Level 1 Term 2 courses and grades...\n";
    foreach ($level1Term2Courses as $courseData) {
        $course = Course::firstOrCreate(
            ['course_code' => $courseData[0]],
            [
                'course_name' => $courseData[1],
                'credits' => $courseData[2],
                'level' => 1,
                'term' => 2,
                'department_id' => $department->id,
                'course_type' => 'Core Theory',
                'description' => 'Test course',
                'is_active' => true
            ]
        );
        
        StudentCourse::updateOrCreate(
            [
                'user_id' => 1,
                'course_id' => $course->id
            ],
            [
                'grade' => $courseData[3],
                'grade_point' => $gradePoints[$courseData[3]],
                'semester_taken' => 2,
                'year_taken' => 1,
                'status' => 'completed'
            ]
        );
        
        echo "- {$courseData[0]}: {$courseData[1]} - Grade: {$courseData[3]} ({$gradePoints[$courseData[3]]})\n";
    }
    
    // Calculate overall stats
    $allGrades = StudentCourse::where('user_id', 1)->with('course')->get();
    $totalCredits = $allGrades->sum(function($grade) {
        return $grade->course->credits ?? 3;
    });
    $totalGradePoints = $allGrades->sum(function($grade) {
        return ($grade->course->credits ?? 3) * $grade->grade_point;
    });
    $cgpa = $totalCredits > 0 ? $totalGradePoints / $totalCredits : 0;
    
    echo "\n=== CGPA Summary ===\n";
    echo "Total Courses: " . $allGrades->count() . "\n";
    echo "Total Credits: " . $totalCredits . "\n";
    echo "Total Grade Points: " . number_format($totalGradePoints, 2) . "\n";
    echo "Current CGPA: " . number_format($cgpa, 2) . "\n";
    
    echo "\n✅ Test data created successfully!\n";
    echo "Now you can visit the CGPA Tracker page to see the results.\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    echo "File: " . $e->getFile() . "\n";
}

echo "\n=== Test Complete ===\n";
