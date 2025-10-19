<?php
// Quick test to check authentication and resources functionality
require 'vendor/autoload.php';
require 'bootstrap/app.php';

echo "=== Resources Button Debug Test ===" . PHP_EOL;

// Test database connection
try {
    $userCount = DB::table('users')->count();
    echo "✓ Database connected - Users: $userCount" . PHP_EOL;
} catch (Exception $e) {
    echo "✗ Database error: " . $e->getMessage() . PHP_EOL;
    exit(1);
}

// Test route registration
$routes = Illuminate\Support\Facades\Route::getRoutes();
$resourcesRoute = $routes->getByName('resources.index');

if ($resourcesRoute) {
    echo "✓ Route 'resources.index' is registered" . PHP_EOL;
    echo "  - URI: " . $resourcesRoute->uri() . PHP_EOL;
    echo "  - Middleware: " . implode(', ', $resourcesRoute->middleware()) . PHP_EOL;
} else {
    echo "✗ Route 'resources.index' not found" . PHP_EOL;
}

// Check if controller exists
if (class_exists('App\Http\Controllers\ResourcesController')) {
    echo "✓ ResourcesController class exists" . PHP_EOL;
} else {
    echo "✗ ResourcesController class missing" . PHP_EOL;
}

// Check if view exists
$viewPath = resource_path('views/resources/index.blade.php');
if (file_exists($viewPath)) {
    echo "✓ Resources view exists at: $viewPath" . PHP_EOL;
} else {
    echo "✗ Resources view missing at: $viewPath" . PHP_EOL;
}

echo PHP_EOL . "=== Next Steps ===" . PHP_EOL;
echo "1. Make sure you're logged in first" . PHP_EOL;
echo "2. Then try clicking the Resources button" . PHP_EOL;
echo "3. If still not working, check browser console for JavaScript errors" . PHP_EOL;
