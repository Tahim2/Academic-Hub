<?php

require_once 'vendor/autoload.php';

// Load Laravel application
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "=== User Admission Information ===\n";

$user = User::find(3);

if ($user) {
    echo "User ID: 3\n";
    echo "Name: {$user->name}\n";
    echo "Admission Year: " . ($user->admission_year ?? 'NOT SET') . "\n";
    echo "Admission Semester: " . ($user->admission_semester ?? 'NOT SET') . "\n";
    echo "Student ID: " . ($user->student_id ?? 'NOT SET') . "\n";
    echo "Department ID: " . ($user->department_id ?? 'NOT SET') . "\n";
} else {
    echo "User 3 not found!\n";
}

echo "\n=== Current Year Logic Issues ===\n";
echo "Current year calculation: 2024 + level - 1\n";
echo "This assumes all students started in 2024, which is incorrect.\n";
echo "We need to use the user's actual admission_year + level progression.\n";

echo "\n=== Semester System Logic Needed ===\n";
echo "Bi-semester system: 2 semesters per year (Spring, Fall)\n";
echo "Tri-semester system: 3 semesters per year (Spring, Summer, Fall)\n";
echo "We need to calculate the actual year based on:\n";
echo "1. Admission year\n";
echo "2. Admission semester\n";
echo "3. Current level and term\n";
echo "4. System type (bi or tri semester)\n";

echo "\n=== Check Complete ===\n";
