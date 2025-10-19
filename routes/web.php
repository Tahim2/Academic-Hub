<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ResourcesController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Auth;

// Home route - show welcome page
Route::get('/', function () {
    return view('welcome_new');
})->name('home');

// Test route for server connectivity (no auth required)
Route::get('/test-server', function () {
    return response()->json([
        'status' => 'Server is running!',
        'timestamp' => now(),
        'php_version' => phpversion(),
        'laravel_version' => app()->version()
    ]);
});

// Test route for admin access (no auth required for debugging)
Route::get('/test-admin-access', function () {
    try {
        $facultyCount = \App\Models\User::where('role', 'faculty')->count();
        $courseCount = \App\Models\Course::count();
        $assignmentCount = \App\Models\FacultyCourseAssignment::count();
        
        return response()->json([
            'status' => 'Database connection working!',
            'faculty_users' => $facultyCount,
            'courses' => $courseCount,
            'assignments' => $assignmentCount,
            'timestamp' => now()
        ]);
    } catch (Exception $e) {
        return response()->json([
            'error' => 'Database connection failed',
            'message' => $e->getMessage()
        ], 500);
    }
});

// Authentication routes
// Registration routes
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
// Registration routes

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// Google OAuth routes
Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('google.callback');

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
    
    // Alias for legacy templates that reference faculty-reviews
    Route::get('/faculty-reviews', [App\Http\Controllers\FacultyController::class, 'index'])->name('faculty-reviews');
    
    // User's Google Drive integration
    Route::get('/drive/status', [App\Http\Controllers\UserDriveController::class, 'status'])->name('drive.status');
    Route::post('/drive/upload', [App\Http\Controllers\UserDriveController::class, 'uploadFile'])->name('drive.upload');
    
    // Resources routes
    Route::get('/resources', [App\Http\Controllers\ResourcesController::class, 'index'])->name('resources.index');
    Route::get('/api/resources/courses', [App\Http\Controllers\ResourcesController::class, 'getCourses'])->name('api.resources.courses');
    Route::post('/api/resources/upload', [App\Http\Controllers\ResourcesController::class, 'uploadFile'])->name('api.resources.upload');
    Route::get('/api/resources/course-files', [App\Http\Controllers\ResourcesController::class, 'getCourseFiles'])->name('api.resources.course-files');
    
    // Profile routes
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'show'])->name('profile');
    Route::get('/profile/edit', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/picture', [App\Http\Controllers\ProfileController::class, 'updatePicture'])->name('profile.update-picture');
    
    // Alias for legacy templates that reference user-profile.update
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('user-profile.update');
    
    // Role-specific routes with proper prefixes
    
    // Student routes
    Route::prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'studentDashboard'])->name('dashboard');
        
        Route::get('/settings', function () {
            $user = Auth::user();
            if ($user->department_id) {
                $user->load('department');
            }
            return view('settings', compact('user'));
        })->name('settings');
        
        Route::get('/my-courses', [CourseController::class, 'myCourses'])->name('courses.my-courses');
        Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
        Route::post('/courses/{course}/grade', [CourseController::class, 'updateGrade'])->name('courses.update-grade');
        
        Route::get('/grades', [App\Http\Controllers\GradeController::class, 'index'])->name('grades.index');
        Route::post('/grades', [App\Http\Controllers\GradeController::class, 'store'])->name('grades.store');
        Route::put('/grades/{grade}', [App\Http\Controllers\GradeController::class, 'update'])->name('grades.update');
        Route::delete('/grades/{grade}', [App\Http\Controllers\GradeController::class, 'destroy'])->name('grades.destroy');
        Route::get('/grades/semester-stats', [App\Http\Controllers\GradeController::class, 'semesterStats'])->name('grades.semester-stats');
        Route::get('/grades/courses', [App\Http\Controllers\GradeController::class, 'getCourses'])->name('grades.get-courses');
        Route::post('/grades/save', [App\Http\Controllers\GradeController::class, 'saveGrades'])->name('grades.save');
        Route::post('/grades/calculate-target', [App\Http\Controllers\GradeController::class, 'calculateTargetCGPA'])->name('grades.calculate-target');
        
        Route::get('/faculty-reviews', [App\Http\Controllers\FacultyController::class, 'index'])->name('faculty-reviews.index');
        Route::get('/faculty-reviews/courses', [App\Http\Controllers\FacultyController::class, 'getCourses'])->name('faculty-reviews.get-courses');
        Route::get('/faculty-reviews/faculty', [App\Http\Controllers\FacultyController::class, 'getCourseFaculty'])->name('faculty-reviews.get-faculty');
        Route::post('/faculty-reviews/submit', [App\Http\Controllers\FacultyController::class, 'storeReview'])->name('faculty-reviews.store');
        
        Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'show'])->name('profile');
        Route::get('/profile/edit', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
        Route::post('/profile/picture', [App\Http\Controllers\ProfileController::class, 'updatePicture'])->name('profile.update-picture');
    });
    
    // Faculty-specific routes
    Route::prefix('faculty')->name('faculty.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'facultyDashboard'])->name('dashboard');
        Route::get('/my-courses', [App\Http\Controllers\DashboardController::class, 'facultyCourses'])->name('courses');
        Route::get('/course-students/{course}', [App\Http\Controllers\DashboardController::class, 'facultyCourseStudents'])->name('course-students');
        
        Route::get('/settings', function () {
            $user = Auth::user();
            if ($user->department_id) {
                $user->load('department');
            }
            return view('settings', compact('user'));
        })->name('settings');
        
        Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'show'])->name('profile');
        Route::get('/profile/edit', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
        Route::post('/profile/picture', [App\Http\Controllers\ProfileController::class, 'updatePicture'])->name('profile.update-picture');
        
        // Faculty reviews - view reviews about this faculty member
        Route::get('/reviews', [ReviewController::class, 'facultyReviews'])->name('reviews');
    });

    // Admin routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'adminDashboard'])->name('dashboard');
        Route::get('/courses', [CourseController::class, 'adminIndex'])->name('courses.index');
        Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
        Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
        
        Route::get('/settings', function () {
            $user = Auth::user();
            if ($user->department_id) {
                $user->load('department');
            }
            return view('settings', compact('user'));
        })->name('settings');
        
        Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'show'])->name('profile');
        Route::get('/profile/edit', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
        Route::post('/profile/picture', [App\Http\Controllers\ProfileController::class, 'updatePicture'])->name('profile.update-picture');
        
        // New Admin routes for Students and Faculty management
        Route::get('/students', [App\Http\Controllers\Admin\StudentController::class, 'index'])->name('students.index');
        Route::get('/students/search', [App\Http\Controllers\Admin\StudentController::class, 'search'])->name('students.search');
        Route::get('/faculty', [App\Http\Controllers\Admin\FacultyController::class, 'index'])->name('faculty.index');
        Route::get('/faculty-reviews', [App\Http\Controllers\Admin\AdminFacultyReviewController::class, 'index'])->name('faculty-reviews.index');
        Route::get('/faculty-reviews/by-department', [App\Http\Controllers\Admin\AdminFacultyReviewController::class, 'getByDepartment'])->name('faculty-reviews.by-department');
    });

    // Admin routes for course assignments
    Route::prefix('admin/course-assignments')->name('admin.course-assignments.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\CourseAssignmentController::class, 'index'])->name('index');
        Route::post('/', [App\Http\Controllers\Admin\CourseAssignmentController::class, 'store'])->name('store');
        Route::put('/{assignment}', [App\Http\Controllers\Admin\CourseAssignmentController::class, 'update'])->name('update');
        Route::delete('/{assignment}', [App\Http\Controllers\Admin\CourseAssignmentController::class, 'destroy'])->name('destroy');
        Route::post('/bulk-assign', [App\Http\Controllers\Admin\CourseAssignmentController::class, 'bulkAssign'])->name('bulk-assign');
        Route::get('/courses-by-department', [App\Http\Controllers\Admin\CourseAssignmentController::class, 'getCoursesByDepartment'])->name('courses-by-department');
        Route::get('/faculties-by-department', [App\Http\Controllers\Admin\CourseAssignmentController::class, 'getFacultiesByDepartment'])->name('faculties-by-department');
    });
});

// Test route for admin dashboard (temporary - for testing admin features)
Route::get('/test-admin', function () {
    // Get a real admin user or create a test one
    $user = \App\Models\User::where('role', 'admin')->first();
    if (!$user) {
        $user = new \stdClass();
        $user->name = 'Test Admin';
        $user->email = 'admin@diu.edu.bd';
        $user->role = 'admin';
        $user->profile_picture = null;
    }
    
    // Simulate authentication
    Auth::login($user);
    
    return redirect()->route('admin.dashboard');
})->name('test.admin');

// Test route for faculty dashboard (temporary - for testing faculty features)
Route::get('/test-faculty', function () {
    // Get a real faculty user
    $user = \App\Models\User::where('email', 'john.smith@diu.edu.bd')->first();
    
    if (!$user) {
        // Fallback to test data if user doesn't exist
        $user = new \stdClass();
        $user->name = 'Dr. John Smith';
        $user->email = 'john.smith@diu.edu.bd';
        $user->role = 'faculty';
        $user->department_id = 1;
        $user->profile_picture = null;
        $user->id = null;
    }
    
    // Call the faculty dashboard method
    $controller = new \App\Http\Controllers\DashboardController();
    $reflection = new \ReflectionClass($controller);
    $method = $reflection->getMethod('facultyDashboard');
    $method->setAccessible(true);
    return $method->invoke($controller, $user);
})->name('test.faculty');

// Debug route to check users in database
Route::get('/debug/users', function() {
    $users = \App\Models\User::select('id', 'name', 'email', 'role', 'email_verified_at', 'created_at')->get();
    $faculties = \App\Models\User::where('role', 'faculty')->get();
    
    return response()->json([
        'all_users' => $users,
        'faculty_users' => $faculties,
        'faculty_count' => $faculties->count(),
        'total_users' => $users->count()
    ]);
})->name('debug.users');

// Test Google Drive upload
Route::get('/test-drive-upload', [\App\Http\Controllers\DriveTestController::class, 'uploadTestFile'])->middleware('auth');
Route::post('/set-drive-token', [\App\Http\Controllers\DriveTestController::class, 'setToken'])->middleware('auth');

// Simple Drive Test (bypasses Google Client library)
Route::get('/simple-drive-test', [\App\Http\Controllers\SimpleDriveTestController::class, 'uploadTestFile'])->middleware('auth');
Route::post('/simple-drive-token', [\App\Http\Controllers\SimpleDriveTestController::class, 'setToken'])->middleware('auth');

// Debug route to check session data
Route::get('/debug-session', function() {
    $user = auth()->user();
    return response()->json([
        'session_data' => session()->all(),
        'google_access_token' => session('google_access_token'),
        'google_token' => session('google_token'),
        'user' => $user,
        'user_google_token' => $user ? $user->google_access_token : null,
        'user_google_token_length' => $user && $user->google_access_token ? strlen($user->google_access_token) : 0,
    ]);
})->middleware('auth');

// Temporary route to manually set token for testing (remove in production)
Route::get('/set-test-token', function() {
    if (!auth()->check()) {
        return response('Please login first', 401);
    }
    
    // You would replace this with a real token from Google OAuth
    $testToken = 'TEST_TOKEN_PLACEHOLDER';
    
    // Store in both session and user record
    session(['google_access_token' => $testToken]);
    auth()->user()->update(['google_access_token' => $testToken]);
    
    return response('Test token set. Now try /test-drive-upload');
})->middleware('auth');

// Route to get a fresh token using your Google credentials
Route::get('/refresh-google-token', function() {
    try {
        $client = new \Google_Client();
        $client->setClientId(env('GOOGLE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));
        $client->addScope('https://www.googleapis.com/auth/drive.file');
        $client->setAccessType('offline');
        $client->setPrompt('consent');
        
        $authUrl = $client->createAuthUrl();
        
        return response()->json([
            'auth_url' => $authUrl,
            'instructions' => 'Visit the auth_url to get a new authorization code, then use /exchange-code/{code} to get tokens'
        ]);
    } catch (Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
})->middleware('auth');

// Route to exchange authorization code for tokens
Route::get('/exchange-code/{code}', function($code) {
    try {
        $client = new \Google_Client();
        $client->setClientId(env('GOOGLE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));
        
        $token = $client->fetchAccessTokenWithAuthCode($code);
        
        if (isset($token['error'])) {
            return response()->json(['error' => $token['error_description']], 400);
        }
        
        // Store the access token
        session(['google_access_token' => $token['access_token']]);
        
        if (auth()->check()) {
            auth()->user()->update(['google_access_token' => $token['access_token']]);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Access token obtained successfully!',
            'token_info' => [
                'access_token_length' => strlen($token['access_token']),
                'expires_in' => $token['expires_in'] ?? 'unknown',
                'token_type' => $token['token_type'] ?? 'Bearer'
            ],
            'next_step' => 'Now visit /test-drive-upload to test the Drive API'
        ]);
        
    } catch (Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
})->middleware('auth');
