<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== Testing Updated Faculty Filtering Logic ===\n";

$controller = new App\Http\Controllers\Admin\CourseAssignmentController();

echo "\n1. Testing CSE Department (ID: 1) - Should show only CSE faculty:\n";
echo "================================================================\n";
$requestCSE = new Illuminate\Http\Request(['department_id' => 1]);
$responseCSE = $controller->getFacultiesByDepartment($requestCSE);
$cseFaculties = $responseCSE->getData(true);

echo "Found " . count($cseFaculties) . " CSE faculty members:\n";
foreach ($cseFaculties as $faculty) {
    echo "✓ {$faculty['name']} ({$faculty['email']})\n";
}

echo "\n2. Testing EEE Department (ID: 2) - Should show EEE faculty (if any):\n";
echo "====================================================================\n";
$requestEEE = new Illuminate\Http\Request(['department_id' => 2]);
$responseEEE = $controller->getFacultiesByDepartment($requestEEE);
$eeeFaculties = $responseEEE->getData(true);

echo "Found " . count($eeeFaculties) . " EEE faculty members:\n";
if (count($eeeFaculties) > 0) {
    foreach ($eeeFaculties as $faculty) {
        echo "✓ {$faculty['name']} ({$faculty['email']})\n";
    }
} else {
    echo "No EEE faculty found (as expected - no emails contain 'eee')\n";
}

echo "\n3. Testing No Department Selected - Should show all DIU faculty:\n";
echo "===============================================================\n";
$requestAll = new Illuminate\Http\Request([]);
$responseAll = $controller->getFacultiesByDepartment($requestAll);
$allFaculties = $responseAll->getData(true);

echo "Found " . count($allFaculties) . " total faculty members:\n";
foreach ($allFaculties as $faculty) {
    echo "✓ {$faculty['name']} ({$faculty['email']})\n";
}

echo "\n4. Verification:\n";
echo "===============\n";

// Check if CSE filtering is working correctly
$expectedCSECount = 2; // Mir Faiyaz Hossain and Md Assaduzzaman
$actualCSECount = count($cseFaculties);

if ($actualCSECount === $expectedCSECount) {
    echo "✅ SUCCESS: CSE department filtering shows correct number of faculty ({$actualCSECount})\n";
    
    // Check if the correct faculty are shown
    $cseFacultyEmails = array_column($cseFaculties, 'email');
    $expectedEmails = ['faiyazhossain.cse@diu.edu.bd', 'assaduzzaman.cse@diu.edu.bd'];
    
    $correctFaculty = true;
    foreach ($expectedEmails as $email) {
        if (!in_array($email, $cseFacultyEmails)) {
            $correctFaculty = false;
            break;
        }
    }
    
    if ($correctFaculty) {
        echo "✅ SUCCESS: Correct CSE faculty members are shown\n";
    } else {
        echo "❌ ERROR: Wrong CSE faculty members shown\n";
    }
} else {
    echo "❌ ERROR: CSE department filtering shows wrong number of faculty (expected {$expectedCSECount}, got {$actualCSECount})\n";
}

// Check if non-CSE faculty are excluded
$excludedFaculty = [];
foreach ($allFaculties as $faculty) {
    if (!in_array($faculty['email'], array_column($cseFaculties, 'email'))) {
        $excludedFaculty[] = $faculty['name'];
    }
}

if (count($excludedFaculty) > 0) {
    echo "✅ SUCCESS: Non-CSE faculty properly excluded from CSE department:\n";
    foreach ($excludedFaculty as $name) {
        echo "  - {$name}\n";
    }
} else {
    echo "❌ ERROR: No faculty were excluded from CSE department\n";
}
