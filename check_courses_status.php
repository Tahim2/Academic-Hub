<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->boot();

use Illuminate\Support\Facades\DB;

echo "Total courses: " . DB::table('courses')->count() . PHP_EOL;
echo "Total departments: " . DB::table('departments')->count() . PHP_EOL;

$departments = DB::table('departments')->get(['id', 'name', 'code']);
foreach ($departments as $dept) {
    $courseCount = DB::table('courses')->where('department_id', $dept->id)->count();
    echo "Department: {$dept->name} ({$dept->code}) - {$courseCount} courses" . PHP_EOL;
}

echo PHP_EOL . "Sample CSE courses:" . PHP_EOL;
$cseCourses = DB::table('courses')
    ->join('departments', 'courses.department_id', '=', 'departments.id')
    ->where('departments.code', 'CSE')
    ->select('courses.course_code', 'courses.course_name', 'courses.level', 'courses.term', 'courses.credits')
    ->orderBy('courses.level')
    ->orderBy('courses.term')
    ->limit(10)
    ->get();

foreach ($cseCourses as $course) {
    echo "{$course->course_code} - {$course->course_name} (Level {$course->level}, Term {$course->term}, Credits {$course->credits})" . PHP_EOL;
}
