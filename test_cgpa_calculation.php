<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Test CGPA calculation for user ID 3
$user = App\Models\User::find(3);
echo "User: " . $user->name . "\n";

$studentCourses = App\Models\StudentCourse::where('user_id', 3)
    ->with('course')
    ->where('status', 'completed')
    ->get();

echo "Completed courses count: " . $studentCourses->count() . "\n";

$totalCredits = 0;
$totalGradePoints = 0;

foreach ($studentCourses as $course) {
    $credits = $course->course->credits ?? 3;
    $totalCredits += $credits;
    $totalGradePoints += $credits * $course->grade_point;
    echo "Course: " . ($course->course->course_code ?? 'Unknown') . 
         ", Credits: " . $credits . 
         ", Grade Point: " . $course->grade_point . "\n";
}

echo "Total Credits: " . $totalCredits . "\n";
echo "Total Grade Points: " . $totalGradePoints . "\n";

$cgpa = $totalCredits > 0 ? round($totalGradePoints / $totalCredits, 2) : 0.00;
echo "Calculated CGPA: " . $cgpa . "\n";
