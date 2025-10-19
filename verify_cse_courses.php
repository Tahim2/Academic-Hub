<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';

use App\Models\Course;
use App\Models\Department;

try {
    $cseCoursesCount = Course::whereHas('department', function($query) {
        $query->where('code', 'CSE');
    })->count();
    
    echo "Total CSE courses in database: $cseCoursesCount\n";
    
    // Show some sample courses
    echo "\nSample CSE courses by level and term:\n";
    echo "=====================================\n";
    
    for ($level = 1; $level <= 4; $level++) {
        for ($term = 1; $term <= 3; $term++) {
            $courses = Course::where('level', $level)
                           ->where('term', $term)
                           ->whereHas('department', function($query) {
                               $query->where('code', 'CSE');
                           })
                           ->get(['course_code', 'course_name', 'credits']);
            
            if ($courses->count() > 0) {
                echo "\nLevel $level, Term $term:\n";
                foreach ($courses as $course) {
                    echo "  {$course->course_code} - {$course->course_name} ({$course->credits} credits)\n";
                }
            }
        }
    }
    
    // Show total credits per level
    echo "\n\nCredit Summary:\n";
    echo "===============\n";
    for ($level = 1; $level <= 4; $level++) {
        $levelCredits = 0;
        for ($term = 1; $term <= 3; $term++) {
            $termCredits = Course::where('level', $level)
                                ->where('term', $term)
                                ->whereHas('department', function($query) {
                                    $query->where('code', 'CSE');
                                })
                                ->sum('credits');
            $levelCredits += $termCredits;
            echo "Level $level, Term $term: $termCredits credits\n";
        }
        echo "Level $level Total: $levelCredits credits\n";
        echo "---\n";
    }
    
    $totalCredits = Course::whereHas('department', function($query) {
        $query->where('code', 'CSE');
    })->sum('credits');
    
    echo "Total Program Credits: $totalCredits\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
