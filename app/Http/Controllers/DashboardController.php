<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\FacultyReview;
use App\Models\Resource;
use App\Models\StudentGrade;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // If no user is authenticated, create a fake user for testing
        if (!$user) {
            $user = new \stdClass();
            $user->name = 'Test Student';
            $user->email = 'test@diu.edu.bd';
            $user->role = 'student';
            $user->department_id = 1;
        }
        
        switch ($user->role) {
            case 'student':
                return $this->studentDashboard($user);
            case 'faculty':
                return $this->facultyDashboard($user);
            case 'admin':
                return $this->adminDashboard($user);
            default:
                return redirect()->route('login');
        }
    }

    private function studentDashboard($user = null)
    {
        if (!$user) {
            $user = Auth::user();
        }
        
        // Calculate student statistics with error handling
        try {
            $reviewsSubmitted = $user->id ? FacultyReview::where('student_id', $user->id)->count() : 0;
            $resourcesUploaded = $user->id ? Resource::where('uploaded_by', $user->id)->count() : 0;
            $coursesTracked = $user->id ? StudentGrade::where('student_id', $user->id)->distinct('course_id')->count() : 0;
            
            // Calculate CGPA
            $grades = $user->id ? StudentGrade::where('student_id', $user->id)->get() : collect();
            $totalCreditHours = $grades->sum('credit_hours');
            $totalQualityPoints = $grades->sum('quality_points');
            $currentCGPA = $totalCreditHours > 0 ? $totalQualityPoints / $totalCreditHours : 0;
        } catch (\Exception $e) {
            // Default values if there's an error
            $reviewsSubmitted = 0;
            $resourcesUploaded = 0;
            $coursesTracked = 0;
            $currentCGPA = 0;
        }
        
        $data = [
            'user' => $user,
            'stats' => [
                'reviews_submitted' => $reviewsSubmitted,
                'resources_uploaded' => $resourcesUploaded,
                'courses_tracked' => $coursesTracked,
                'current_cgpa' => round($currentCGPA, 2)
            ]
        ];
        
        return view('dashboard', $data);
    }

    private function facultyDashboard()
    {
        // Faculty-specific data
        $data = [
            'user' => Auth::user(),
            'stats' => [
                'total_reviews' => 0, // TODO: Get from database
                'average_rating' => 0.0,
                'courses_taught' => 0,
                'students_taught' => 0
            ]
        ];
        
        return view('dashboards.faculty', $data);
    }

    private function adminDashboard()
    {
        // Admin-specific data
        $data = [
            'user' => Auth::user(),
            'stats' => [
                'total_users' => User::count(),
                'total_students' => User::where('role', 'student')->count(),
                'total_faculty' => User::where('role', 'faculty')->count(),
                'pending_reviews' => 0 // TODO: Get from database
            ]
        ];
        
        return view('dashboards.admin', $data);
    }
}
