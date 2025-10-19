<?php

// Test script to simulate faculty review submission
require_once 'vendor/autoload.php';

use Illuminate\Http\Request;
use App\Http\Controllers\FacultyController;

// Create a mock request
$data = [
    'faculty_id' => 1,
    'course_id' => 1, 
    'overall_rating' => 5,
    'teaching_quality' => 4,
    'communication' => 5,
    'course_organization' => 4,
    'helpfulness' => 5,
    'fairness' => 4,
    'review_text' => 'Test review',
    'anonymous' => false
];

// Simulate the POST request
echo "Testing faculty review submission...\n";
echo "Data: " . json_encode($data) . "\n";

// This would require Laravel bootstrap, let's use curl instead
$url = 'http://127.0.0.1:8000/faculty-reviews/submit';

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/x-www-form-urlencoded',
    'X-Requested-With: XMLHttpRequest',
    'Accept: application/json'
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

echo "HTTP Code: $httpCode\n";
echo "Response: $response\n";

curl_close($ch);
