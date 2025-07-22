<?php

// Simple test to validate view rendering with semester data

echo "=== Testing View Rendering ===\n";

// Test array structure that should work in the view
$testSemesterData = [
    [
        'key' => 'Level 1 - Term 1',
        'level' => 1,
        'term' => 1,
        'name' => 'Spring',
        'year' => 2024,
        'gpa' => 3.90,
        'credits' => 15,
        'courses' => collect([]) // Empty collection for testing
    ]
];

echo "Test data structure:\n";
foreach ($testSemesterData as $index => $semester) {
    echo "Semester {$index}:\n";
    
    // Test the same array access that's failing in the view
    try {
        echo "  name: " . $semester['name'] . "\n";
        echo "  year: " . $semester['year'] . "\n";
        echo "  level: " . $semester['level'] . "\n";
        echo "  gpa: " . number_format($semester['gpa'], 2) . "\n";
        echo "  credits: " . $semester['credits'] . "\n";
        echo "  courses count: " . count($semester['courses']) . "\n";
        echo "  ✅ All array access works fine\n";
    } catch (Exception $e) {
        echo "  ❌ Error: " . $e->getMessage() . "\n";
    }
}

echo "\nThe error 'Trying to access array offset on value of type int' suggests that\n";
echo "the \$semester variable in the foreach loop is an integer instead of an array.\n";
echo "This shouldn't happen with our current controller structure.\n";

echo "\n=== Test Complete ===\n";
