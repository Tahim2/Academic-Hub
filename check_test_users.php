<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Available test users:\n";
echo "===================\n";

$users = \App\Models\User::select('email', 'role', 'name')->limit(10)->get();

foreach($users as $user) {
    echo $user->email . " (" . $user->role . ") - " . $user->name . "\n";
}

echo "\nTotal users: " . \App\Models\User::count() . "\n";
