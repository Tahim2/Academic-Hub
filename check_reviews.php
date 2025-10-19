<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Faculty Reviews count: " . App\Models\FacultyReview::count() . PHP_EOL;

$sampleReview = App\Models\FacultyReview::with(['user', 'course'])->first();
if ($sampleReview) {
    echo "Sample review data:" . PHP_EOL;
    echo "Overall Rating: " . $sampleReview->overall_rating . PHP_EOL;
    echo "Teaching Quality: " . $sampleReview->teaching_quality . PHP_EOL;
    echo "Communication: " . $sampleReview->communication . PHP_EOL;
    echo "Course Organization: " . $sampleReview->course_organization . PHP_EOL;
    echo "Helpfulness: " . $sampleReview->helpfulness . PHP_EOL;
    echo "Fairness: " . $sampleReview->fairness . PHP_EOL;
    echo "Course: " . ($sampleReview->course->course_name ?? 'N/A') . PHP_EOL;
    echo "Student: " . ($sampleReview->user->name ?? 'N/A') . PHP_EOL;
} else {
    echo "No review data found" . PHP_EOL;
}
