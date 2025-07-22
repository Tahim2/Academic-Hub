<?php

require_once 'vendor/autoload.php';

// Load Laravel application
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Http\Controllers\GradeController;
use Illuminate\Http\Request;

echo "=== Direct Controller Test ===\n";

try {
    // Create a mock request with authenticated user
    $request = new Request();
    
    // Set up authentication
    $user = \App\Models\User::find(3);
    \Illuminate\Support\Facades\Auth::login($user);
    
    echo "Testing with User: {$user->name}\n";
    echo "Admission: {$user->admission_semester} {$user->admission_year}\n\n";
    
    // Create controller instance
    $controller = new GradeController();
    
    // Test the index method
    $response = $controller->index($request);
    
    // Get the view data
    $data = $response->getData();
    
    echo "Semester Data from Controller:\n";
    foreach ($data['semesterData'] as $index => $semester) {
        echo "Semester {$index}:\n";
        echo "  Level: {$semester['level']}\n";
        echo "  Term: {$semester['term']}\n"; 
        echo "  Name: {$semester['name']}\n";
        echo "  Year: {$semester['year']}\n";
        echo "  Expected Year: " . (2022 + $semester['level'] - 1) . "\n";
        echo "\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    echo "File: " . $e->getFile() . "\n";
}

echo "=== Test Complete ===\n";
