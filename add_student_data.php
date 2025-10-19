<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Course;
use App\Models\StudentCourse;

echo "=== Adding Sample Student Course Enrollments ===\n";

// Get the test student
$student = User::where('email', 'student@diu.edu.bd')->first();

if (!$student) {
    echo "❌ Student user not found!\n";
    exit(1);
}

// Get some CSE courses for Level 1
$courses = Course::where('level', 1)->take(5)->get();

$grades = ['A+', 'A', 'A-', 'B+', 'B'];
$gradePoints = [
    'A+' => 4.0,
    'A' => 3.7,
    'A-' => 3.3,
    'B+' => 3.0,
    'B' => 2.7
];

$semesterNumbers = [1, 2, 3]; // 1=Spring, 2=Summer, 3=Fall

foreach ($courses as $index => $course) {
    $grade = $grades[$index] ?? 'B';
    $gradePoint = $gradePoints[$grade];
    
    $enrollment = StudentCourse::firstOrCreate([
        'user_id' => $student->id,
        'course_id' => $course->id
    ], [
        'status' => 'completed',
        'grade' => $grade,
        'grade_point' => $gradePoint,
        'semester_taken' => $semesterNumbers[$index % 3],
        'year_taken' => 2021 + ($index % 2)
    ]);
    
    if ($enrollment->wasRecentlyCreated) {
        echo "✓ Added enrollment: {$course->course_code} - {$course->course_name} (Grade: {$grade})\n";
    } else {
        echo "→ Enrollment already exists: {$course->course_code}\n";
    }
}

// Calculate student's CGPA
$studentCourses = StudentCourse::where('user_id', $student->id)
    ->whereNotNull('grade_point')
    ->with('course')
    ->get();

$totalCredits = 0;
$totalQualityPoints = 0;

foreach ($studentCourses as $course) {
    if ($course->grade_point && $course->course) {
        $credits = $course->course->credits;
        $totalCredits += $credits;
        $totalQualityPoints += ($course->grade_point * $credits);
    }
}

$cgpa = $totalCredits > 0 ? $totalQualityPoints / $totalCredits : 0;

echo "\n=== Student Academic Summary ===\n";
echo "Student: {$student->name} ({$student->email})\n";
echo "Total Credits: {$totalCredits}\n";
echo "CGPA: " . number_format($cgpa, 2) . "\n";
echo "Completed Courses: " . $studentCourses->count() . "\n";

echo "\n✅ Sample student data created successfully!\n";
