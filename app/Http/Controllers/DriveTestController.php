<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Google_Client;
use Google_Service_Drive;
use Google_Service_Drive_DriveFile;

class DriveTestController extends Controller
{
    public function uploadTestFile(Request $request)
    {
        // Try to get access token from session first, then from user record
        $accessToken = session('google_access_token');
        
        if (!$accessToken && auth()->check()) {
            $accessToken = auth()->user()->google_access_token;
        }
        
        if (!$accessToken) {
            return view('drive-token-input');
        }

        if ($accessToken === 'TEST_TOKEN_PLACEHOLDER') {
            return response()->json([
                'success' => false,
                'error' => 'Test token placeholder found. Please complete Google OAuth flow to get a real access token.',
                'instructions' => 'Visit /auth/google to authenticate and get a real token'
            ], 400);
        }

        // Validate token format first
        if (strlen($accessToken) < 50 || !preg_match('/^ya29\./', $accessToken)) {
            return response()->json([
                'success' => false,
                'error' => 'Invalid access token format. Google access tokens should start with "ya29." and be much longer.',
                'debug_info' => [
                    'token_length' => strlen($accessToken),
                    'token_prefix' => substr($accessToken, 0, 10) . '...',
                    'expected_format' => 'ya29.A0...(very long string)',
                    'current_format' => substr($accessToken, 0, 20)
                ]
            ], 400);
        }

        try {
            $client = new Google_Client();
            $client->setAccessToken($accessToken);
            $client->addScope('https://www.googleapis.com/auth/drive.file');
            
            // Check if token is expired AFTER setting it
            if ($client->isAccessTokenExpired()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Access token has expired. Please get a fresh token.',
                    'instructions' => 'Get a fresh token from OAuth Playground',
                    'debug_info' => [
                        'token_length' => strlen($accessToken),
                        'token_prefix' => substr($accessToken, 0, 20) . '...',
                        'token_valid_format' => 'yes'
                    ]
                ], 401);
            }
            
            $driveService = new Google_Service_Drive($client);

            $fileMetadata = new Google_Service_Drive_DriveFile([
                'name' => 'laravel-drive-test-' . time() . '.txt'
            ]);
            $fileContent = 'This is a test file uploaded from Laravel at ' . now();

            $file = $driveService->files->create($fileMetadata, [
                'data' => $fileContent,
                'mimeType' => 'text/plain',
                'uploadType' => 'multipart',
                'fields' => 'id, name, webViewLink, parents'
            ]);
            
            return response()->json([
                'success' => true,
                'message' => '🎉 File uploaded successfully to Google Drive!',
                'file_id' => $file->id,
                'file_name' => $file->name,
                'webViewLink' => 'https://drive.google.com/file/d/' . $file->id . '/view',
                'direct_link' => 'https://drive.google.com/open?id=' . $file->id,
                'upload_time' => now()->toDateTimeString(),
                'note' => 'Check your Google Drive to see the uploaded file!'
            ]);
            
        } catch (\Google_Service_Exception $e) {
            $errorDetails = json_decode($e->getMessage(), true);
            return response()->json([
                'success' => false,
                'error' => 'Google API Error: ' . ($errorDetails['error']['message'] ?? $e->getMessage()),
                'error_code' => $errorDetails['error']['code'] ?? $e->getCode(),
                'debug_info' => [
                    'token_length' => strlen($accessToken),
                    'token_prefix' => substr($accessToken, 0, 20) . '...'
                ]
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'debug_info' => [
                    'token_length' => strlen($accessToken),
                    'token_prefix' => substr($accessToken, 0, 20) . '...',
                    'exception_type' => get_class($e)
                ]
            ], 500);
        }
    }
    
    public function setToken(Request $request)
    {
        $token = $request->input('token');
        if (empty($token)) {
            return response('Token is required', 400);
        }
        
        // Store in both session and user record
        session(['google_access_token' => $token]);
        
        if (auth()->check()) {
            auth()->user()->update(['google_access_token' => $token]);
        }
        
        return redirect('/test-drive-upload');
    }
}
