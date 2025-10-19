<?php

require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->bootstrap();

// Test assignment creation
try {
    echo "Testing Faculty Course Assignment...\n";
    
    $faculty = \App\Models\User::where('role', 'faculty')->first();
    $course = \App\Models\Course::first();
    
    if (!$faculty) {
        echo "No faculty user found\n";
        exit;
    }
    
    if (!$course) {
        echo "No course found\n";
        exit;
    }
    
    echo "Faculty: {$faculty->name} (ID: {$faculty->id})\n";
    echo "Course: {$course->course_code} (ID: {$course->id})\n";
    
    // Check if assignment already exists
    $existing = \App\Models\FacultyCourseAssignment::where([
        'faculty_id' => $faculty->id,
        'course_id' => $course->id,
        'academic_year' => 2025,
        'semester_type' => 'Summer'
    ])->first();
    
    if ($existing) {
        echo "Assignment already exists: ID {$existing->id}\n";
    } else {
        $assignment = \App\Models\FacultyCourseAssignment::create([
            'faculty_id' => $faculty->id,
            'course_id' => $course->id,
            'semester' => 'Summer 2025',
            'academic_year' => 2025,
            'semester_type' => 'Summer',
            'is_active' => true
        ]);
        
        echo "Assignment created successfully! ID: {$assignment->id}\n";
    }
    
    // Count total assignments
    $total = \App\Models\FacultyCourseAssignment::count();
    echo "Total assignments in database: {$total}\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
