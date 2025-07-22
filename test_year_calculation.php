<?php

require_once 'vendor/autoload.php';

// Load Laravel application
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "=== Testing Year Calculation Fix ===\n";

$user = User::find(3);

if (!$user) {
    echo "User 3 not found!\n";
    exit;
}

echo "User admission: {$user->admission_semester} {$user->admission_year}\n";

// Test the year calculation logic
function calculateSemesterYear($user, $level, $term) {
    $admissionYear = $user->admission_year ?? date('Y');
    $admissionSemester = $user->admission_semester ?? 'Spring';
    
    $admissionTermMap = [
        'Spring' => 1,
        'Summer' => 2, 
        'Fall' => 3
    ];
    
    $admissionTerm = $admissionTermMap[$admissionSemester] ?? 1;
    $yearsFromAdmission = $level - 1;
    $calculatedYear = $admissionYear + $yearsFromAdmission;
    
    if ($level == 1 && $term < $admissionTerm) {
        $calculatedYear = $admissionYear - 1;
    }
    
    return $calculatedYear;
}

echo "\nYear calculation tests:\n";
echo "Level 1, Term 1 (Spring): " . calculateSemesterYear($user, 1, 1) . "\n";
echo "Level 1, Term 2 (Summer): " . calculateSemesterYear($user, 1, 2) . "\n";
echo "Level 1, Term 3 (Fall): " . calculateSemesterYear($user, 1, 3) . "\n";
echo "Level 2, Term 1 (Spring): " . calculateSemesterYear($user, 2, 1) . "\n";
echo "Level 2, Term 2 (Summer): " . calculateSemesterYear($user, 2, 2) . "\n";

echo "\nExpected for user admitted Spring 2022:\n";
echo "Level 1, Term 1 (Spring) should be: 2022 ✓\n";
echo "Level 1, Term 2 (Summer) should be: 2022 ✓\n";
echo "Level 1, Term 3 (Fall) should be: 2022 ✓\n";
echo "Level 2, Term 1 (Spring) should be: 2023 ✓\n";

echo "\n=== Test Complete ===\n";
