<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\StudentCourse;

echo "=== User 3 Semester Data ===\n";

$grades = StudentCourse::where('user_id', 3)->with('course')->get();

echo "All grades for User 3:\n";
foreach ($grades as $grade) {
    echo "- Course: {$grade->course->course_code}\n";
    echo "  Year: {$grade->year_taken}\n";
    echo "  Semester: {$grade->semester_taken}\n";
    echo "  Status: {$grade->status}\n";
    echo "  Grade: {$grade->grade} ({$grade->grade_point})\n";
    echo "  Credits: {$grade->course->credits}\n\n";
}

// Group by semester
$bySemester = $grades->groupBy(function($item) {
    return "Level {$item->year_taken} - Term {$item->semester_taken}";
});

echo "Grouped by semester:\n";
foreach ($bySemester as $semesterKey => $semesterGrades) {
    echo "$semesterKey: " . $semesterGrades->count() . " courses\n";
}

echo "\n=== Analysis Complete ===\n";
