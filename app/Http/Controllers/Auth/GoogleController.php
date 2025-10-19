<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Department;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class GoogleController extends Controller
{
    /**
     * Redirect to Google OAuth
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')
            ->scopes([
                'openid',
                'profile',
                'email',
                'https://www.googleapis.com/auth/drive.file' // Drive file scope
            ])
            ->with([
                'prompt' => 'select_account',
                'access_type' => 'offline',
            ])
            ->redirect();
    }

    /**
     * Handle Google OAuth callback
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            // Store access token
            $accessToken = $googleUser->token;
            $refreshToken = $googleUser->refreshToken; // Important for long-term access
            
            // Check if user already exists
            $user = User::where('email', $googleUser->getEmail())->first();
            
            if ($user) {
                // User exists, update Google info and access token
                $user->update([
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'google_access_token' => $accessToken,
                    'google_refresh_token' => $refreshToken, // Store refresh token
                ]);
                
                Auth::login($user);
            } else {
                // Create new user with their own Google access token
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'password' => Hash::make(Str::random(24)),
                    'role' => 'student',
                    'department_id' => Department::where('code', 'CSE')->first()->id ?? 1,
                    'email_verified_at' => now(),
                    'google_access_token' => $accessToken,
                    'google_refresh_token' => $refreshToken,
                ]);

                Auth::login($user);
            }
            
            // Also store in session for immediate use
            session(['google_access_token' => $accessToken]);
            
            return redirect('/dashboard')->with('success', 'Successfully logged in with Google! You can now upload files to your Google Drive.');
            
        } catch (\Exception $e) {
            \Log::error('Google OAuth Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('login')->with('error', 'Google authentication failed. Please try again.');
        }
    }
}
