<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleBasedRouting
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();
            $currentPath = $request->path();
            $role = $user->role;
            
            // Define role-based route mappings
            $rolePrefixes = [
                'student' => 'student',
                'faculty' => 'faculty', 
                'admin' => 'admin'
            ];
            
            // Skip if already on the correct role-based path
            if (str_starts_with($currentPath, $rolePrefixes[$role] ?? '')) {
                return $next($request);
            }
            
            // Skip if accessing root path or other non-dashboard paths that shouldn't be redirected
            $skipPaths = ['/', 'login', 'register', 'logout', 'resources', 'faculty-reviews'];
            if (in_array($currentPath, $skipPaths) || str_starts_with($currentPath, 'password/') || 
                str_starts_with($currentPath, 'email/') || str_starts_with($currentPath, 'auth/')) {
                return $next($request);
            }
            
            // Define route redirections based on current path and role
            $redirectMappings = [
                'dashboard' => [
                    'student' => '/student/dashboard',
                    'faculty' => '/faculty/dashboard',
                    'admin' => '/admin/dashboard'
                ],
                'my-courses' => [
                    'student' => '/student/my-courses',
                    'faculty' => '/faculty/my-courses',
                    'admin' => '/admin/dashboard'
                ],
                'grades' => [
                    'student' => '/student/grades',
                    'faculty' => '/faculty/dashboard',
                    'admin' => '/admin/dashboard'
                ],
                'faculty-reviews' => [
                    'student' => '/student/faculty-reviews',
                    'faculty' => '/faculty/dashboard',
                    'admin' => '/admin/dashboard'
                ],
                'settings' => [
                    'student' => '/student/settings',
                    'faculty' => '/faculty/settings',
                    'admin' => '/admin/settings'
                ],
                'profile' => [
                    'student' => '/student/profile',
                    'faculty' => '/faculty/profile',
                    'admin' => '/admin/profile'
                ],
                'profile/edit' => [
                    'student' => '/student/profile/edit',
                    'faculty' => '/faculty/profile/edit',
                    'admin' => '/admin/profile/edit'
                ]
            ];
            
            // Check for exact matches
            if (isset($redirectMappings[$currentPath][$role])) {
                return redirect($redirectMappings[$currentPath][$role]);
            }
            
            // Check for pattern matches
            foreach ($redirectMappings as $pattern => $roleRoutes) {
                if (str_starts_with($currentPath, $pattern) && isset($roleRoutes[$role])) {
                    $remainingPath = substr($currentPath, strlen($pattern));
                    return redirect($roleRoutes[$role] . $remainingPath);
                }
            }
            
            // Handle courses/* routes for students
            if (str_starts_with($currentPath, 'courses/') && $role === 'student') {
                return redirect('/student/' . $currentPath);
            }
            
            // Handle grades/* routes for students  
            if (str_starts_with($currentPath, 'grades/') && $role === 'student') {
                return redirect('/student/' . $currentPath);
            }
            
            // Handle faculty-reviews/* routes for students
            if (str_starts_with($currentPath, 'faculty-reviews/') && $role === 'student') {
                return redirect('/student/' . $currentPath);
            }
        }
        
        return $next($request);
    }
}
