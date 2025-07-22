<?php

// Simple test to verify database connection and User 3 data
// This should be run with: php artisan tinker

echo "Testing User 3 CGPA calculation...\n";

// Test the exact logic from our updated GradeController
$userId = 3;

// Get completed student courses with course details (same as controller)
$completedCourses = \App\Models\StudentCourse::with('course')
    ->where('user_id', $userId)
    ->where('status', 'completed')
    ->get();

echo "Found courses: " . $completedCourses->count() . "\n";

if ($completedCourses->count() > 0) {
    // Calculate totals (same logic as controller)
    $totalCredits = $completedCourses->sum(function($course) {
        return $course->course->credits;
    });
    
    $totalGradePoints = $completedCourses->sum(function($course) {
        return $course->course->credits * $course->grade_point;
    });
    
    $cgpa = $totalCredits > 0 ? $totalGradePoints / $totalCredits : 0;
    
    echo "Total Credits: {$totalCredits}\n";
    echo "Total Grade Points: " . number_format($totalGradePoints, 2) . "\n";
    echo "CGPA: " . number_format($cgpa, 2) . "\n";
    
    // Test semester grouping (same as controller)
    $semesterGroups = $completedCourses->groupBy(['level', 'term']);
    $semesterData = [];
    
    foreach ($semesterGroups as $level => $terms) {
        foreach ($terms as $term => $courses) {
            $semesterCredits = $courses->sum(function($course) {
                return $course->course->credits;
            });
            
            $semesterGradePoints = $courses->sum(function($course) {
                return $course->course->credits * $course->grade_point;
            });
            
            $semesterGPA = $semesterCredits > 0 ? $semesterGradePoints / $semesterCredits : 0;
            
            // Convert term to semester name (same as controller)
            $semesterNames = [1 => 'Spring', 2 => 'Summer', 3 => 'Fall'];
            $semesterName = $semesterNames[$term] ?? "Term {$term}";
            
            $semesterData[] = [
                'level' => $level,
                'term' => $term,
                'name' => $semesterName,
                'year' => 2024, // assuming current year
                'courses' => $courses,
                'credits' => $semesterCredits,
                'gpa' => $semesterGPA
            ];
        }
    }
    
    echo "\nSemester Data:\n";
    foreach ($semesterData as $semester) {
        echo "{$semester['name']} {$semester['year']} (Level {$semester['level']}): ";
        echo "{$semester['courses']->count()} courses, {$semester['credits']} credits, ";
        echo "GPA: " . number_format($semester['gpa'], 2) . "\n";
    }
    
} else {
    echo "No completed courses found!\n";
}

echo "\nController should now display CGPA: " . number_format($cgpa ?? 0, 2) . " instead of 0.00\n";
