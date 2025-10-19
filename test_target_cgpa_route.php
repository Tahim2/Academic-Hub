<?php

// Test file to check Target CGPA route
require_once 'vendor/autoload.php';

// Test route registration
echo "Testing Target CGPA Calculator Route...\n\n";

// Check if the route exists in the registered routes
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// Get all routes
$router = $app['router'];
$routes = $router->getRoutes();

echo "Looking for grades/calculate-target route:\n";

foreach ($routes as $route) {
    if (str_contains($route->uri(), 'grades/calculate-target')) {
        echo "✓ Route found: " . $route->methods()[0] . " " . $route->uri() . "\n";
        echo "  Action: " . $route->getActionName() . "\n";
        echo "  Middleware: " . implode(', ', $route->gatherMiddleware()) . "\n";
        break;
    }
}

// Check if controller method exists
if (method_exists(\App\Http\Controllers\GradeController::class, 'calculateTargetCGPA')) {
    echo "✓ Controller method exists: GradeController::calculateTargetCGPA\n";
} else {
    echo "✗ Controller method missing: GradeController::calculateTargetCGPA\n";
}

echo "\nRoute test completed.\n";
