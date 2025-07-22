<?php
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';

use App\Models\User;
use App\Models\Department;
use Illuminate\Support\Facades\Hash;

echo "Testing registration flow...\n";

// Check if departments exist
$deptCount = Department::count();
echo "Departments in database: $deptCount\n";

if ($deptCount == 0) {
    echo "No departments found!\n";
    exit(1);
}

// Get CSE department
$dept = Department::where('code', 'CSE')->first();
if (!$dept) {
    echo "CSE department not found!\n";
    exit(1);
}

echo "Found department: " . $dept->name . " (ID: " . $dept->id . ")\n";

// Try to create a test user
try {
    $user = User::create([
        'name' => 'Test Student Registration',
        'email' => 'testregister@diu.edu.bd',
        'password' => Hash::make('password123'),
        'role' => 'student',
        'department_id' => $dept->id,
        'student_id' => '221-15-8888',
        'admission_semester' => 'Spring',
        'admission_year' => 2025
    ]);
    
    echo "✅ User created successfully!\n";
    echo "ID: " . $user->id . "\n";
    echo "Email: " . $user->email . "\n";
    echo "Department: " . $user->department->name . "\n";
    
} catch (Exception $e) {
    echo "❌ Error creating user: " . $e->getMessage() . "\n";
}
