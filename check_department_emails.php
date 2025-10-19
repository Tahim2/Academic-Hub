<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== Department and Faculty Email Analysis ===\n";

// Check department ID 1
$dept = App\Models\Department::find(1);
echo "Department ID 1: " . ($dept ? $dept->name : 'Not found') . "\n";

// Check all departments
echo "\nAll Departments:\n";
$departments = App\Models\Department::all();
foreach ($departments as $department) {
    echo "- ID {$department->id}: {$department->name}\n";
}

// Check faculty emails
echo "\nCurrent Faculty Emails:\n";
$faculties = App\Models\User::where('role', 'faculty')->get(['name', 'email']);
foreach ($faculties as $f) {
    $isCSE = strpos(strtolower($f->email), 'cse') !== false;
    $cseIndicator = $isCSE ? ' (CSE)' : '';
    echo "- {$f->name}: {$f->email}{$cseIndicator}\n";
}

echo "\nCSE Faculty (emails containing 'cse'):\n";
$cseFaculties = App\Models\User::where('role', 'faculty')
    ->where('email', 'LIKE', '%cse%')
    ->get(['name', 'email']);
    
foreach ($cseFaculties as $f) {
    echo "- {$f->name}: {$f->email}\n";
}
