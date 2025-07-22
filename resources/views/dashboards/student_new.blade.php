<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Academic Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#2563eb',
                        secondary: '#1d4ed8',
                        accent: '#3b82f6',
                        light: '#eff6ff',
                        dark: '#1e293b',
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar-shadow {
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
        }
        .card-shadow {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .transition-all {
            transition: all 0.3s ease;
        }
        .sidebar-item {
            transition: all 0.2s ease;
        }
        .sidebar-item:hover {
            background-color: rgba(37, 99, 235, 0.1);
            border-radius: 0.5rem;
        }
        .sidebar-item.active {
            background-color: rgba(37, 99, 235, 0.15);
            border-radius: 0.5rem;
            border-left: 4px solid #2563eb;
        }
    </style>
    <script>
        // Dark mode toggle function
        function toggleDarkMode() {
            document.documentElement.classList.toggle('dark');
            const isDark = document.documentElement.classList.contains('dark');
            localStorage.setItem('darkMode', isDark);
            
            // Update icon and text
            const moonIcon = document.querySelector('.moon-icon');
            const sunIcon = document.querySelector('.sun-icon');
            const moonText = document.querySelector('.moon-text');
            const sunText = document.querySelector('.sun-text');
            
            if (isDark) {
                moonIcon.classList.add('hidden');
                sunIcon.classList.remove('hidden');
                moonText.classList.add('hidden');
                sunText.classList.remove('hidden');
            } else {
                moonIcon.classList.remove('hidden');
                sunIcon.classList.add('hidden');
                moonText.classList.remove('hidden');
                sunText.classList.add('hidden');
            }
        }

        // Load dark mode preference
        document.addEventListener('DOMContentLoaded', function() {
            const darkMode = localStorage.getItem('darkMode') === 'true';
            if (darkMode) {
                document.documentElement.classList.add('dark');
                const moonIcon = document.querySelector('.moon-icon');
                const sunIcon = document.querySelector('.sun-icon');
                const moonText = document.querySelector('.moon-text');
                const sunText = document.querySelector('.sun-text');
                
                moonIcon.classList.add('hidden');
                sunIcon.classList.remove('hidden');
                moonText.classList.add('hidden');
                sunText.classList.remove('hidden');
            }
        });
    </script>
</head>
<body class="h-full bg-gray-50 dark:bg-gray-900 font-sans">
    <div class="min-h-full flex">
        <!-- Sidebar -->
        <div class="w-72 bg-white dark:bg-gray-800 sidebar-shadow fixed h-full z-30">
            <div class="flex flex-col h-full">
                <!-- Logo Section -->
                <div class="flex items-center justify-center h-20 px-6 bg-gradient-to-r from-primary to-secondary">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                            <i class="fas fa-graduation-cap text-primary text-xl"></i>
                        </div>
                        <div>
                            <h1 class="text-xl font-bold text-white">Academic Hub</h1>
                            <p class="text-blue-100 text-sm">Student Portal</p>
                        </div>
                    </div>
                </div>

                <!-- Navigation Menu -->
                <nav class="flex-1 px-4 py-6 space-y-2">
                    <div class="mb-6">
                        <h3 class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3">Main Menu</h3>
                        
                        <a href="#" class="sidebar-item active flex items-center px-4 py-3 text-gray-700 dark:text-gray-200 group">
                            <i class="fas fa-home mr-4 text-primary group-hover:text-primary"></i>
                            <span class="font-medium">Dashboard</span>
                        </a>
                        
                        <a href="#" class="sidebar-item flex items-center px-4 py-3 text-gray-700 dark:text-gray-200 group">
                            <i class="fas fa-star mr-4 text-gray-400 group-hover:text-primary"></i>
                            <span class="font-medium">Faculty Reviews</span>
                        </a>
                        
                        <a href="#" class="sidebar-item flex items-center px-4 py-3 text-gray-700 dark:text-gray-200 group">
                            <i class="fas fa-folder mr-4 text-gray-400 group-hover:text-primary"></i>
                            <span class="font-medium">Resources</span>
                        </a>
                        
                        <a href="#" class="sidebar-item flex items-center px-4 py-3 text-gray-700 dark:text-gray-200 group">
                            <i class="fas fa-chart-line mr-4 text-gray-400 group-hover:text-primary"></i>
                            <span class="font-medium">CGPA Tracker</span>
                        </a>
                        
                        <a href="#" class="sidebar-item flex items-center px-4 py-3 text-gray-700 dark:text-gray-200 group">
                            <i class="fas fa-calendar-alt mr-4 text-gray-400 group-hover:text-primary"></i>
                            <span class="font-medium">Schedule</span>
                        </a>
                    </div>
                    
                    <div class="mb-6">
                        <h3 class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3">Academic Tools</h3>
                        
                        <a href="#" class="sidebar-item flex items-center px-4 py-3 text-gray-700 dark:text-gray-200 group">
                            <i class="fas fa-book mr-4 text-gray-400 group-hover:text-primary"></i>
                            <span class="font-medium">Study Materials</span>
                        </a>
                        
                        <a href="#" class="sidebar-item flex items-center px-4 py-3 text-gray-700 dark:text-gray-200 group">
                            <i class="fas fa-calculator mr-4 text-gray-400 group-hover:text-primary"></i>
                            <span class="font-medium">Grade Calculator</span>
                        </a>
                        
                        <a href="#" class="sidebar-item flex items-center px-4 py-3 text-gray-700 dark:text-gray-200 group">
                            <i class="fas fa-clock mr-4 text-gray-400 group-hover:text-primary"></i>
                            <span class="font-medium">Study Planner</span>
                        </a>
                    </div>
                </nav>

                <!-- User Profile Section -->
                <div class="border-t border-gray-200 dark:border-gray-700 p-4">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-primary to-secondary rounded-full flex items-center justify-center">
                            <i class="fas fa-user-graduate text-white text-lg"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-gray-700 dark:text-gray-200">{{ $user->name }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
                            <span class="inline-block px-2 py-1 text-xs bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded-full mt-1">Student</span>
                        </div>
                    </div>
                    
                    <div class="space-y-1">
                        <button class="sidebar-item w-full flex items-center px-3 py-2 text-sm text-gray-700 dark:text-gray-200 group">
                            <i class="fas fa-user-cog mr-3 text-gray-400 group-hover:text-primary"></i>
                            <span>Profile Settings</span>
                        </button>
                        
                        <button onclick="toggleDarkMode()" class="sidebar-item w-full flex items-center px-3 py-2 text-sm text-gray-700 dark:text-gray-200 group">
                            <i class="fas fa-moon mr-3 text-gray-400 group-hover:text-primary moon-icon"></i>
                            <i class="fas fa-sun mr-3 text-gray-400 group-hover:text-primary sun-icon hidden"></i>
                            <span class="moon-text">Dark Mode</span>
                            <span class="sun-text hidden">Light Mode</span>
                        </button>
                        
                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <button type="submit" class="sidebar-item w-full flex items-center px-3 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900 dark:hover:bg-opacity-20 group">
                                <i class="fas fa-sign-out-alt mr-3 text-red-500 group-hover:text-red-600"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 ml-72">
            <!-- Top Header -->
            <header class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700 sticky top-0 z-20">
                <div class="px-8 py-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Student Dashboard</h1>
                            <p class="text-gray-600 dark:text-gray-400 mt-1">Welcome back, {{ $user->name }}! Here's your academic overview.</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="flex items-center space-x-2 bg-blue-50 dark:bg-blue-900 dark:bg-opacity-30 px-4 py-2 rounded-lg">
                                <i class="fas fa-calendar-alt text-primary"></i>
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-200">{{ date('F j, Y') }}</span>
                            </div>
                            <button class="relative p-2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                                <i class="fas fa-bell text-xl"></i>
                                <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="px-8 py-6 space-y-6">
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white dark:bg-gray-800 card-shadow rounded-xl p-6 card-hover transition-all">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Reviews Submitted</p>
                                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $stats['reviews_submitted'] }}</p>
                                <p class="text-sm text-green-600 dark:text-green-400 mt-1">
                                    <i class="fas fa-arrow-up mr-1"></i>+2 this month
                                </p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                                <i class="fas fa-star text-white text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 card-shadow rounded-xl p-6 card-hover transition-all">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Resources Uploaded</p>
                                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $stats['resources_uploaded'] }}</p>
                                <p class="text-sm text-blue-600 dark:text-blue-400 mt-1">
                                    <i class="fas fa-arrow-up mr-1"></i>+5 this week
                                </p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-r from-green-500 to-green-600 rounded-xl flex items-center justify-center">
                                <i class="fas fa-cloud-upload-alt text-white text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 card-shadow rounded-xl p-6 card-hover transition-all">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Courses Tracked</p>
                                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $stats['courses_tracked'] }}</p>
                                <p class="text-sm text-purple-600 dark:text-purple-400 mt-1">
                                    <i class="fas fa-arrow-up mr-1"></i>Current semester
                                </p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl flex items-center justify-center">
                                <i class="fas fa-book text-white text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 card-shadow rounded-xl p-6 card-hover transition-all">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Current CGPA</p>
                                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ number_format($stats['current_cgpa'], 2) }}</p>
                                <p class="text-sm text-indigo-600 dark:text-indigo-400 mt-1">
                                    <i class="fas fa-trophy mr-1"></i>Excellent
                                </p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center">
                                <i class="fas fa-chart-line text-white text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Feature Cards -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Faculty Reviews -->
                    <div class="bg-white dark:bg-gray-800 card-shadow rounded-xl p-6 card-hover transition-all">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Faculty Reviews</h3>
                            <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center">
                                <i class="fas fa-star text-blue-600 dark:text-blue-400"></i>
                            </div>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400 mb-4">Submit and manage your faculty reviews and ratings.</p>
                        <div class="space-y-3">
                            <button class="w-full bg-gradient-to-r from-blue-500 to-blue-600 text-white py-3 px-4 rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all font-medium">
                                <i class="fas fa-plus mr-2"></i>Submit New Review
                            </button>
                            <button class="w-full bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 py-3 px-4 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-all font-medium">
                                <i class="fas fa-history mr-2"></i>View My Reviews
                            </button>
                        </div>
                    </div>

                    <!-- Resource Hub -->
                    <div class="bg-white dark:bg-gray-800 card-shadow rounded-xl p-6 card-hover transition-all">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Resource Hub</h3>
                            <div class="w-10 h-10 bg-green-100 dark:bg-green-900 rounded-lg flex items-center justify-center">
                                <i class="fas fa-cloud text-green-600 dark:text-green-400"></i>
                            </div>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400 mb-4">Access study materials and share resources with peers.</p>
                        <div class="space-y-3">
                            <button class="w-full bg-gradient-to-r from-green-500 to-green-600 text-white py-3 px-4 rounded-lg hover:from-green-600 hover:to-green-700 transition-all font-medium">
                                <i class="fas fa-upload mr-2"></i>Upload Resource
                            </button>
                            <button class="w-full bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 py-3 px-4 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-all font-medium">
                                <i class="fas fa-search mr-2"></i>Browse Resources
                            </button>
                        </div>
                    </div>

                    <!-- CGPA Tracker -->
                    <div class="bg-white dark:bg-gray-800 card-shadow rounded-xl p-6 card-hover transition-all">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">CGPA Tracker</h3>
                            <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900 rounded-lg flex items-center justify-center">
                                <i class="fas fa-chart-line text-purple-600 dark:text-purple-400"></i>
                            </div>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400 mb-4">Track your academic progress and calculate CGPA.</p>
                        <div class="space-y-3">
                            <button class="w-full bg-gradient-to-r from-purple-500 to-purple-600 text-white py-3 px-4 rounded-lg hover:from-purple-600 hover:to-purple-700 transition-all font-medium">
                                <i class="fas fa-plus mr-2"></i>Add Grades
                            </button>
                            <button class="w-full bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 py-3 px-4 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-all font-medium">
                                <i class="fas fa-chart-bar mr-2"></i>View Progress
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity & Quick Actions -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Recent Activity -->
                    <div class="bg-white dark:bg-gray-800 card-shadow rounded-xl p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Activity</h3>
                            <button class="text-primary hover:text-secondary text-sm font-medium">View All</button>
                        </div>
                        <div class="space-y-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-star text-blue-600 dark:text-blue-400 text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">New review submitted</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">2 hours ago</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-green-100 dark:bg-green-900 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-upload text-green-600 dark:text-green-400 text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">Resource uploaded</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">1 day ago</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-purple-100 dark:bg-purple-900 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-chart-line text-purple-600 dark:text-purple-400 text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">CGPA updated</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">3 days ago</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="bg-white dark:bg-gray-800 card-shadow rounded-xl p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Quick Actions</h3>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <button class="bg-blue-50 dark:bg-blue-900 dark:bg-opacity-30 text-blue-700 dark:text-blue-400 py-3 px-4 rounded-lg hover:bg-blue-100 dark:hover:bg-blue-900 dark:hover:bg-opacity-50 transition-all text-sm font-medium">
                                <i class="fas fa-code mr-2"></i>CSE Resources
                            </button>
                            <button class="bg-green-50 dark:bg-green-900 dark:bg-opacity-30 text-green-700 dark:text-green-400 py-3 px-4 rounded-lg hover:bg-green-100 dark:hover:bg-green-900 dark:hover:bg-opacity-50 transition-all text-sm font-medium">
                                <i class="fas fa-calculator mr-2"></i>Calculate GPA
                            </button>
                            <button class="bg-purple-50 dark:bg-purple-900 dark:bg-opacity-30 text-purple-700 dark:text-purple-400 py-3 px-4 rounded-lg hover:bg-purple-100 dark:hover:bg-purple-900 dark:hover:bg-opacity-50 transition-all text-sm font-medium">
                                <i class="fas fa-calendar mr-2"></i>View Schedule
                            </button>
                            <button class="bg-indigo-50 dark:bg-indigo-900 dark:bg-opacity-30 text-indigo-700 dark:text-indigo-400 py-3 px-4 rounded-lg hover:bg-indigo-100 dark:hover:bg-indigo-900 dark:hover:bg-opacity-50 transition-all text-sm font-medium">
                                <i class="fas fa-users mr-2"></i>Study Groups
                            </button>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
