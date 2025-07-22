<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Dashboard - Academic Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0ea5e9',
                        secondary: '#0284c7',
                        accent: '#38bdf8',
                        light: '#e0f2fe',
                        dark: '#0c4a6e',
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="h-full">
    <div class="min-h-full">
        <!-- Navigation -->
        <nav class="bg-gradient-to-r from-primary to-secondary shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <h1 class="text-2xl font-bold text-white">Academic Hub</h1>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-white">Welcome, Prof. {{ $user->name }}</span>
                        <div class="relative">
                            <button class="bg-white bg-opacity-20 text-white px-4 py-2 rounded-lg hover:bg-opacity-30 transition">
                                <i class="fas fa-chalkboard-teacher mr-2"></i>Faculty
                            </button>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">
                                <i class="fas fa-sign-out-alt mr-2"></i>Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
            <!-- Welcome Section -->
            <div class="bg-white overflow-hidden shadow rounded-lg mb-6">
                <div class="px-4 py-5 sm:p-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Welcome back, Prof. {{ $user->name }}!</h2>
                    <p class="text-gray-600">Manage your profile, view student feedback, and share resources</p>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-comments text-primary text-2xl"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Total Reviews</dt>
                                    <dd class="text-3xl font-semibold text-gray-900">{{ $stats['total_reviews'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-star text-accent text-2xl"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Average Rating</dt>
                                    <dd class="text-3xl font-semibold text-gray-900">{{ number_format($stats['average_rating'], 1) }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-book text-secondary text-2xl"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Courses Taught</dt>
                                    <dd class="text-3xl font-semibold text-gray-900">{{ $stats['courses_taught'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-users text-dark text-2xl"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Students Taught</dt>
                                    <dd class="text-3xl font-semibold text-gray-900">{{ $stats['students_taught'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Features -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                <!-- My Reviews -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">My Reviews</h3>
                            <i class="fas fa-star text-yellow-400 text-xl"></i>
                        </div>
                        <p class="text-gray-600 mb-4">View and analyze reviews submitted by students for your courses.</p>
                        <div class="space-y-2">
                            <button class="w-full bg-primary text-white py-2 px-4 rounded-lg hover:bg-primary/90 transition">
                                <i class="fas fa-eye mr-2"></i>View All Reviews
                            </button>
                            <button class="w-full bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition">
                                <i class="fas fa-chart-bar mr-2"></i>Rating Analytics
                            </button>
                            <button class="w-full bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition">
                                <i class="fas fa-filter mr-2"></i>Filter by Course
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Profile Management -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">Profile Management</h3>
                            <i class="fas fa-user-cog text-blue-400 text-xl"></i>
                        </div>
                        <p class="text-gray-600 mb-4">Manage your faculty profile, courses, and verification status.</p>
                        <div class="space-y-2">
                            <button class="w-full bg-blue-500 text-white py-2 px-4 rounded-lg hover:bg-blue-600 transition">
                                <i class="fas fa-edit mr-2"></i>Edit Profile
                            </button>
                            <button class="w-full bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition">
                                <i class="fas fa-check-circle mr-2"></i>Verification Status
                            </button>
                            <button class="w-full bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition">
                                <i class="fas fa-book mr-2"></i>Manage Courses
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Course Resources -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">Course Resources</h3>
                            <i class="fas fa-cloud text-primary text-xl"></i>
                        </div>
                        <p class="text-gray-600 mb-4">Share resources and materials with your students through Google Drive integration.</p>
                        <div class="space-y-2">
                            <button class="w-full bg-primary text-white py-2 px-4 rounded-lg hover:bg-secondary transition">
                                <i class="fas fa-upload mr-2"></i>Upload Resource
                            </button>
                            <button class="w-full bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition">
                                <i class="fas fa-folder mr-2"></i>My Resources
                            </button>
                            <button class="w-full bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition">
                                <i class="fas fa-cog mr-2"></i>Manage Folders
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Faculty Tools -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Student Engagement -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Student Engagement</h3>
                        <div class="space-y-3">
                            <button class="w-full bg-purple-500 text-white py-2 px-4 rounded-lg hover:bg-purple-600 transition">
                                <i class="fas fa-comments mr-2"></i>Respond to Reviews
                            </button>
                            <button class="w-full bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition">
                                <i class="fas fa-users mr-2"></i>Student Statistics
                            </button>
                            <button class="w-full bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition">
                                <i class="fas fa-chart-line mr-2"></i>Performance Trends
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Department Information -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Department Information</h3>
                        <div class="space-y-3">
                            <div class="flex items-center space-x-3 text-sm text-gray-600">
                                <i class="fas fa-building text-blue-400"></i>
                                <span>Department: Computer Science & Engineering</span>
                            </div>
                            <div class="flex items-center space-x-3 text-sm text-gray-600">
                                <i class="fas fa-id-badge text-primary"></i>
                                <span>Faculty ID: FAC-{{ str_pad($user->id, 3, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div class="flex items-center space-x-3 text-sm text-gray-600">
                                <i class="fas fa-calendar text-purple-400"></i>
                                <span>Member since: {{ $user->created_at->format('M Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Reviews -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Reviews</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between py-3 border-b">
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-star text-yellow-400"></i>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">No reviews yet</p>
                                    <p class="text-xs text-gray-500">Students will be able to review your courses once you complete your profile setup</p>
                                </div>
                            </div>
                        </div>
                        <div class="text-center py-4">
                            <button class="bg-primary text-white py-2 px-4 rounded-lg hover:bg-primary/90 transition">
                                <i class="fas fa-user-edit mr-2"></i>Complete Profile Setup
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
