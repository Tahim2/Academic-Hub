<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Http\Request;
use App\Http\Controllers\DashboardController;

$app = require_once __DIR__ . '/bootstrap/app.php';

// Create a request
$request = Request::create('/student/dashboard', 'GET');

try {
    // Create controller instance
    $controller = new DashboardController();
    
    // Try to access the method directly to see what variables are passed
    $reflection = new ReflectionClass($controller);
    $method = $reflection->getMethod('studentDashboard');
    
    echo "Method exists: " . ($method ? "Yes" : "No") . "\n";
    
    // Check if we can get the view data without rendering
    echo "Testing dashboard data preparation...\n";
    
    // Mock authentication
    if (!auth()->check()) {
        echo "No authenticated user found\n";
        exit(1);
    }
    
    $user = auth()->user();
    echo "User ID: " . $user->id . "\n";
    echo "User Role: " . $user->role . "\n";
    
    // Get student courses count
    $coursesCount = \App\Models\StudentCourse::where('user_id', $user->id)->count();
    echo "Student courses count: " . $coursesCount . "\n";
    
    // Test the data array that would be passed to the view
    $data = [
        'role' => $user->role,
        'facultyAssignments' => collect(),
        'currentSemester' => 'Spring 2025',
        'totalSemesters' => 8,
        'completedSemesters' => 4,
        'cgpa' => 3.5
    ];
    
    echo "Data array keys: " . implode(', ', array_keys($data)) . "\n";
    
    // Try to find the view file
    $viewPath = resource_path('views/dashboard.blade.php');
    echo "View file exists: " . (file_exists($viewPath) ? "Yes" : "No") . "\n";
    echo "View path: " . $viewPath . "\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}
