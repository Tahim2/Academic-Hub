<?php

require_once 'vendor/autoload.php';
require_once 'bootstrap/app.php';

use App\Models\User;
use App\Models\Course;
use App\Models\FacultyProfile;
use Illuminate\Support\Facades\Hash;

echo "Restoring basic data...\n";

// Create a test student user
$student = User::create([
    'name' => 'Test Student',
    'email' => 'student@test.com',
    'password' => Hash::make('password'),
    'role' => 'student',
    'student_id' => 'ST2022001',
    'department_id' => 1,
    'admission_semester' => 'Spring',
    'admission_year' => 2022
]);

echo "Created test student: {$student->name}\n";

// Create some basic courses
$courses = [
    ['course_code' => 'CSE101', 'course_name' => 'Introduction to Programming', 'credits' => 3],
    ['course_code' => 'CSE201', 'course_name' => 'Data Structures', 'credits' => 3],
    ['course_code' => 'CSE301', 'course_name' => 'Database Systems', 'credits' => 3],
];

foreach ($courses as $courseData) {
    Course::create($courseData);
    echo "Created course: {$courseData['course_code']}\n";
}

// Create a test faculty
$faculty = User::create([
    'name' => 'Dr. Faculty Member',
    'email' => 'faculty@test.com',
    'password' => Hash::make('password'),
    'role' => 'faculty',
    'department_id' => 1,
]);

$facultyProfile = FacultyProfile::create([
    'user_id' => $faculty->id,
    'department' => 'CSE',
    'designation' => 'Assistant Professor',
    'qualification' => 'PhD in Computer Science',
    'experience_years' => 5,
]);

echo "Created faculty: {$faculty->name}\n";

echo "Data restoration complete!\n";
echo "Login credentials:\n";
echo "Student - Email: student@test.com, Password: password\n";
echo "Faculty - Email: faculty@test.com, Password: password\n";
