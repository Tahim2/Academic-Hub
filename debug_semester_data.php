<?php

require_once 'vendor/autoload.php';

// Load Laravel application
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Http\Controllers\GradeController;
use Illuminate\Http\Request;

echo "=== Debug Semester Data Structure ===\n";

try {
    // Create a mock request
    $request = new Request();
    
    // Create controller instance
    $controller = new GradeController();
    
    // Test the index method
    $response = $controller->index($request);
    
    // Get the view data
    $data = $response->getData();
    
    echo "Semester Data Details:\n";
    $semesterData = $data['semesterData'];
    
    echo "Type: " . gettype($semesterData) . "\n";
    echo "Count: " . count($semesterData) . "\n\n";
    
    foreach ($semesterData as $index => $semester) {
        echo "Semester {$index}:\n";
        echo "  Type: " . gettype($semester) . "\n";
        
        if (is_array($semester)) {
            echo "  Keys: " . implode(', ', array_keys($semester)) . "\n";
            foreach ($semester as $key => $value) {
                $valueType = gettype($value);
                if (is_object($value)) {
                    echo "    {$key}: {$valueType} (class: " . get_class($value) . ")\n";
                } elseif (is_array($value)) {
                    echo "    {$key}: {$valueType} (count: " . count($value) . ")\n";
                } else {
                    echo "    {$key}: {$valueType} ({$value})\n";
                }
            }
        } else {
            echo "  Value: {$semester}\n";
        }
        echo "\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    echo "File: " . $e->getFile() . "\n";
}

echo "=== Debug Complete ===\n";
