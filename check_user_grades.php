<?php

require_once 'vendor/autoload.php';

// Load Laravel application
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\StudentCourse;

echo "=== User Grade Data Check ===\n";

$gradesByUser = StudentCourse::selectRaw('user_id, count(*) as count')
    ->groupBy('user_id')
    ->get();

echo "StudentCourse records by user:\n";
foreach ($gradesByUser as $record) {
    echo "User {$record->user_id}: {$record->count} grades\n";
}

// Show details for each user
foreach ($gradesByUser as $record) {
    echo "\nUser {$record->user_id} grades:\n";
    $grades = StudentCourse::where('user_id', $record->user_id)->with('course')->get();
    foreach ($grades as $grade) {
        echo "- {$grade->course->course_code}: {$grade->grade} ({$grade->grade_point})\n";
    }
}

echo "\n=== Check Complete ===\n";
