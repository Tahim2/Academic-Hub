<?php

// Include Laravel bootstrap
require_once __DIR__ . '/vendor/autoload.php';

// Bootstrap Laravel application  
$app = require_once __DIR__ . '/bootstrap/app.php';

// Boot the application
$app->boot();

// Get database connection
$db = $app->make('db');

// Define fake user emails to remove
$fakeEmails = [
    'john.smith@diu.edu.bd',
    'sarah.johnson@diu.edu.bd', 
    'michael.brown@diu.edu.bd'
];

echo "Looking for fake faculty users to remove...\n";

// Find fake users
$fakeUsers = $db->table('users')
    ->whereIn('email', $fakeEmails)
    ->get();

if ($fakeUsers->count() > 0) {
    echo "Found " . $fakeUsers->count() . " fake users:\n";
    
    foreach ($fakeUsers as $user) {
        echo "- " . $user->name . " (" . $user->email . ")\n";
    }
    
    // Delete fake users
    $deleted = $db->table('users')
        ->whereIn('email', $fakeEmails)
        ->delete();
    
    echo "\nDeleted $deleted fake users.\n";
} else {
    echo "No fake users found.\n";
}

// Show remaining faculty
echo "\nRemaining faculty users:\n";
$remainingFaculty = $db->table('users')
    ->where('role', 'faculty')
    ->get();

foreach ($remainingFaculty as $faculty) {
    echo "- " . $faculty->name . " (" . $faculty->email . ")\n";
}

echo "\nTotal faculty count: " . $remainingFaculty->count() . "\n";
echo "Cleanup completed!\n";

?>
