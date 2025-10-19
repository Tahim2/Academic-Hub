<?php

// Test route registration
require_once 'vendor/autoload.php';

echo "Testing Student Routes for Target CGPA Calculator...\n\n";

// Load the app
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// Get all routes
$router = $app['router'];
$routes = $router->getRoutes();

echo "Student routes containing 'calculate-target':\n";

foreach ($routes as $route) {
    if (str_contains($route->uri(), 'student') && str_contains($route->uri(), 'calculate-target')) {
        echo "✓ Route found: " . implode('|', $route->methods()) . " " . $route->uri() . "\n";
        echo "  Action: " . $route->getActionName() . "\n";
        echo "  Middleware: " . implode(', ', $route->gatherMiddleware()) . "\n\n";
    }
}

echo "All routes containing 'calculate-target':\n";
foreach ($routes as $route) {
    if (str_contains($route->uri(), 'calculate-target')) {
        echo "✓ Route: " . implode('|', $route->methods()) . " " . $route->uri() . "\n";
    }
}

echo "\nTest completed.\n";
