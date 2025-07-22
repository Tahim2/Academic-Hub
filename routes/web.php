<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Auth;

// Home route - show welcome page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authentication routes
// Registration routes
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
// Registration routes

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', function () {
    Auth::logout();
    return redirect()->route('login');
})->name('logout');

// Protected routes (require authentication)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/settings', function () {
        $user = Auth::user();
        
        // Load department relationship
        if ($user->department_id) {
            $user->load('department');
        }
        
        return view('settings', compact('user'));
    })->name('settings');
    
    // Course routes
    Route::get('/my-courses', [CourseController::class, 'myCourses'])->name('courses.my-courses');
    Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
    Route::post('/courses/{course}/grade', [CourseController::class, 'updateGrade'])->name('courses.update-grade');
    
    // Grades routes
    Route::get('/grades', [App\Http\Controllers\GradeController::class, 'index'])->name('grades.index');
    Route::post('/grades', [App\Http\Controllers\GradeController::class, 'store'])->name('grades.store');
    Route::put('/grades/{grade}', [App\Http\Controllers\GradeController::class, 'update'])->name('grades.update');
    Route::delete('/grades/{grade}', [App\Http\Controllers\GradeController::class, 'destroy'])->name('grades.destroy');
    Route::get('/grades/semester-stats', [App\Http\Controllers\GradeController::class, 'semesterStats'])->name('grades.semester-stats');
    Route::post('/grades/calculate-target', [App\Http\Controllers\GradeController::class, 'calculateTargetGPA'])->name('grades.calculate-target');
    
    // CGPA Tracker (redirect to grades for backward compatibility)
    Route::get('/cgpa-tracker', function() {
        return redirect()->route('grades.index');
    })->name('cgpa-tracker');
    
    // New CGPA Tracker routes
    Route::get('/grades/courses', [App\Http\Controllers\GradeController::class, 'getCourses'])->name('grades.get-courses');
    Route::post('/grades/save', [App\Http\Controllers\GradeController::class, 'saveGrades'])->name('grades.save');
    Route::post('/grades/calculate-target', [App\Http\Controllers\GradeController::class, 'calculateTargetCGPA'])->name('grades.calculate-target');
    
    // Faculty Review routes
    Route::get('/faculty-reviews', [App\Http\Controllers\FacultyController::class, 'index'])->name('faculty-reviews.index');
    Route::get('/faculty-reviews/courses', [App\Http\Controllers\FacultyController::class, 'getCourses'])->name('faculty-reviews.get-courses');
    Route::get('/faculty-reviews/faculty', [App\Http\Controllers\FacultyController::class, 'getCourseFaculty'])->name('faculty-reviews.get-faculty');
    Route::post('/faculty-reviews/submit', [App\Http\Controllers\FacultyController::class, 'storeReview'])->name('faculty-reviews.store');
    
    // Profile routes
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'show'])->name('profile');
    Route::get('/profile/edit', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/picture', [App\Http\Controllers\ProfileController::class, 'updatePicture'])->name('profile.update-picture');
    
    // Admin routes for course management
    Route::get('/admin/courses', [CourseController::class, 'adminIndex'])->name('admin.courses.index');
    Route::get('/admin/courses/create', [CourseController::class, 'create'])->name('admin.courses.create');
    Route::post('/admin/courses', [CourseController::class, 'store'])->name('admin.courses.store');
});
