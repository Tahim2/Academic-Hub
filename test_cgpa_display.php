<?php

require_once 'vendor/autoload.php';
require_once 'bootstrap/app.php';

use App\Models\StudentCourse;
use App\Models\User;

// Test the CGPA calculation for User 3
$userId = 3;
$user = User::find($userId);

if (!$user) {
    echo "User {$userId} not found!\n";
    exit;
}

echo "=== Testing CGPA Display for User {$userId} ===\n\n";

// Get student courses with course details
$studentCourses = StudentCourse::with('course')
    ->where('user_id', $userId)
    ->where('status', 'completed')
    ->get();

echo "Found " . $studentCourses->count() . " completed courses\n\n";

if ($studentCourses->count() > 0) {
    $totalCredits = 0;
    $totalGradePoints = 0;
    
    echo "Course Details:\n";
    echo str_repeat("-", 80) . "\n";
    echo sprintf("%-20s %-15s %-8s %-8s %-10s\n", "Course Name", "Course Code", "Credits", "Grade", "Points");
    echo str_repeat("-", 80) . "\n";
    
    foreach ($studentCourses as $studentCourse) {
        $credits = $studentCourse->course->credits;
        $gradePoint = $studentCourse->grade_point;
        
        $totalCredits += $credits;
        $totalGradePoints += ($credits * $gradePoint);
        
        echo sprintf("%-20s %-15s %-8d %-8s %-10.2f\n", 
            substr($studentCourse->course->course_name, 0, 19),
            $studentCourse->course->course_code,
            $credits,
            $studentCourse->grade,
            $gradePoint
        );
    }
    
    echo str_repeat("-", 80) . "\n";
    
    $cgpa = $totalCredits > 0 ? $totalGradePoints / $totalCredits : 0;
    
    echo "\nCalculation Summary:\n";
    echo "Total Credits: {$totalCredits}\n";
    echo "Total Grade Points: " . number_format($totalGradePoints, 2) . "\n";
    echo "CGPA: " . number_format($cgpa, 2) . "\n";
    
    // Test semester grouping
    $semesterGroups = $studentCourses->groupBy(['level', 'term']);
    
    echo "\nSemester Grouping:\n";
    foreach ($semesterGroups as $level => $terms) {
        foreach ($terms as $term => $courses) {
            $semesterCredits = $courses->sum(function($course) {
                return $course->course->credits;
            });
            
            $semesterGradePoints = $courses->sum(function($course) {
                return $course->course->credits * $course->grade_point;
            });
            
            $semesterGPA = $semesterCredits > 0 ? $semesterGradePoints / $semesterCredits : 0;
            
            // Convert term to semester name
            $semesterNames = [1 => 'Spring', 2 => 'Summer', 3 => 'Fall'];
            $semesterName = $semesterNames[$term] ?? "Term {$term}";
            
            echo "Level {$level} - {$semesterName}: {$courses->count()} courses, {$semesterCredits} credits, GPA: " . number_format($semesterGPA, 2) . "\n";
        }
    }
    
} else {
    echo "No completed courses found for User {$userId}\n";
}

echo "\n=== Test Complete ===\n";
