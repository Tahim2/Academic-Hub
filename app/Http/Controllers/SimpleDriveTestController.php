<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SimpleDriveTestController extends Controller
{
    public function uploadTestFile(Request $request)
    {
        // Try to get access token from session first, then from user record
        $accessToken = session('google_access_token');
        
        if (!$accessToken && auth()->check()) {
            $accessToken = auth()->user()->google_access_token;
        }
        
        if (!$accessToken) {
            return view('simple-drive-test');
        }

        // Validate token format first
        if (strlen($accessToken) < 30) {
            return response()->json([
                'success' => false,
                'error' => 'Access token too short. Please provide a valid Google access token.',
                'debug_info' => [
                    'token_length' => strlen($accessToken),
                    'expected_length' => 'Usually 100+ characters'
                ]
            ], 400);
        }

        try {
            // Test the token with a simple API call first
            $testResponse = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
            ])->get('https://www.googleapis.com/drive/v3/about?fields=user');

            if (!$testResponse->successful()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Token validation failed: ' . $testResponse->json()['error']['message'] ?? 'Invalid token',
                    'status_code' => $testResponse->status(),
                    'instructions' => 'Get a fresh token from Google OAuth Playground'
                ], 401);
            }

            // Create file content
            $fileName = 'laravel-drive-test-' . time() . '.txt';
            $fileContent = 'This is a test file uploaded from Laravel at ' . now();

            // Upload file using direct HTTP API call
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'multipart/related; boundary="foo_bar_baz"'
            ])->withBody(
                "--foo_bar_baz\r\n" .
                "Content-Type: application/json; charset=UTF-8\r\n\r\n" .
                json_encode(['name' => $fileName]) . "\r\n" .
                "--foo_bar_baz\r\n" .
                "Content-Type: text/plain\r\n\r\n" .
                $fileContent . "\r\n" .
                "--foo_bar_baz--",
                'multipart/related; boundary="foo_bar_baz"'
            )->post('https://www.googleapis.com/upload/drive/v3/files?uploadType=multipart&fields=id,name,webViewLink');

            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Upload failed: ' . ($response->json()['error']['message'] ?? 'Unknown error'),
                    'status_code' => $response->status(),
                    'debug_info' => [
                        'token_length' => strlen($accessToken),
                        'response_body' => $response->body()
                    ]
                ], 500);
            }

            $fileData = $response->json();
            
            return response()->json([
                'success' => true,
                'message' => '🎉 File uploaded successfully to Google Drive using direct HTTP API!',
                'file_id' => $fileData['id'],
                'file_name' => $fileData['name'],
                'webViewLink' => 'https://drive.google.com/file/d/' . $fileData['id'] . '/view',
                'direct_link' => 'https://drive.google.com/open?id=' . $fileData['id'],
                'upload_time' => now()->toDateTimeString(),
                'note' => 'Check your Google Drive to see the uploaded file!',
                'user_info' => $testResponse->json()['user'] ?? null
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Exception: ' . $e->getMessage(),
                'debug_info' => [
                    'token_length' => strlen($accessToken),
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
        
        return redirect('/simple-drive-test');
    }
}
