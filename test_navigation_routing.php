<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Testing Profile and Settings navigation routing:\n\n";

// Test different URL contexts
$testCases = [
    '/admin/profile',
    '/admin/settings', 
    '/profile',
    '/settings'
];

foreach ($testCases as $url) {
    echo "Testing URL: $url\n";
    
    // Simulate the request context
    $isAdminContext = strpos($url, '/admin/') === 0;
    
    $dashboardRoute = $isAdminContext ? 'admin.dashboard' : 'dashboard';
    $profileRoute = $isAdminContext ? 'admin.profile' : 'profile';
    $settingsRoute = $isAdminContext ? 'admin.settings' : 'settings';
    
    echo "  Dashboard Route: $dashboardRoute\n";
    echo "  Profile Route: $profileRoute\n"; 
    echo "  Settings Route: $settingsRoute\n";
    echo "  Is Admin Context: " . ($isAdminContext ? 'Yes' : 'No') . "\n";
    echo "\n";
}

echo "Route availability check:\n";
$routes = ['admin.dashboard', 'admin.profile', 'admin.settings', 'dashboard', 'profile', 'settings'];

foreach ($routes as $route) {
    try {
        $url = route($route);
        echo "✓ Route '$route' exists: $url\n";
    } catch (Exception $e) {
        echo "✗ Route '$route' missing\n";
    }
}
