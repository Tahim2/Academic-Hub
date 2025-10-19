<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Testing context detection logic:\n\n";

// Simulate admin context
$_SERVER['REQUEST_URI'] = '/admin/settings';

$request = new \Illuminate\Http\Request();
$request->server->set('REQUEST_URI', '/admin/settings');

// Test the context detection
$isAdminContext = $request->is('admin/*');
echo "Request URI: /admin/settings\n";
echo "Is admin context: " . ($isAdminContext ? 'Yes' : 'No') . "\n\n";

// Test with Laravel's actual request helper
echo "Testing with Laravel request helper:\n";
try {
    $isAdminContext2 = request()->is('admin/*');
    echo "Laravel request()->is('admin/*'): " . ($isAdminContext2 ? 'Yes' : 'No') . "\n";
} catch (Exception $e) {
    echo "Error with Laravel request: " . $e->getMessage() . "\n";
}

// Test URL path parsing
$testUrls = [
    '/admin/settings',
    '/admin/profile', 
    '/settings',
    '/profile'
];

echo "\nTesting URL pattern matching:\n";
foreach ($testUrls as $url) {
    $isAdmin = strpos($url, '/admin/') === 0 || preg_match('/^\/admin\//', $url);
    echo "URL: $url -> Admin context: " . ($isAdmin ? 'Yes' : 'No') . "\n";
}
