<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

// Get courses for Level 1, Term 1
$courses = App\Models\Course::where('level', 1)
    ->where('term', 1)
    ->get();

echo "Total courses for Level 1, Term 1: " . $courses->count() . "\n";

foreach ($courses as $course) {
    echo "- {$course->course_code}: {$course->course_name} (Credits: {$course->credits})\n";
}

// Check department
$dept = App\Models\Department::where('code', 'CSE')->first();
if ($dept) {
    echo "\nCSE Department found: ID = {$dept->id}\n";
    
    $cseCourses = App\Models\Course::where('level', 1)
        ->where('term', 1)
        ->where('department_id', $dept->id)
        ->get();
        
    echo "CSE courses for Level 1, Term 1: " . $cseCourses->count() . "\n";
    
    foreach ($cseCourses as $course) {
        echo "- {$course->course_code}: {$course->course_name}\n";
    }
} else {
    echo "\nCSE Department not found!\n";
}
