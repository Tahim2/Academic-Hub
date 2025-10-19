<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== Current Faculty Users ===\n";
$users = App\Models\User::with('department')->where('role', 'faculty')->get();
foreach($users as $user) {
    $deptName = $user->department ? $user->department->name : 'No Department';
    echo "ID: {$user->id}, Name: {$user->name}, Email: {$user->email}, Department: {$deptName}\n";
}

echo "\n=== All Users ===\n";
$allUsers = App\Models\User::all();
foreach($allUsers as $user) {
    echo "ID: {$user->id}, Name: {$user->name}, Email: {$user->email}, Role: {$user->role}\n";
}

echo "\n=== Course Assignments ===\n";
$assignments = App\Models\FacultyCourseAssignment::with(['course', 'faculty'])->get();
foreach($assignments as $assignment) {
    echo "Course: {$assignment->course->course_name}, Faculty: {$assignment->faculty->name} ({$assignment->faculty->email})\n";
}
