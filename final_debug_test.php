<?php

// Final debug test to see what's happening

require_once 'vendor/autoload.php';

// Load Laravel application
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Final Debug Test ===\n";

// Simulate exactly what the controller does
use App\Models\StudentCourse;
use App\Models\User;
use App\Models\Department;

$userId = 3;
$user = User::find($userId);

if (!$user) {
    echo "❌ User not found\n";
    exit;
}

// Get user's department  
$department = null;
if (isset($user->department_id)) {
    $department = Department::find($user->department_id);
}
if (!$department) {
    $department = Department::firstOrCreate(
        ['code' => 'CSE'],
        [
            'name' => 'Computer Science and Engineering',
            'description' => 'Department of Computer Science and Engineering'
        ]
    );
}

// Get student's completed grades
$studentCourses = collect([]);
if (isset($user->id)) {
    $studentCourses = StudentCourse::where('user_id', $user->id)
        ->with('course')
        ->where('status', 'completed')
        ->get();
}

echo "Found " . $studentCourses->count() . " completed courses\n";

// Group courses by semester for display
$semesterGrades = $studentCourses->groupBy(function($item) {
    return "Level {$item->year_taken} - Term {$item->semester_taken}";
});

echo "Semester groups: " . $semesterGrades->count() . "\n";

// Calculate semester GPAs
$semesterGPAs = [];
foreach ($semesterGrades as $semesterKey => $grades) {
    $semesterCredits = 0;
    $semesterGradePoints = 0;
    
    foreach ($grades as $grade) {
        $credits = $grade->course->credits ?? 3;
        $semesterCredits += $credits;
        $semesterGradePoints += $credits * $grade->grade_point;
    }
    
    $semesterGPA = $semesterCredits > 0 ? $semesterGradePoints / $semesterCredits : 0;
    $semesterGPAs[$semesterKey] = round($semesterGPA, 2);
}

// Determine semester info (Spring, Summer, Fall)
$semesterNames = [1 => 'Spring', 2 => 'Summer', 3 => 'Fall'];
$semesterData = [];

foreach ($semesterGrades as $semesterKey => $grades) {
    // Extract level and term from key
    preg_match('/Level (\d+) - Term (\d+)/', $semesterKey, $matches);
    $level = isset($matches[1]) ? (int)$matches[1] : 1;
    $term = isset($matches[2]) ? (int)$matches[2] : 1;
    
    echo "Processing: {$semesterKey} -> Level {$level}, Term {$term}\n";
    
    $semesterData[] = [
        'key' => $semesterKey,
        'level' => $level,
        'term' => $term,
        'name' => $semesterNames[$term] ?? 'Unknown',
        'year' => 2024 + $level - 1,
        'courses' => $grades,
        'gpa' => $semesterGPAs[$semesterKey] ?? 0,
        'credits' => $grades->sum(function($g) { return $g->course->credits ?? 3; })
    ];
}

echo "\nFinal semesterData:\n";
foreach ($semesterData as $index => $semester) {
    echo "Semester {$index}: ";
    echo "Type=" . gettype($semester) . ", ";
    if (is_array($semester)) {
        echo "Keys=[" . implode(',', array_keys($semester)) . "]\n";
        echo "  Level: {$semester['level']}, Term: {$semester['term']}, Name: {$semester['name']}\n";
    } else {
        echo "Value={$semester}\n";
    }
}

echo "\n=== Debug Complete ===\n";
