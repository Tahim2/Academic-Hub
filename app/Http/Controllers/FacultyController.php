<?php

namespace App\Http\Controllers;

use App\Models\FacultyProfile;
use App\Models\Department;
use App\Models\Course;
use App\Models\ComprehensiveCourse;
use App\Models\FacultyReview;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FacultyController extends Controller
{
    /**
     * Display faculty review page with semester and course selection
     */
    public function index(Request $request)
    {
        $user = Auth::user() ?? (object)[
            'id' => 1, 
            'name' => 'Test Student', 
            'role' => 'student', 
            'department_id' => 1,
            'admission_semester' => 'Spring',
            'admission_year' => 2022
        ];

        // Get all semesters for dropdown
        $semesters = [];
        for ($level = 1; $level <= 4; $level++) {
            for ($term = 1; $term <= 3; $term++) {
                $semesterNames = [1 => 'Spring', 2 => 'Summer', 3 => 'Fall'];
                $semesterName = $semesterNames[$term] ?? "Term {$term}";
                $semesters[] = [
                    'level' => $level,
                    'term' => $term,
                    'name' => $semesterName,
                    'display' => "Level {$level} - {$semesterName}"
                ];
            }
        }

        return view('faculty-reviews', compact('semesters'));
    }

    /**
     * Get courses for selected semester (AJAX)
     */
    public function getCourses(Request $request)
    {
        $level = $request->get('level');
        $term = $request->get('term');

        if (!$level || !$term) {
            return response()->json(['error' => 'Level and term are required'], 400);
        }

        $courses = ComprehensiveCourse::where('level', $level)
            ->where('term', $term)
            ->where('department', 'CSE') // Assuming CSE department
            ->select('id', 'code', 'title', 'credits')
            ->get();

        return response()->json(['courses' => $courses]);
    }

    /**
     * Get faculty for selected course (AJAX)
     */
    public function getCourseFaculty(Request $request)
    {
        $courseId = $request->get('course_id');
        
        if (!$courseId) {
            return response()->json(['error' => 'Course ID is required'], 400);
        }

        // For demo purposes, we'll assign random faculty to courses
        // In a real system, you'd have a course_faculty table
        $faculty = FacultyProfile::with(['user', 'department'])
            ->where('department_id', 1) // CSE department
            ->where('is_verified', true)
            ->inRandomOrder()
            ->first();

        if (!$faculty) {
            return response()->json(['error' => 'No faculty assigned to this course'], 404);
        }

        return response()->json(['faculty' => $faculty]);
    }

    /**
     * Store faculty review
     */
    public function storeReview(Request $request)
    {
        $request->validate([
            'faculty_id' => 'required|exists:faculty_profiles,id',
            'course_id' => 'required|exists:comprehensive_courses,id',
            'overall_rating' => 'required|integer|min:1|max:5',
            'teaching_quality' => 'required|integer|min:1|max:5',
            'communication' => 'required|integer|min:1|max:5',
            'course_organization' => 'required|integer|min:1|max:5',
            'helpfulness' => 'required|integer|min:1|max:5',
            'fairness' => 'required|integer|min:1|max:5',
            'review_text' => 'nullable|string|max:1000',
            'anonymous' => 'boolean'
        ]);

        $user = Auth::user() ?? (object)['id' => 1];

        // Check if user has already reviewed this faculty for this course
        $existingReview = FacultyReview::where('faculty_id', $request->faculty_id)
            ->where('user_id', $user->id)
            ->where('course_id', $request->course_id)
            ->first();

        if ($existingReview) {
            return response()->json(['error' => 'You have already reviewed this faculty for this course'], 422);
        }

        // Create the review
        $review = FacultyReview::create([
            'faculty_id' => $request->faculty_id,
            'user_id' => $user->id,
            'course_id' => $request->course_id,
            'overall_rating' => $request->overall_rating,
            'teaching_quality' => $request->teaching_quality,
            'communication' => $request->communication,
            'course_organization' => $request->course_organization,
            'helpfulness' => $request->helpfulness,
            'fairness' => $request->fairness,
            'review_text' => $request->review_text,
            'is_anonymous' => $request->boolean('anonymous', false)
        ]);

        // Update faculty average rating
        $this->updateFacultyRating($request->faculty_id);

        return response()->json([
            'success' => true,
            'message' => 'Review submitted successfully!'
        ]);
    }

    /**
     * Update faculty average rating
     */
    private function updateFacultyRating($facultyId)
    {
        $reviews = FacultyReview::where('faculty_id', $facultyId)->get();
        $averageRating = $reviews->avg('overall_rating');
        $totalReviews = $reviews->count();

        FacultyProfile::where('id', $facultyId)->update([
            'average_rating' => round($averageRating, 2),
            'total_reviews' => $totalReviews
        ]);
    }
    
    public function show($id)
    {
        $faculty = FacultyProfile::with(['user', 'department', 'approvedReviews.course', 'approvedReviews.student'])
                                ->findOrFail($id);

        // Get courses taught by this faculty (from reviews) and department courses
        $reviewedCourses = Course::whereHas('facultyReviews', function ($q) use ($id) {
            $q->where('faculty_id', $id)->where('is_approved', true);
        })->get();

        // Get all courses from faculty's department for review selection
        $departmentCourses = Course::where('department_id', $faculty->department_id)->get();
        $courses = $reviewedCourses->merge($departmentCourses)->unique('id');

        // Check if current user already reviewed this faculty
        $existingReview = null;
        if (auth()->check() && auth()->user()->isStudent()) {
            $existingReview = FacultyReview::where('faculty_id', $faculty->id)
                ->where('student_id', auth()->id())
                ->first();
        }

        // Get recent reviews
        $recentReviews = $faculty->approvedReviews()
                               ->with(['course', 'student'])
                               ->latest()
                               ->take(10)
                               ->get();

        // Calculate rating distribution
        $ratingDistribution = $faculty->approvedReviews()
                                    ->selectRaw('rating, COUNT(*) as count')
                                    ->groupBy('rating')
                                    ->orderBy('rating', 'desc')
                                    ->pluck('count', 'rating')
                                    ->toArray();

        return view('faculty.profile', compact('faculty', 'courses', 'recentReviews', 'ratingDistribution', 'existingReview'));
    }
}
