<?php

$user = App\Models\User::where('role', 'student')->first();
$assignment = App\Models\FacultyCourseAssignment::with(['faculty', 'course'])->first();

if ($user && $assignment) {
    $review = new App\Models\FacultyReview([
        'user_id' => $user->id,
        'faculty_id' => $assignment->faculty_id,
        'course_id' => $assignment->course_id,
        'overall_rating' => 4,
        'teaching_quality' => 4,
        'communication' => 4,
        'course_organization' => 4,
        'helpfulness' => 4,
        'fairness' => 4,
        'review_text' => 'Test review for duplicate prevention testing',
        'is_anonymous' => false,
        'semester_type' => 'Summer',
        'academic_year' => 2024
    ]);
    
    $review->save();
    echo "Review created successfully with ID: {$review->id}\n";
    echo "User: {$user->name}\n";
    echo "Faculty: {$assignment->faculty->name}\n";
    echo "Course: {$assignment->course->course_code}\n";
} else {
    echo "Error: Could not find user or assignment\n";
}
