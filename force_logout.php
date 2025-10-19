<?php
// Simple script to force logout and then redirect to welcome page

// First, let's access the logout route
$logout_url = 'http://127.0.0.1:8000/logout';

// Initialize curl
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $logout_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_COOKIEJAR, '/dev/null'); // Don't save cookies
curl_setopt($ch, CURLOPT_COOKIEFILE, '/dev/null'); // Don't load cookies

$result = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Logout attempt HTTP code: " . $http_code . "\n";

// Now access the welcome page
$welcome_url = 'http://127.0.0.1:8000/';
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $welcome_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

$result = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Welcome page HTTP code: " . $http_code . "\n";
echo "Page content includes 'Get Started - Sign Up': " . (strpos($result, 'Get Started - Sign Up') !== false ? 'YES' : 'NO') . "\n";
echo "Page content includes 'Go to Dashboard': " . (strpos($result, 'Go to Dashboard') !== false ? 'YES' : 'NO') . "\n";
