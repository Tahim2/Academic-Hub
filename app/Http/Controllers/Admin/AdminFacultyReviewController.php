<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Department;
use App\Models\FacultyReview;
use Illuminate\Http\Request;

class AdminFacultyReviewController extends Controller
{
    public function index()
    {
        $departments = Department::all();
        return view('admin.faculty-reviews.index', compact('departments'));
    }

    public function getByDepartment(Request $request)
    {
        $request->validate([
            'department_id' => 'required|exists:departments,id'
        ]);

        $faculties = User::where('role', 'faculty')
            ->where('department_id', $request->department_id)
            ->with(['department', 'facultyReviews' => function($query) {
                $query->with('user')->orderBy('created_at', 'desc');
            }])
            ->get();

        $facultyData = $faculties->map(function ($faculty) {
            $reviews = $faculty->facultyReviews ?? collect();
            $averageRating = $reviews->count() > 0 ? $reviews->avg('overall_rating') : 0;
            
            return [
                'id' => $faculty->id,
                'name' => $faculty->name,
                'email' => $faculty->email,
                'department' => $faculty->department->name ?? 'N/A',
                'total_reviews' => $reviews->count(),
                'average_rating' => round($averageRating, 2),
                'recent_reviews' => $reviews->take(5)->map(function ($review) {
                    return [
                        'rating' => $review->overall_rating,
                        'comment' => $review->review_text,
                        'student_name' => $review->user->name ?? 'Anonymous',
                        'created_at' => $review->created_at->diffForHumans()
                    ];
                })
            ];
        });

        return response()->json([
            'success' => true,
            'faculties' => $facultyData
        ]);
    }
}
