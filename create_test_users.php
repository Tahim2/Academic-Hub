<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Department;

echo "=== Creating Admin and Student Users ===\n";

// Get CSE department
$cseDept = Department::where('code', 'CSE')->first();

// Create Admin User
$admin = User::firstOrCreate([
    'email' => 'admin@diu.edu.bd'
], [
    'name' => 'System Administrator',
    'password' => bcrypt('admin123'),
    'role' => 'admin',
    'email_verified_at' => now()
]);

if ($admin->wasRecentlyCreated) {
    echo "✓ Created Admin User: {$admin->email}\n";
} else {
    echo "✓ Admin User already exists: {$admin->email}\n";
}

// Create Test Student User
$student = User::firstOrCreate([
    'email' => 'student@diu.edu.bd'
], [
    'name' => 'Test Student',
    'password' => bcrypt('student123'),
    'role' => 'student',
    'department_id' => $cseDept->id,
    'student_id' => '201-15-3456',
    'admission_semester' => 'Spring',
    'admission_year' => 2021,
    'email_verified_at' => now()
]);

if ($student->wasRecentlyCreated) {
    echo "✓ Created Student User: {$student->email}\n";
} else {
    echo "✓ Student User already exists: {$student->email}\n";
}

echo "\n=== Login Credentials ===\n";
echo "Admin: admin@diu.edu.bd / admin123\n";
echo "Student: student@diu.edu.bd / student123\n";
echo "Faculty: john.smith@diu.edu.bd / password\n";

echo "\nTotal users now: " . User::count() . "\n";
