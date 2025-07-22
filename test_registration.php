<?php
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Testing Registration and Profile System\n";
echo "=====================================\n\n";

// Test 1: Check departments
echo "1. Checking departments:\n";
$departments = DB::table('departments')->get();
foreach ($departments as $dept) {
    echo "   - {$dept->name} ({$dept->code}) - {$dept->semester_type}\n";
}

echo "\n2. Testing User Creation:\n";
// Create a test user to verify the system
$testUser = [
    'name' => 'John Doe',
    'email' => 'john.doe@diu.edu.bd',
    'student_id' => '221-15-4750',
    'password' => password_hash('password123', PASSWORD_DEFAULT),
    'role' => 'student',
    'department_id' => 1, // CSE
    'admission_semester' => 'Spring',
    'admission_year' => 2025,
    'created_at' => now(),
    'updated_at' => now()
];

// Check if user exists first
$existingUser = DB::table('users')->where('email', $testUser['email'])->first();
if (!$existingUser) {
    DB::table('users')->insert($testUser);
    echo "   ✓ Test user created successfully\n";
} else {
    echo "   ✓ Test user already exists\n";
}

echo "\n3. User Details:\n";
$user = DB::table('users')
    ->join('departments', 'users.department_id', '=', 'departments.id')
    ->where('users.email', $testUser['email'])
    ->select('users.*', 'departments.name as dept_name', 'departments.code as dept_code', 'departments.semester_type')
    ->first();

if ($user) {
    echo "   - Name: {$user->name}\n";
    echo "   - Email: {$user->email}\n";
    echo "   - Student ID: {$user->student_id}\n";
    echo "   - Department: {$user->dept_name} ({$user->dept_code})\n";
    echo "   - Semester Type: {$user->semester_type}\n";
    echo "   - Admission: {$user->admission_semester} {$user->admission_year}\n";
    echo "   - Role: {$user->role}\n";
}

echo "\n4. Academic Level Calculation (Simulated):\n";
if ($user) {
    // Simulate level calculation
    $currentYear = date('Y');
    $yearsPassed = $currentYear - $user->admission_year;
    
    if ($user->semester_type === 'trisemester') {
        $semesterOrder = ['Spring' => 1, 'Summer' => 2, 'Fall' => 3];
        $currentSemesterCode = $semesterOrder['Summer']; // Current semester (July)
        $admissionSemesterCode = $semesterOrder[$user->admission_semester];
        $totalSemesters = ($yearsPassed * 3) + ($currentSemesterCode - $admissionSemesterCode);
    } else {
        $semesterOrder = ['Spring' => 1, 'Fall' => 2];
        $currentSemesterCode = $semesterOrder['Fall']; // Closest for bi-semester
        $admissionSemesterCode = $semesterOrder[$user->admission_semester];
        $totalSemesters = ($yearsPassed * 2) + ($currentSemesterCode - $admissionSemesterCode);
    }
    
    $level = floor($totalSemesters / 3) + 1;
    $term = ($totalSemesters % 3) + 1;
    
    echo "   - Current Level: Level {$level}\n";
    echo "   - Current Term: Term {$term}\n";
    echo "   - Total Semesters Passed: {$totalSemesters}\n";
}

echo "\n✅ Registration and Profile System Test Complete!\n";
