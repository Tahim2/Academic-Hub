<?php
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Migrating data from comprehensive_courses to courses table...\n";

// Get all comprehensive courses
$comprehensiveCourses = DB::table('comprehensive_courses')->get();

// Clear existing courses data (delete instead of truncate due to foreign keys)
DB::table('courses')->delete();

$migrated = 0;
foreach ($comprehensiveCourses as $course) {
    // Map the data to match courses table structure
    $courseType = match($course->type) {
        'core' => 'Core Theory',
        'lab' => 'Core Lab', 
        'elective' => 'Elective',
        'project' => 'Project',
        'internship' => 'Project',
        default => 'Core Theory'
    };
    
    DB::table('courses')->insert([
        'course_code' => $course->code,
        'course_name' => $course->title,
        'description' => $course->description ?? 'Course description for ' . $course->title,
        'credits' => $course->credits,
        'department_id' => 1, // Assuming CSE department has ID 1
        'course_type' => $courseType,
        'level' => $course->level,
        'term' => $course->term,
        'prerequisites' => null,
        'is_active' => true,
        'created_at' => now(),
        'updated_at' => now()
    ]);
    
    $migrated++;
}

echo "Successfully migrated {$migrated} courses to the courses table!\n";

// Verify the migration
$finalCount = DB::table('courses')->count();
echo "Final count in courses table: {$finalCount}\n";
