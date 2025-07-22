<?php

require_once 'vendor/autoload.php';

// Load Laravel application
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Course;
use App\Models\StudentCourse;

echo "=== Database Status Check ===\n\n";

echo "Record Counts:\n";
echo "- Courses: " . Course::count() . "\n";
echo "- Student Courses: " . StudentCourse::count() . "\n\n";

echo "Latest Course:\n";
$course = Course::latest()->first();
if ($course) {
    echo "- ID: {$course->id}\n";
    echo "- Code: {$course->course_code}\n";
    echo "- Name: {$course->course_name}\n";
    echo "- Credits: {$course->credits}\n";
    echo "- Level: {$course->level}\n";
    echo "- Term: {$course->term}\n\n";
}

echo "Latest Student Grade:\n";
$grade = StudentCourse::latest()->first();
if ($grade) {
    echo "- User ID: {$grade->user_id}\n";
    echo "- Course ID: {$grade->course_id}\n";
    echo "- Grade: {$grade->grade}\n";
    echo "- Grade Point: {$grade->grade_point}\n";
    echo "- Semester Taken: {$grade->semester_taken}\n";
    echo "- Year Taken: {$grade->year_taken}\n";
    echo "- Status: {$grade->status}\n";
}

echo "\n=== Check Complete ===\n";
