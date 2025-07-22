<?php

require_once 'vendor/autoload.php';
require_once 'bootstrap/app.php';

use App\Models\Department;

echo "Departments List:\n";
echo "==================\n";

$departments = Department::all();
foreach ($departments as $dept) {
    echo $dept->name . " (" . $dept->code . ") - " . $dept->semester_type . "\n";
}

echo "\nTri-semester departments: " . Department::where('semester_type', 'trisemester')->count();
echo "\nBi-semester departments: " . Department::where('semester_type', 'bisemester')->count();
