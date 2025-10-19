<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\StudentCourse;

echo "=== Testing Semester Count Calculation ===\n";

$userId = 1; // User with completed courses

echo "User {$userId} completed courses: " . StudentCourse::where('user_id', $userId)->where('status', 'completed')->count() . "\n";

// Get completed semesters
$completedSemesters = StudentCourse::where('user_id', $userId)
    ->where('status', 'completed')
    ->select('year_taken as level', 'semester_taken as term')
    ->distinct()
    ->get();

echo "Distinct semesters found: " . $completedSemesters->count() . "\n";

$semesterGPAs = [];

foreach ($completedSemesters as $semester) {
    $level = $semester->level;
    $term = $semester->term;
    $gpa = StudentCourse::calculateSemesterGPA($userId, $term, $level);
    
    echo "Level {$level} Term {$term}: GPA = {$gpa}\n";
    
    if ($gpa > 0) {
        $semesterGPAs["Level {$level} - Term {$term}"] = $gpa;
    }
}

echo "\nFinal semesterGPAs count: " . count($semesterGPAs) . "\n";
echo "Semesters with GPA > 0: " . implode(', ', array_keys($semesterGPAs)) . "\n";

echo "\n=== Test Complete ===\n";
