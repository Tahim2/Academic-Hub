<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== Testing Md Assaduzzaman Faculty Dashboard ===\n";

// Get Md Assaduzzaman (the new faculty)
$newFaculty = App\Models\User::where('email', 'assaduzzaman.cse@diu.edu.bd')->first();

if (!$newFaculty) {
    echo "ERROR: Md Assaduzzaman not found!\n";
    exit;
}

echo "Faculty: {$newFaculty->name} (ID: {$newFaculty->id})\n";
echo "Email: {$newFaculty->email}\n\n";

// Check their course assignments
echo "=== Course Assignments for Md Assaduzzaman ===\n";
$assignments = App\Models\FacultyCourseAssignment::with(['course'])
    ->where('faculty_id', $newFaculty->id)
    ->active()
    ->get();

echo "Found {$assignments->count()} course assignment(s)\n";

if ($assignments->count() > 0) {
    foreach ($assignments as $assignment) {
        echo "- {$assignment->course->course_code}: {$assignment->course->course_name}\n";
    }
} else {
    echo "No course assignments found (as expected for new faculty)\n";
}

// Test current semester assignments
echo "\n=== Current Semester Assignments ===\n";
$currentAssignments = App\Models\FacultyCourseAssignment::with(['course'])
    ->where('faculty_id', $newFaculty->id)
    ->active()
    ->currentSemester()
    ->get();

echo "Current semester assignments: {$currentAssignments->count()}\n";

// Test reviews
echo "\n=== Reviews for Md Assaduzzaman ===\n";
$reviews = App\Models\FacultyReview::where('faculty_id', $newFaculty->id)->get();
echo "Total reviews: {$reviews->count()}\n";

$avgRating = App\Models\FacultyReview::where('faculty_id', $newFaculty->id)->avg('overall_rating') ?? 0;
echo "Average rating: {$avgRating}\n";

echo "\n=== Expected Dashboard Data ===\n";
echo "Total Reviews: {$reviews->count()} (should be 0)\n";
echo "Average Rating: {$avgRating} (should be 0)\n";
echo "Courses This Semester: {$currentAssignments->count()} (should be 0)\n";
echo "Students Taught: 0 (should be 0 since no courses)\n";

echo "\n=== Testing Dashboard Controller ===\n";
try {
    $controller = new App\Http\Controllers\DashboardController();
    $dashboardData = $controller->facultyDashboard($newFaculty);
    
    if ($dashboardData instanceof Illuminate\View\View) {
        $data = $dashboardData->getData();
        echo "✅ Dashboard loads successfully!\n";
        echo "Stats returned:\n";
        echo "- Total Reviews: {$data['stats']['total_reviews']}\n";
        echo "- Average Rating: {$data['stats']['average_rating']}\n";
        echo "- Courses Taught: {$data['stats']['courses_taught']}\n";
        echo "- Students Taught: {$data['stats']['students_taught']}\n";
        echo "- Assigned Courses Count: " . count($data['assigned_courses']) . "\n";
        
        // Verify all numbers are real (zeros for new faculty)
        $allReal = (
            $data['stats']['total_reviews'] == 0 &&
            $data['stats']['average_rating'] == 0 &&
            $data['stats']['courses_taught'] == 0 &&
            $data['stats']['students_taught'] == 0 &&
            count($data['assigned_courses']) == 0
        );
        
        if ($allReal) {
            echo "✅ SUCCESS: All dashboard numbers are real (zeros for new faculty)!\n";
        } else {
            echo "❌ ERROR: Some dashboard numbers are still fake!\n";
        }
    }
} catch (Exception $e) {
    echo "❌ ERROR: Dashboard test failed - " . $e->getMessage() . "\n";
}
