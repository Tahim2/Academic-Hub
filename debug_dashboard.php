<?php

require_once 'bootstrap/app.php';

$app = Illuminate\Foundation\Application::make(Illuminate\Contracts\Console\Kernel::class);
$app->bootstrap();

$user = App\Models\User::first();
$courses = App\Models\StudentCourse::where('user_id', $user->id)->get();

echo "User: " . $user->name . PHP_EOL;
echo "Total courses: " . $courses->count() . PHP_EOL;
echo "Completed courses: " . $courses->where('status', 'completed')->count() . PHP_EOL;

$totalCreditHours = 0;
$totalQualityPoints = 0;

foreach ($courses as $course) {
    echo "Course ID: " . $course->course_id . ", Grade: " . $course->grade . ", Grade Point: " . $course->grade_point . ", Status: " . $course->status . PHP_EOL;
    
    if ($course->grade_point) {
        $creditHours = 3; // Default
        $totalCreditHours += $creditHours;
        $totalQualityPoints += ($course->grade_point * $creditHours);
    }
}

$cgpa = $totalCreditHours > 0 ? $totalQualityPoints / $totalCreditHours : 0;
echo "Calculated CGPA: " . round($cgpa, 2) . PHP_EOL;
