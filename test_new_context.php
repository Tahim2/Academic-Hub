<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Testing updated context detection:\n\n";

// Test the new method
$testUrls = [
    '/admin/settings',
    '/admin/profile',
    '/settings', 
    '/profile'
];

foreach ($testUrls as $url) {
    echo "Testing URL: $url\n";
    
    $isAdminContext = str_starts_with($url, '/admin/');
    echo "  str_starts_with('{$url}', '/admin/'): " . ($isAdminContext ? 'Yes' : 'No') . "\n";
    
    $dashboardRoute = $isAdminContext ? 'admin.dashboard' : 'dashboard';
    $profileRoute = $isAdminContext ? 'admin.profile' : 'profile'; 
    $settingsRoute = $isAdminContext ? 'admin.settings' : 'settings';
    
    echo "  Dashboard: $dashboardRoute\n";
    echo "  Profile: $profileRoute\n";
    echo "  Settings: $settingsRoute\n\n";
}
