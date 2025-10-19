<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Final Semester Calculation Test ===\n";

// Simulate the exact calculation from CourseController
$user = (object)[
    'id' => 1,
    'name' => 'Abu Tahim Habiby', 
    'role' => 'student',
    'admission_semester' => 'Spring',
    'admission_year' => 2022,
    'department_id' => 1
];

$currentLevel = 4;
$currentTerm = 2;

echo "User: {$user->name}\n";
echo "Admission: {$user->admission_semester} {$user->admission_year}\n";
echo "Current Position: Level {$currentLevel} Term {$currentTerm}\n";

// Calculate using the same logic as the controller
$currentSemesterOverall = (($currentLevel - 1) * 3) + $currentTerm;
$totalCompletedSemesters = $currentSemesterOverall;

echo "\nCalculation:\n";
echo "Current semester overall: (({$currentLevel} - 1) × 3) + {$currentTerm} = {$currentSemesterOverall}\n";
echo "Total semesters: {$totalCompletedSemesters}\n";

echo "\n=== Result: My Courses page should show {$totalCompletedSemesters} Total Semesters ===\n";
