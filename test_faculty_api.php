<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== Testing Faculty API Endpoint ===\n";

// Test the controller method directly
$controller = new App\Http\Controllers\Admin\CourseAssignmentController();

// Mock the request with department_id=1 (CSE department)
$request = new Illuminate\Http\Request(['department_id' => 1]);

echo "Testing getFacultiesByDepartment with department_id=1 (CSE):\n";
$response = $controller->getFacultiesByDepartment($request);

if ($response instanceof Illuminate\Http\JsonResponse) {
    $data = $response->getData(true);
    echo "Found " . count($data) . " faculty members:\n";
    foreach ($data as $faculty) {
        echo "- {$faculty['name']} ({$faculty['email']})\n";
    }
} else {
    echo "Unexpected response type\n";
}

echo "\n=== Testing without department_id (should show all DIU faculty) ===\n";
$requestAll = new Illuminate\Http\Request([]);
$responseAll = $controller->getFacultiesByDepartment($requestAll);

if ($responseAll instanceof Illuminate\Http\JsonResponse) {
    $dataAll = $responseAll->getData(true);
    echo "Found " . count($dataAll) . " faculty members (all DIU faculty):\n";
    foreach ($dataAll as $faculty) {
        echo "- {$faculty['name']} ({$faculty['email']})\n";
    }
} else {
    echo "Unexpected response type\n";
}
