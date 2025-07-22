<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\StudentCourse;

echo "=== User 3 CGPA Calculation ===\n";

$grades = StudentCourse::where('user_id', 3)->with('course')->get();
$totalCredits = $grades->sum(function($g) { return $g->course->credits ?? 3; });
$totalGradePoints = $grades->sum(function($g) { return ($g->course->credits ?? 3) * $g->grade_point; });
$cgpa = $totalCredits > 0 ? $totalGradePoints / $totalCredits : 0;

echo "User 3 Stats:\n";
echo "- Total Courses: " . $grades->count() . "\n";
echo "- Total Credits: " . $totalCredits . "\n";
echo "- Total Grade Points: " . number_format($totalGradePoints, 2) . "\n";
echo "- CGPA: " . number_format($cgpa, 2) . "\n";

echo "\nCourse Details:\n";
foreach ($grades as $grade) {
    $credits = $grade->course->credits ?? 3;
    $points = $credits * $grade->grade_point;
    echo "- {$grade->course->course_code}: {$grade->grade} ({$grade->grade_point}) x {$credits} credits = {$points} points\n";
}

echo "\n=== Calculation Complete ===\n";
