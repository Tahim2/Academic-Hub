<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;
use App\Models\StudentCourse;
use App\Models\FacultyCourseAssignment;
use App\Models\Resource;

class ResourcesController extends Controller
{
    /**
     * Get user's courses for resources (enrolled courses for students, assigned courses for faculty)
     */
    public function getCourses()
    {
        $user = Auth::user();
        $courses = collect();
        
        if ($user->role === 'student') {
            // Get user's enrolled courses
            $enrolledCourses = StudentCourse::where('user_id', $user->id)
                ->where('status', 'enrolled')
                ->with(['course' => function($query) {
                    $query->select('id', 'course_code', 'course_name', 'department_id')
                          ->with('department:id,name');
                }])
                ->get();
            
            $courses = $enrolledCourses->map(function($enrollment) {
                $course = $enrollment->course;
                return [
                    'id' => $course->id,
                    'course_code' => $course->course_code,
                    'course_name' => $course->course_name,
                    'display_name' => $course->course_code . ' - ' . $course->course_name,
                    'department' => $course->department->name ?? 'Unknown',
                    'enrollment_status' => $enrollment->status
                ];
            });
        } elseif ($user->role === 'faculty') {
            // Get faculty's assigned courses
            $assignedCourses = FacultyCourseAssignment::where('faculty_id', $user->id)
                ->where('is_active', true)
                ->with(['course' => function($query) {
                    $query->select('id', 'course_code', 'course_name', 'department_id')
                          ->with('department:id,name');
                }])
                ->get();
            
            $courses = $assignedCourses->map(function($assignment) {
                $course = $assignment->course;
                return [
                    'id' => $course->id,
                    'course_code' => $course->course_code,
                    'course_name' => $course->course_name,
                    'display_name' => $course->course_code . ' - ' . $course->course_name,
                    'department' => $course->department->name ?? 'Unknown',
                    'assignment_status' => 'active'
                ];
            });
        }
        
        return response()->json([
            'success' => true,
            'courses' => $courses,
            'total_courses' => $courses->count()
        ]);
    }

    /**
     * Upload file to course-specific folder in user's Google Drive
     */
    public function uploadFile(Request $request)
    {
        $user = Auth::user();
        
        // Check if user has Google access token
        if (!$user->google_access_token) {
            return response()->json([
                'success' => false,
                'error' => 'No Google Drive access. Please connect your Google account first.',
                'action_required' => 'Visit /auth/google to connect your Google Drive'
            ], 401);
        }

        // Validate request
        $request->validate([
            'file' => 'required|file|max:51200', // 50MB limit
            'course_id' => 'required|exists:courses,id',
            'description' => 'sometimes|string|max:500'
        ]);

        // Check if user is enrolled in this course
        $enrollment = StudentCourse::where('user_id', $user->id)
            ->where('course_id', $request->course_id)
            ->where('status', 'enrolled')
            ->with('course')
            ->first();

        if (!$enrollment) {
            return response()->json([
                'success' => false,
                'error' => 'You are not enrolled in this course.'
            ], 403);
        }

        $course = $enrollment->course;
        $accessToken = $user->google_access_token;

        // Test token validity first
        $testResponse = Http::withHeaders([
            'Authorization' => 'Bearer ' . $accessToken,
        ])->get('https://www.googleapis.com/drive/v3/about?fields=user');

        // If token expired, try to refresh it
        if (!$testResponse->successful() && $user->google_refresh_token) {
            $newToken = $this->refreshAccessToken($user);
            if ($newToken) {
                $accessToken = $newToken;
            } else {
                return response()->json([
                    'success' => false,
                    'error' => 'Google Drive access expired. Please reconnect your account.',
                    'action_required' => 'Visit /auth/google to reconnect your Google Drive'
                ], 401);
            }
        }

        try {
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $timestamp = now()->format('Y-m-d_H-i-s');
            $fileName = $timestamp . '_' . $originalName;
            $fileContent = file_get_contents($file->getPathname());
            $mimeType = $file->getMimeType();
            $fileSize = $file->getSize();

            // Create course folder name
            $folderName = "StudentHub - {$course->course_code} - {$course->course_name}";

            // Get or create course folder
            $folderId = $this->getOrCreateCourseFolder($folderName, $accessToken);
            
            if (!$folderId) {
                return response()->json([
                    'success' => false,
                    'error' => 'Failed to create or access course folder in Google Drive.'
                ], 500);
            }

            // Prepare metadata with folder parent
            $metadata = [
                'name' => $fileName,
                'parents' => [$folderId]
            ];

            // Add description if provided
            if ($request->description) {
                $metadata['description'] = $request->description;
            }

            // Upload file using multipart
            $boundary = 'resource_upload_boundary_' . uniqid();
            $body = "--{$boundary}\r\n" .
                    "Content-Type: application/json; charset=UTF-8\r\n\r\n" .
                    json_encode($metadata) . "\r\n" .
                    "--{$boundary}\r\n" .
                    "Content-Type: {$mimeType}\r\n\r\n" .
                    $fileContent . "\r\n" .
                    "--{$boundary}--";

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => "multipart/related; boundary=\"{$boundary}\""
            ])->withBody($body, "multipart/related; boundary=\"{$boundary}\"")
            ->post('https://www.googleapis.com/upload/drive/v3/files?uploadType=multipart&fields=id,name,webViewLink,size,createdTime');

            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Upload failed: ' . ($response->json()['error']['message'] ?? 'Unknown error')
                ], 500);
            }

            $fileData = $response->json();
            
            // Save file information to database
            $resource = Resource::create([
                'title' => $originalName,
                'description' => $request->input('description', ''),
                'course_id' => $course->id,
                'uploaded_by' => $user->id,
                'type' => 'file',
                'google_drive_id' => $fileData['id'],
                'file_type' => $file->getClientOriginalExtension(),
                'file_size' => $fileData['size'] ?? $fileSize,
                'is_approved' => true // Auto-approve course uploads
            ]);
            
            // Log the upload
            \Log::info('Course resource uploaded', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'course_id' => $course->id,
                'course_code' => $course->course_code,
                'file_id' => $fileData['id'],
                'file_name' => $fileData['name'],
                'original_name' => $originalName,
                'file_size' => $fileSize,
                'folder_name' => $folderName,
                'resource_id' => $resource->id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'File uploaded successfully to your course folder!',
                'file_info' => [
                    'id' => $fileData['id'],
                    'name' => $fileData['name'],
                    'original_name' => $originalName,
                    'size' => $fileSize,
                    'webViewLink' => $fileData['webViewLink'] ?? 'https://drive.google.com/file/d/' . $fileData['id'] . '/view',
                    'created_time' => $fileData['createdTime'] ?? now()->toISOString()
                ],
                'course_info' => [
                    'id' => $course->id,
                    'code' => $course->course_code,
                    'name' => $course->course_name,
                    'folder_name' => $folderName
                ],
                'upload_time' => now()->toDateTimeString(),
                'user_email' => $user->email
            ]);

        } catch (\Exception $e) {
            \Log::error('Course resource upload failed', [
                'user_id' => $user->id,
                'course_id' => $request->course_id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Upload failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get or create course folder in user's Google Drive
     */
    private function getOrCreateCourseFolder($folderName, $accessToken)
    {
        try {
            // Search for existing folder
            $searchResponse = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
            ])->get('https://www.googleapis.com/drive/v3/files', [
                'q' => "name='" . addslashes($folderName) . "' and mimeType='application/vnd.google-apps.folder' and trashed=false",
                'fields' => 'files(id,name)'
            ]);

            if ($searchResponse->successful()) {
                $folders = $searchResponse->json()['files'] ?? [];
                if (!empty($folders)) {
                    return $folders[0]['id'];
                }
            }

            // Create new folder if not found
            $folderResponse = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json'
            ])->post('https://www.googleapis.com/drive/v3/files', [
                'name' => $folderName,
                'mimeType' => 'application/vnd.google-apps.folder',
                'description' => 'Course resources folder created by StudentHub'
            ]);

            if ($folderResponse->successful()) {
                $folderData = $folderResponse->json();
                
                \Log::info('Course folder created', [
                    'folder_name' => $folderName,
                    'folder_id' => $folderData['id']
                ]);
                
                return $folderData['id'];
            }

        } catch (\Exception $e) {
            \Log::error('Failed to create course folder', [
                'folder_name' => $folderName,
                'error' => $e->getMessage()
            ]);
        }

        return null;
    }

    /**
     * Get files in course folder
     */
    public function getCourseFiles(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->google_access_token) {
            return response()->json([
                'success' => false,
                'error' => 'No Google Drive access'
            ], 401);
        }

        $request->validate([
            'course_id' => 'required|exists:courses,id'
        ]);

        // Check enrollment
        $enrollment = StudentCourse::where('user_id', $user->id)
            ->where('course_id', $request->course_id)
            ->with('course')
            ->first();

        if (!$enrollment) {
            return response()->json([
                'success' => false,
                'error' => 'Not enrolled in this course'
            ], 403);
        }

        $course = $enrollment->course;
        $folderName = "StudentHub - {$course->course_code} - {$course->course_name}";
        $accessToken = $user->google_access_token;

        try {
            // Get folder ID
            $folderId = $this->getOrCreateCourseFolder($folderName, $accessToken);
            
            if (!$folderId) {
                return response()->json([
                    'success' => true,
                    'files' => [],
                    'message' => 'Course folder not found or empty'
                ]);
            }

            // Get files in folder
            $filesResponse = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
            ])->get('https://www.googleapis.com/drive/v3/files', [
                'q' => "'{$folderId}' in parents and trashed=false",
                'fields' => 'files(id,name,size,createdTime,modifiedTime,webViewLink,mimeType)',
                'orderBy' => 'createdTime desc'
            ]);

            if ($filesResponse->successful()) {
                $files = $filesResponse->json()['files'] ?? [];
                
                return response()->json([
                    'success' => true,
                    'files' => $files,
                    'course' => [
                        'code' => $course->course_code,
                        'name' => $course->course_name
                    ],
                    'folder_name' => $folderName,
                    'total_files' => count($files)
                ]);
            }

            return response()->json([
                'success' => false,
                'error' => 'Failed to retrieve course files'
            ], 500);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Error retrieving files: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Refresh access token using refresh token
     */
    private function refreshAccessToken($user)
    {
        if (!$user->google_refresh_token) {
            return null;
        }

        try {
            $response = Http::post('https://oauth2.googleapis.com/token', [
                'client_id' => env('GOOGLE_CLIENT_ID'),
                'client_secret' => env('GOOGLE_CLIENT_SECRET'),
                'refresh_token' => $user->google_refresh_token,
                'grant_type' => 'refresh_token'
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $newAccessToken = $data['access_token'];
                
                // Update user's access token
                $user->update(['google_access_token' => $newAccessToken]);
                
                return $newAccessToken;
            }
        } catch (\Exception $e) {
            \Log::error('Token refresh failed for resources', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
        }

        return null;
    }

    /**
     * Show resources page
     */
    public function index()
    {
        $user = Auth::user();
        
        // Check Google Drive connection status - verify token is actually valid
        $driveConnected = false;
        if (!empty($user->google_access_token)) {
            try {
                $testResponse = \Http::withHeaders([
                    'Authorization' => 'Bearer ' . $user->google_access_token,
                ])->timeout(5)->get('https://www.googleapis.com/drive/v3/about?fields=user');
                
                $driveConnected = $testResponse->successful();
            } catch (\Exception $e) {
                $driveConnected = false;
            }
        }
        
        // Get user's uploaded resources
        $uploadedResources = Resource::where('uploaded_by', $user->id)
            ->with(['course:id,course_code,course_name'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('resources.index', [
            'driveConnected' => $driveConnected,
            'user' => $user,
            'googleAuthUrl' => route('google.login'),
            'uploadedResources' => $uploadedResources
        ]);
    }
}
