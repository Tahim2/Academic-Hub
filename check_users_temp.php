<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

echo "=== Current Users ===\n";
$users = User::all();
foreach ($users as $user) {
    echo "Name: {$user->name}\n";
    echo "Email: {$user->email}\n";
    echo "Role: {$user->role}\n";
    echo "---\n";
}

echo "Total users: " . User::count() . "\n";
echo "Faculty count: " . User::where('role', 'faculty')->count() . "\n";
echo "Admin count: " . User::where('role', 'admin')->count() . "\n";
echo "Student count: " . User::where('role', 'student')->count() . "\n";
