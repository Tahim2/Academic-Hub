<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Academic Hub</title>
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
                            <h1 class="text-2xl font-bold text-white">Academic Hub - Admin</h1>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-white">Welcome, {{ $user->name }}</span>
                        <div class="relative">
                            <button class="bg-white bg-opacity-20 text-white px-4 py-2 rounded-lg hover:bg-opacity-30 transition">
                                <i class="fas fa-shield-alt mr-2"></i>Administrator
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
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Admin Dashboard</h2>
                    <p class="text-gray-600">Manage users, moderate content, and oversee the entire Academic Hub platform</p>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-users text-blue-400 text-2xl"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Total Users</dt>
                                    <dd class="text-3xl font-semibold text-gray-900">{{ $stats['total_users'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-user-graduate text-primary text-2xl"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Students</dt>
                                    <dd class="text-3xl font-semibold text-gray-900">{{ $stats['total_students'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-chalkboard-teacher text-secondary text-2xl"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Faculty</dt>
                                    <dd class="text-3xl font-semibold text-gray-900">{{ $stats['total_faculty'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-triangle text-accent text-2xl"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Pending Reviews</dt>
                                    <dd class="text-3xl font-semibold text-gray-900">{{ $stats['pending_reviews'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Features -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                <!-- User Management -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">User Management</h3>
                            <i class="fas fa-users-cog text-blue-400 text-xl"></i>
                        </div>
                        <p class="text-gray-600 mb-4">Manage user accounts, roles, and permissions across the platform.</p>
                        <div class="space-y-2">
                            <button class="w-full bg-blue-500 text-white py-2 px-4 rounded-lg hover:bg-blue-600 transition">
                                <i class="fas fa-users mr-2"></i>Manage Users
                            </button>
                            <button class="w-full bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition">
                                <i class="fas fa-user-plus mr-2"></i>Add New User
                            </button>
                            <button class="w-full bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition">
                                <i class="fas fa-user-shield mr-2"></i>Role Management
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Content Moderation -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">Content Moderation</h3>
                            <i class="fas fa-shield-alt text-primary text-xl"></i>
                        </div>
                        <p class="text-gray-600 mb-4">Review and moderate faculty reviews, resources, and user-generated content.</p>
                        <div class="space-y-2">
                            <button class="w-full bg-primary text-white py-2 px-4 rounded-lg hover:bg-secondary transition">
                                <i class="fas fa-flag mr-2"></i>Review Flagged Content
                            </button>
                            <button class="w-full bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition">
                                <i class="fas fa-comments mr-2"></i>Moderate Reviews
                            </button>
                            <button class="w-full bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition">
                                <i class="fas fa-trash mr-2"></i>Delete Content
                            </button>
                        </div>
                    </div>
                </div>

                <!-- System Management -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">System Management</h3>
                            <i class="fas fa-cogs text-dark text-xl"></i>
                        </div>
                        <p class="text-gray-600 mb-4">Manage courses, departments, and Google Drive integration settings.</p>
                        <div class="space-y-2">
                            <button class="w-full bg-green-500 text-white py-2 px-4 rounded-lg hover:bg-green-600 transition">
                                <i class="fas fa-database mr-2"></i>Manage Courses
                            </button>
                            <button class="w-full bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition">
                                <i class="fas fa-building mr-2"></i>Departments
                            </button>
                            <button class="w-full bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition">
                                <i class="fas fa-cloud mr-2"></i>Google Drive Settings
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Advanced Admin Tools -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Google Drive Management -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Google Drive Management</h3>
                        <div class="space-y-3">
                            <button class="w-full bg-blue-500 text-white py-2 px-4 rounded-lg hover:bg-blue-600 transition">
                                <i class="fas fa-folder-plus mr-2"></i>Create Course Folders
                            </button>
                            <button class="w-full bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition">
                                <i class="fas fa-key mr-2"></i>Manage Permissions
                            </button>
                            <button class="w-full bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition">
                                <i class="fas fa-trash-alt mr-2"></i>Clean Up Resources
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Analytics & Reports -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Analytics & Reports</h3>
                        <div class="space-y-3">
                            <button class="w-full bg-purple-500 text-white py-2 px-4 rounded-lg hover:bg-purple-600 transition">
                                <i class="fas fa-chart-bar mr-2"></i>System Analytics
                            </button>
                            <button class="w-full bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition">
                                <i class="fas fa-file-alt mr-2"></i>Generate Reports
                            </button>
                            <button class="w-full bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition">
                                <i class="fas fa-download mr-2"></i>Export Data
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent System Activity -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent System Activity</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between py-3 border-b">
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-user-plus text-primary"></i>
                                <div>
                                    <!-- Registration reference removed -->
                                    <p class="text-xs text-gray-500">{{ $user->name }} joined as {{ $user->role }}</p>
                                </div>
                            </div>
                            <span class="text-xs text-gray-500">Just now</span>
                        </div>
                        <div class="flex items-center justify-between py-3 border-b">
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-cog text-blue-400"></i>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">System initialized</p>
                                    <p class="text-xs text-gray-500">Academic Hub platform is ready for use</p>
                                </div>
                            </div>
                            <span class="text-xs text-gray-500">Recently</span>
                        </div>
                        <div class="flex items-center justify-between py-3 border-b">
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-database text-secondary"></i>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Database ready</p>
                                    <p class="text-xs text-gray-500">All tables created and ready for data</p>
                                </div>
                            </div>
                            <span class="text-xs text-gray-500">Recently</span>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
