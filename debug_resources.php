<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Route Testing ===\n";
echo "Resources route URL: " . route('resources.index') . "\n";

echo "\n=== Testing Route Resolution ===\n";
$router = app('router');
$request = \Illuminate\Http\Request::create('/resources', 'GET');

try {
    $route = $router->getRoutes()->match($request);
    echo "Route found: " . $route->getName() . "\n";
    echo "Controller: " . $route->getActionName() . "\n";
} catch (Exception $e) {
    echo "Route resolution failed: " . $e->getMessage() . "\n";
}

echo "\n=== Testing Controller Existence ===\n";
if (class_exists('App\Http\Controllers\ResourcesController')) {
    echo "✓ ResourcesController exists\n";
    
    $controller = new \App\Http\Controllers\ResourcesController();
    if (method_exists($controller, 'index')) {
        echo "✓ index method exists\n";
    } else {
        echo "✗ index method missing\n";
    }
} else {
    echo "✗ ResourcesController missing\n";
}

echo "\n=== Testing View File ===\n";
$viewPath = resource_path('views/resources/index.blade.php');
if (file_exists($viewPath)) {
    echo "✓ resources.index view exists\n";
} else {
    echo "✗ resources.index view missing at: $viewPath\n";
}
