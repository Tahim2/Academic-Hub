<?php
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Total courses: " . DB::table('comprehensive_courses')->count() . "\n";
echo "\nCourses by level:\n";
$levels = DB::table('comprehensive_courses')
    ->selectRaw('level, COUNT(*) as count')
    ->groupBy('level')
    ->orderBy('level')
    ->get();

foreach ($levels as $level) {
    echo "Level {$level->level}: {$level->count} courses\n";
}

echo "\nFirst 10 courses:\n";
$courses = DB::table('comprehensive_courses')->limit(10)->get();
foreach ($courses as $course) {
    echo "{$course->code} - {$course->title} (Level {$course->level}, Term {$course->term})\n";
}
