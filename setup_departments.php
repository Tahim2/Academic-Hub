<?php
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Existing departments:\n";
$departments = DB::table('departments')->get();
foreach ($departments as $dept) {
    echo "- {$dept->name} (ID: {$dept->id})\n";
}

echo "\nAdding new departments...\n";

// Define the departments you want
$newDepartments = [
    // Trisemester departments
    ['name' => 'Computer Science & Engineering', 'code' => 'CSE', 'semester_type' => 'trisemester'],
    ['name' => 'Business Administration', 'code' => 'BBA', 'semester_type' => 'trisemester'],
    ['name' => 'English', 'code' => 'ENG', 'semester_type' => 'trisemester'],
    ['name' => 'Software Engineering', 'code' => 'SWE', 'semester_type' => 'trisemester'],
    ['name' => 'Multimedia & Creative Technology', 'code' => 'MCT', 'semester_type' => 'trisemester'],
    
    // Bi-semester departments
    ['name' => 'Electrical & Electronic Engineering', 'code' => 'EEE', 'semester_type' => 'bisemester'],
    ['name' => 'Civil Engineering', 'code' => 'Civil', 'semester_type' => 'bisemester'],
    ['name' => 'Textile Engineering', 'code' => 'Textile', 'semester_type' => 'bisemester'],
    ['name' => 'Pharmacy', 'code' => 'Pharmacy', 'semester_type' => 'bisemester'],
];

// Clear existing departments and add new ones
DB::table('departments')->delete();

foreach ($newDepartments as $dept) {
    $exists = DB::table('departments')->where('code', $dept['code'])->exists();
    if (!$exists) {
        DB::table('departments')->insert([
            'name' => $dept['name'],
            'code' => $dept['code'],
            'semester_type' => $dept['semester_type'],
            'created_at' => now(),
            'updated_at' => now()
        ]);
        echo "Added: {$dept['name']} ({$dept['code']})\n";
    } else {
        echo "Already exists: {$dept['name']} ({$dept['code']})\n";
    }
}

echo "\nFinal departments list:\n";
$finalDepartments = DB::table('departments')->get();
foreach ($finalDepartments as $dept) {
    echo "- {$dept->name} ({$dept->code}) - {$dept->semester_type}\n";
}
