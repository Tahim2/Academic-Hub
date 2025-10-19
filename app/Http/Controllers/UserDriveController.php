<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\Resource;

class UserDriveController extends Controller
{
    /**
     * Upload a file to the authenticated user's Google Drive
     */
    public function uploadFile(Request $request)
    {
        \Log::info('UserDriveController::uploadFile called', [
            'method' => $request->method(),
            'url' => $request->url(),
            'headers' => $request->headers->all(),
            'has_file' => $request->hasFile('file')
        ]);
        
        $user = Auth::user();
        
        // Check if user has Google access token
        if (!$user->google_access_token) {
            return response()->json([
                'success' => false,
                'error' => 'No Google Drive access. Please connect your Google account first.',
                'action_required' => 'Visit /auth/google to connect your Google Drive'
            ], 401);
        }

        $accessToken = $user->google_access_token;

        // Test token validity first
        $testResponse = Http::withHeaders([
            'Authorization' => 'Bearer ' . $accessToken,
        ])->get('https://www.googleapis.com/drive/v3/about?fields=user');

        \Log::info('Token test result', [
            'successful' => $testResponse->successful(),
            'status' => $testResponse->status(),
            'body' => $testResponse->body()
        ]);

        // If token expired, try to refresh it
        if (!$testResponse->successful() && $user->google_refresh_token) {
            \Log::info('Attempting to refresh token');
            $newToken = $this->refreshAccessToken($user);
            if ($newToken) {
                $accessToken = $newToken;
                \Log::info('Token refreshed successfully');
            } else {
                \Log::error('Token refresh failed');
                return response()->json([
                    'success' => false,
                    'error' => 'Google Drive access expired. Please reconnect your account.',
                    'action_required' => 'Visit /auth/google to reconnect your Google Drive'
                ], 401);
            }
        }

        // Validate request
        try {
            $request->validate([
                'file' => 'required|file|max:51200', // 50MB limit to match form
                'folder_name' => 'sometimes|string|max:255'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Upload validation failed', [
                'errors' => $e->errors(),
                'file_size' => $request->hasFile('file') ? $request->file('file')->getSize() : 'no file'
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Validation failed: ' . implode(', ', $e->validator->errors()->all())
            ], 422);
        }

        try {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $fileContent = file_get_contents($file->getPathname());
            $mimeType = $file->getMimeType();

            // Create folder if specified
            $parentId = null;
            if ($request->folder_name) {
                $parentId = $this->createOrGetFolder($request->folder_name, $accessToken);
            }

            // Prepare metadata
            $metadata = ['name' => $fileName];
            if ($parentId) {
                $metadata['parents'] = [$parentId];
            }

            // Upload file using multipart
            $boundary = 'foo_bar_baz';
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
            ->post('https://www.googleapis.com/upload/drive/v3/files?uploadType=multipart&fields=id,name,webViewLink,size');

            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Upload failed: ' . ($response->json()['error']['message'] ?? 'Unknown error')
                ], 500);
            }

            $fileData = $response->json();
            
            // Save file information to database
            $resource = Resource::create([
                'title' => $file->getClientOriginalName(),
                'description' => $request->input('description', ''),
                'course_id' => null, // For general resources, no specific course
                'uploaded_by' => $user->id,
                'type' => 'file',
                'google_drive_id' => $fileData['id'],
                'file_type' => $file->getClientOriginalExtension(),
                'file_size' => $fileData['size'] ?? $file->getSize(),
                'is_approved' => true // Auto-approve user uploads
            ]);
            
            // Log the upload
            \Log::info('File uploaded to user Drive', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'file_id' => $fileData['id'],
                'file_name' => $fileData['name'],
                'file_size' => $fileData['size'] ?? 'unknown',
                'resource_id' => $resource->id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'File uploaded successfully to your Google Drive!',
                'file_id' => $fileData['id'],
                'file_name' => $fileData['name'],
                'webViewLink' => $fileData['webViewLink'] ?? 'https://drive.google.com/file/d/' . $fileData['id'] . '/view',
                'size' => $fileData['size'] ?? null,
                'uploaded_to' => $user->email,
                'upload_time' => now()->toDateTimeString()
            ]);

        } catch (\Exception $e) {
            \Log::error('Drive upload failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Upload failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create or get folder in user's Drive
     */
    private function createOrGetFolder($folderName, $accessToken)
    {
        // Search for existing folder
        $searchResponse = Http::withHeaders([
            'Authorization' => 'Bearer ' . $accessToken,
        ])->get('https://www.googleapis.com/drive/v3/files', [
            'q' => "name='{$folderName}' and mimeType='application/vnd.google-apps.folder' and trashed=false",
            'fields' => 'files(id,name)'
        ]);

        if ($searchResponse->successful()) {
            $folders = $searchResponse->json()['files'];
            if (!empty($folders)) {
                return $folders[0]['id'];
            }
        }

        // Create new folder
        $folderResponse = Http::withHeaders([
            'Authorization' => 'Bearer ' . $accessToken,
            'Content-Type' => 'application/json'
        ])->post('https://www.googleapis.com/drive/v3/files', [
            'name' => $folderName,
            'mimeType' => 'application/vnd.google-apps.folder'
        ]);

        if ($folderResponse->successful()) {
            return $folderResponse->json()['id'];
        }

        return null;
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
            \Log::info('Refreshing access token', [
                'has_refresh_token' => !empty($user->google_refresh_token),
                'has_client_id' => !empty(env('GOOGLE_CLIENT_ID')),
                'has_client_secret' => !empty(env('GOOGLE_CLIENT_SECRET'))
            ]);

            $response = Http::post('https://oauth2.googleapis.com/token', [
                'client_id' => env('GOOGLE_CLIENT_ID'),
                'client_secret' => env('GOOGLE_CLIENT_SECRET'),
                'refresh_token' => $user->google_refresh_token,
                'grant_type' => 'refresh_token'
            ]);

            \Log::info('Token refresh response', [
                'successful' => $response->successful(),
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $newAccessToken = $data['access_token'];
                
                // Update user's access token
                $user->update(['google_access_token' => $newAccessToken]);
                
                return $newAccessToken;
            }
        } catch (\Exception $e) {
            \Log::error('Token refresh failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
        }

        return null;
    }

    /**
     * Show user's Google Drive connection status
     */
    public function status()
    {
        $user = Auth::user();
        
        $hasGoogleAccess = !empty($user->google_access_token);
        $hasRefreshToken = !empty($user->google_refresh_token);
        
        if ($hasGoogleAccess) {
            // Test if token is still valid
            $testResponse = Http::withHeaders([
                'Authorization' => 'Bearer ' . $user->google_access_token,
            ])->get('https://www.googleapis.com/drive/v3/about?fields=user');
            
            $tokenValid = $testResponse->successful();
            $userInfo = $tokenValid ? $testResponse->json()['user'] : null;
        }

        return response()->json([
            'connected' => $hasGoogleAccess,
            'token_valid' => $tokenValid ?? false,
            'can_refresh' => $hasRefreshToken,
            'google_user' => $userInfo ?? null,
            'connect_url' => '/auth/google'
        ]);
    }
}
