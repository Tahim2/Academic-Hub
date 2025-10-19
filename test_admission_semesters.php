<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Testing Semester Calculation by Admission ===\n";

// Test data: User admitted Spring 2022, currently Level 4 Term 2
$admissionSemester = 'Spring';
$admissionYear = 2022;
$currentLevel = 4;
$currentTerm = 2;

echo "Admission: {$admissionSemester} {$admissionYear}\n";
echo "Current Position: Level {$currentLevel} Term {$currentTerm}\n";

// Calculate total semesters
$currentSemesterOverall = (($currentLevel - 1) * 3) + $currentTerm;
$completedSemesters = $currentSemesterOverall - 1;

echo "\nCalculation:\n";
echo "Current semester overall: (({$currentLevel} - 1) × 3) + {$currentTerm} = {$currentSemesterOverall}\n";
echo "Completed semesters: {$currentSemesterOverall} - 1 = {$completedSemesters}\n";

echo "\nSemester Progression from admission:\n";
for ($level = 1; $level <= 4; $level++) {
    for ($term = 1; $term <= 3; $term++) {
        $semesterNum = (($level - 1) * 3) + $term;
        $status = '';
        if ($level < $currentLevel || ($level == $currentLevel && $term < $currentTerm)) {
            $status = ' (Completed)';
        } elseif ($level == $currentLevel && $term == $currentTerm) {
            $status = ' (Current)';
        } else {
            $status = ' (Future)';
        }
        echo "Level {$level} Term {$term}: Semester {$semesterNum}{$status}\n";
        
        if ($level == $currentLevel && $term == $currentTerm) break 2;
    }
}

echo "\n=== Expected Result: {$completedSemesters} completed semesters ===\n";
