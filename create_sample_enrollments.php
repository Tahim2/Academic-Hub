<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== CREATING SAMPLE STUDENT ENROLLMENTS ===\n\n";

// Get students and courses
$students = \App\Models\User::where('role', 'student')->get();
$courses = \App\Models\Course::with('department')->get();

echo "Found " . $students->count() . " students and " . $courses->count() . " courses\n\n";

if ($students->count() > 0 && $courses->count() > 0) {
    // Create some sample enrollments
    $enrollments = [
        // Student 1 (Abu Tahim Habiby) - CSE courses
        [
            'student' => $students->first(),
            'courses' => ['CSE-498', 'CSE-497'] // Capstone courses
        ]
    ];
    
    $currentYear = 2025;
    $currentSemester = 3; // Summer
    
    foreach ($enrollments as $enrollment) {
        $student = $enrollment['student'];
        
        foreach ($enrollment['courses'] as $courseCode) {
            $course = $courses->where('course_code', $courseCode)->first();
            
            if ($course) {
                // Check if enrollment already exists
                $existing = \App\Models\StudentCourse::where('user_id', $student->id)
                    ->where('course_id', $course->id)
                    ->first();
                
                if (!$existing) {
                    \App\Models\StudentCourse::create([
                        'user_id' => $student->id,
                        'course_id' => $course->id,
                        'status' => 'enrolled',
                        'semester_taken' => $currentSemester,
                        'year_taken' => $currentYear,
                        'grade' => null,
                        'grade_point' => null
                    ]);
                    
                    echo "✅ Enrolled {$student->name} in {$course->course_code}\n";
                } else {
                    echo "ℹ️  {$student->name} already enrolled in {$course->course_code}\n";
                }
            } else {
                echo "❌ Course {$courseCode} not found\n";
            }
        }
    }
    
    // Add more students to CSE courses if available
    if ($students->count() > 1) {
        $otherStudents = $students->skip(1);
        $cseCourses = $courses->where('course_code', 'like', 'CSE%')->take(2);
        
        foreach ($otherStudents->take(2) as $student) {
            foreach ($cseCourses as $course) {
                $existing = \App\Models\StudentCourse::where('user_id', $student->id)
                    ->where('course_id', $course->id)
                    ->first();
                
                if (!$existing) {
                    \App\Models\StudentCourse::create([
                        'user_id' => $student->id,
                        'course_id' => $course->id,
                        'status' => 'enrolled',
                        'semester_taken' => $currentSemester,
                        'year_taken' => $currentYear,
                        'grade' => null,
                        'grade_point' => null
                    ]);
                    
                    echo "✅ Enrolled {$student->name} in {$course->course_code}\n";
                }
            }
        }
    }
    
    echo "\n=== FINAL VERIFICATION ===\n";
    $totalEnrollments = \App\Models\StudentCourse::count();
    echo "Total student enrollments: {$totalEnrollments}\n";
    
    // Show enrollments by course
    $courseEnrollments = \App\Models\StudentCourse::with(['user', 'course'])
        ->get()
        ->groupBy('course_id');
    
    foreach ($courseEnrollments as $courseId => $enrollments) {
        $course = $enrollments->first()->course;
        echo "\n📚 {$course->course_code}:\n";
        foreach ($enrollments as $enrollment) {
            echo "   - {$enrollment->user->name} ({$enrollment->status})\n";
        }
    }
    
} else {
    echo "❌ No students or courses found to create enrollments\n";
}

echo "\n=== ENROLLMENT CREATION COMPLETED ===\n";
