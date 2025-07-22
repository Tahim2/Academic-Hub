<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Testing Footer Route Names ===\n";

$routesToTest = [
    'home',
    'courses.my-courses', 
    'grades.index',
    'dashboard',
    'profile',
    'settings'
];

foreach ($routesToTest as $routeName) {
    try {
        $url = route($routeName);
        echo "✅ Route '$routeName': $url\n";
    } catch (Exception $e) {
        echo "❌ Route '$routeName': " . $e->getMessage() . "\n";
    }
}

echo "\n=== Test Complete ===\n";
