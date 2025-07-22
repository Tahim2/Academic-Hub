<?php

require_once 'vendor/autoload.php';

// Load Laravel application
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Http\Controllers\GradeController;
use Illuminate\Http\Request;

echo "=== Testing GradeController Variables ===\n";

try {
    // Create a mock request
    $request = new Request();
    
    // Create controller instance
    $controller = new GradeController();
    
    // Test the index method
    $response = $controller->index($request);
    
    // Get the view data
    $data = $response->getData();
    
    echo "Variables passed to view:\n";
    foreach ($data as $key => $value) {
        $type = gettype($value);
        if (is_numeric($value)) {
            echo "- $key: $value ($type)\n";
        } elseif (is_array($value) || is_object($value)) {
            $count = is_countable($value) ? count($value) : 'N/A';
            echo "- $key: $type (count: $count)\n";
        } else {
            echo "- $key: $type\n";
        }
    }
    
    // Check specific variables
    $required_vars = ['totalGradePoints', 'totalCredits', 'cgpa', 'allSemesters', 'semesterGPAs'];
    echo "\nRequired variables check:\n";
    foreach ($required_vars as $var) {
        $exists = isset($data[$var]) ? '✅' : '❌';
        $value = isset($data[$var]) ? $data[$var] : 'MISSING';
        echo "$exists $var: $value\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    echo "File: " . $e->getFile() . "\n";
}

echo "\n=== Test Complete ===\n";
