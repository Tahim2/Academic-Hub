<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50">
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
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        },
                        accent: {
                            50: '#f0f9ff',
                            500: '#0ea5e9',
                            600: '#0284c7',
                        }
                    },
                    fontFamily: {
                        'inter': ['Inter', 'system-ui', 'sans-serif'],
                    },
                    spacing: {
                        '18': '4.5rem',
                        '88': '22rem',
                    },
                    boxShadow: {
                        'soft': '0 2px 15px -3px rgba(0, 0, 0, 0.07), 0 10px 20px -2px rgba(0, 0, 0, 0.04)',
                        'card': '0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06)',
                        'hover': '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)',
                        'xl': '0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04)',
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        .sidebar-transition {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .nav-item {
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .nav-item:hover {
            background-color: rgba(59, 130, 246, 0.1);
            transform: translateX(4px);
        }
        
        .nav-item.active {
            background-color: rgba(59, 130, 246, 0.15);
            border-right: 3px solid #3b82f6;
        }
        
        .stat-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .glass-effect {
            backdrop-filter: blur(16px) saturate(180%);
            background-color: rgba(255, 255, 255, 0.75);
            border: 1px solid rgba(209, 213, 219, 0.3);
        }
        
        .text-shadow {
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }
        
        .scrollbar-thin::-webkit-scrollbar {
            width: 6px;
        }
        
        .scrollbar-thin::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        .scrollbar-thin::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }
        
        .scrollbar-thin::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
        
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .feature-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }
        
        .feature-card:hover {
            background: linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%);
            border-color: rgba(59, 130, 246, 0.3);
        }
        
        .action-btn {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .action-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }
        
        .mobile-menu {
            transform: translateX(-100%);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .mobile-menu.open {
            transform: translateX(0);
        }
    </style>
</head>
<body class="h-full bg-gray-50 dark:bg-gray-900">
    <div class="flex h-screen overflow-hidden">
        <!-- Mobile menu overlay -->
        <div class="fixed inset-0 bg-gray-600 bg-opacity-75 z-20 md:hidden" id="mobile-menu-overlay" style="display: none;"></div>
        
        <!-- Sidebar -->
        <div class="hidden md:flex md:flex-shrink-0">
            <div class="flex flex-col w-64">
                <div class="flex flex-col flex-grow pt-5 pb-4 overflow-y-auto bg-white dark:bg-gray-800 shadow-xl">
                    <!-- Logo Section -->
                    <div class="flex items-center flex-shrink-0 px-6 mb-8">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-graduation-cap text-white text-xl"></i>
                            </div>
                            <div class="ml-3">
                                <h1 class="text-xl font-bold text-gray-900 dark:text-white text-shadow">Academic Hub</h1>
                                <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Student Portal</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Navigation -->
                    <nav class="mt-6 flex-1 px-3">
                        <div class="space-y-2">
                            <a href="#" class="nav-item active group flex items-center px-3 py-3 text-sm font-semibold rounded-xl text-primary-600 dark:text-primary-400 bg-primary-50 dark:bg-primary-900/20">
                                <i class="fas fa-home mr-3 text-lg"></i>
                                Dashboard
                            </a>
                            <a href="#" class="nav-item group flex items-center px-3 py-3 text-sm font-medium rounded-xl text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400">
                                <i class="fas fa-star mr-3 text-lg text-gray-400 group-hover:text-primary-500"></i>
                                Faculty Reviews
                            </a>
                            <a href="#" class="nav-item group flex items-center px-3 py-3 text-sm font-medium rounded-xl text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400">
                                <i class="fas fa-folder mr-3 text-lg text-gray-400 group-hover:text-primary-500"></i>
                                Resources
                            </a>
                            <a href="#" class="nav-item group flex items-center px-3 py-3 text-sm font-medium rounded-xl text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400">
                                <i class="fas fa-chart-line mr-3 text-lg text-gray-400 group-hover:text-primary-500"></i>
                                CGPA Tracker
                            </a>
                            <a href="#" class="nav-item group flex items-center px-3 py-3 text-sm font-medium rounded-xl text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400">
                                <i class="fas fa-calendar-alt mr-3 text-lg text-gray-400 group-hover:text-primary-500"></i>
                                Schedule
                            </a>
                            <a href="#" class="nav-item group flex items-center px-3 py-3 text-sm font-medium rounded-xl text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400">
                                <i class="fas fa-book mr-3 text-lg text-gray-400 group-hover:text-primary-500"></i>
                                Study Materials
                            </a>
                        </div>
                    </nav>
                    
                    <!-- User Profile -->
                    <div class="flex-shrink-0 flex border-t border-gray-200 dark:border-gray-700 p-4 mt-4">
                        <div class="flex items-center w-full">
                            <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-primary-600 rounded-full flex items-center justify-center shadow-md">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            <div class="ml-3 flex-1">
                                <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $user->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Student</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Bottom Actions -->
                    <div class="flex-shrink-0 px-3 pb-4 space-y-2">
                        <button class="nav-item group flex items-center px-3 py-2 text-sm font-medium rounded-xl text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 w-full">
                            <i class="fas fa-cog mr-3 text-lg text-gray-400 group-hover:text-primary-500"></i>
                            Settings
                        </button>
                        <button onclick="toggleDarkMode()" class="nav-item group flex items-center px-3 py-2 text-sm font-medium rounded-xl text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 w-full">
                            <i class="fas fa-moon mr-3 text-lg text-gray-400 group-hover:text-primary-500"></i>
                            Dark Mode
                        </button>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-item group flex items-center px-3 py-2 text-sm font-medium rounded-xl text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 w-full">
                                <i class="fas fa-sign-out-alt mr-3 text-lg text-red-500 group-hover:text-red-600"></i>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Mobile Sidebar -->
        <div class="mobile-menu fixed inset-y-0 left-0 z-30 w-64 bg-white dark:bg-gray-800 shadow-xl md:hidden" id="mobile-menu">
            <!-- Mobile sidebar content (same as desktop) -->
        </div>
        
        <!-- Main Content -->
        <div class="flex flex-col flex-1 overflow-hidden">
            <!-- Header -->
            <header class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700">
                <div class="px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between items-center h-16">
                        <div class="flex items-center">
                            <button class="md:hidden -ml-2 mr-2 h-10 w-10 inline-flex items-center justify-center rounded-md text-gray-500 hover:text-gray-900 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary-500">
                                <i class="fas fa-bars"></i>
                            </button>
                            <div>
                                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Student Dashboard</h1>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Welcome back, {{ $user->name }}</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="hidden sm:flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
                                <i class="fas fa-calendar-alt"></i>
                                <span class="font-medium">{{ date('F j, Y') }}</span>
                            </div>
                            <button class="p-2 text-gray-400 hover:text-gray-500 dark:hover:text-gray-300 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                <i class="fas fa-bell"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Main Content Area -->
            <main class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900 scrollbar-thin">
                <div class="py-8 pb-8">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <!-- Welcome Banner -->
                        <div class="relative bg-gradient-to-r from-primary-600 to-primary-700 rounded-2xl p-8 mb-8 overflow-hidden">
                            <div class="absolute inset-0 bg-black opacity-10"></div>
                            <div class="relative z-10 flex items-center justify-between">
                                <div>
                                    <h2 class="text-3xl font-bold text-white mb-2">Welcome back, {{ $user->name }}!</h2>
                                    <p class="text-primary-100 text-lg">Here's your academic progress overview</p>
                                </div>
                                <div class="hidden sm:block animate-float">
                                    <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center">
                                        <i class="fas fa-graduation-cap text-white text-3xl"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white/10 rounded-full"></div>
                            <div class="absolute bottom-0 left-0 -mb-8 -ml-8 w-32 h-32 bg-white/5 rounded-full"></div>
                        </div>
                        
                        <!-- Stats Cards -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-soft card-hover">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                                            <i class="fas fa-star text-white text-xl"></i>
                                        </div>
                                        <div class="ml-4">
                                            <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Reviews</p>
                                            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['reviews_submitted'] }}</p>
                                        </div>
                                    </div>
                                    <div class="text-blue-500 text-sm font-medium">
                                        <i class="fas fa-arrow-up mr-1"></i>12%
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-soft card-hover">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg">
                                            <i class="fas fa-upload text-white text-xl"></i>
                                        </div>
                                        <div class="ml-4">
                                            <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Resources</p>
                                            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['resources_uploaded'] }}</p>
                                        </div>
                                    </div>
                                    <div class="text-green-500 text-sm font-medium">
                                        <i class="fas fa-arrow-up mr-1"></i>8%
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-soft card-hover">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                                            <i class="fas fa-book text-white text-xl"></i>
                                        </div>
                                        <div class="ml-4">
                                            <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Courses</p>
                                            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['courses_tracked'] }}</p>
                                        </div>
                                    </div>
                                    <div class="text-purple-500 text-sm font-medium">
                                        <i class="fas fa-minus mr-1"></i>0%
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-soft card-hover">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg">
                                            <i class="fas fa-chart-line text-white text-xl"></i>
                                        </div>
                                        <div class="ml-4">
                                            <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">CGPA</p>
                                            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($stats['current_cgpa'], 2) }}</p>
                                        </div>
                                    </div>
                                    <div class="text-orange-500 text-sm font-medium">
                                        <i class="fas fa-arrow-up mr-1"></i>5%
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Feature Cards -->
                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
                            <!-- Faculty Reviews -->
                            <div class="feature-card rounded-2xl p-8 shadow-soft card-hover">
                                <div class="flex items-center justify-between mb-6">
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Faculty Reviews</h3>
                                    <div class="w-12 h-12 bg-gradient-to-br from-yellow-400 to-yellow-500 rounded-xl flex items-center justify-center shadow-lg">
                                        <i class="fas fa-star text-white text-xl"></i>
                                    </div>
                                </div>
                                <p class="text-gray-600 dark:text-gray-400 mb-6 leading-relaxed">Submit comprehensive reviews and ratings for faculty members to help fellow students</p>
                                <div class="space-y-3">
                                    <button class="action-btn w-full bg-gradient-to-r from-primary-500 to-primary-600 text-white py-3 px-4 rounded-xl font-semibold shadow-lg hover:shadow-xl">
                                        <i class="fas fa-plus mr-2"></i>Submit Review
                                    </button>
                                    <button class="w-full bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-3 px-4 rounded-xl font-semibold hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                                        <i class="fas fa-eye mr-2"></i>View All Reviews
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Resource Hub -->
                            <div class="feature-card rounded-2xl p-8 shadow-soft card-hover">
                                <div class="flex items-center justify-between mb-6">
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Resource Hub</h3>
                                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                                        <i class="fas fa-cloud text-white text-xl"></i>
                                    </div>
                                </div>
                                <p class="text-gray-600 dark:text-gray-400 mb-6 leading-relaxed">Access and share study materials, notes, and academic resources with your peers</p>
                                <div class="space-y-3">
                                    <button class="action-btn w-full bg-gradient-to-r from-blue-500 to-blue-600 text-white py-3 px-4 rounded-xl font-semibold shadow-lg hover:shadow-xl">
                                        <i class="fas fa-upload mr-2"></i>Upload Resource
                                    </button>
                                    <button class="w-full bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-3 px-4 rounded-xl font-semibold hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                                        <i class="fas fa-search mr-2"></i>Browse Resources
                                    </button>
                                </div>
                            </div>
                            
                            <!-- CGPA Tracker -->
                            <div class="feature-card rounded-2xl p-8 shadow-soft card-hover">
                                <div class="flex items-center justify-between mb-6">
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">CGPA Tracker</h3>
                                    <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg">
                                        <i class="fas fa-chart-line text-white text-xl"></i>
                                    </div>
                                </div>
                                <p class="text-gray-600 dark:text-gray-400 mb-6 leading-relaxed">Track your academic progress and calculate your CGPA with detailed analytics</p>
                                <div class="space-y-3">
                                    <button class="action-btn w-full bg-gradient-to-r from-green-500 to-green-600 text-white py-3 px-4 rounded-xl font-semibold shadow-lg hover:shadow-xl">
                                        <i class="fas fa-plus mr-2"></i>Add Grades
                                    </button>
                                    <button class="w-full bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-3 px-4 rounded-xl font-semibold hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                                        <i class="fas fa-chart-bar mr-2"></i>View Progress
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Bottom Section -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                            <!-- Recent Activity -->
                            <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 shadow-soft">
                                <div class="flex items-center justify-between mb-6">
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Recent Activity</h3>
                                    <button class="text-primary-500 hover:text-primary-600 text-sm font-semibold px-3 py-1 rounded-lg hover:bg-primary-50 dark:hover:bg-primary-900/20 transition-colors">
                                        View All
                                    </button>
                                </div>
                                <div class="space-y-4">
                                    <div class="flex items-center space-x-4 p-3 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-md">
                                            <i class="fas fa-star text-white text-sm"></i>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-sm font-semibold text-gray-900 dark:text-white">Review submitted for Dr. Smith</p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">2 hours ago</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-4 p-3 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                        <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-md">
                                            <i class="fas fa-upload text-white text-sm"></i>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-sm font-semibold text-gray-900 dark:text-white">Algorithm notes uploaded</p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">1 day ago</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-4 p-3 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                        <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-md">
                                            <i class="fas fa-chart-line text-white text-sm"></i>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-sm font-semibold text-gray-900 dark:text-white">CGPA updated to 3.85</p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">3 days ago</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Quick Actions -->
                            <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 shadow-soft">
                                <div class="flex items-center justify-between mb-6">
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Quick Actions</h3>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <button class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 text-blue-700 dark:text-blue-300 p-4 rounded-xl hover:from-blue-100 hover:to-blue-200 dark:hover:from-blue-900/30 dark:hover:to-blue-800/30 transition-all duration-200 text-sm font-semibold group">
                                        <i class="fas fa-code block text-2xl mb-2 group-hover:scale-110 transition-transform"></i>
                                        CSE Resources
                                    </button>
                                    <button class="bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-800/20 text-green-700 dark:text-green-300 p-4 rounded-xl hover:from-green-100 hover:to-green-200 dark:hover:from-green-900/30 dark:hover:to-green-800/30 transition-all duration-200 text-sm font-semibold group">
                                        <i class="fas fa-calculator block text-2xl mb-2 group-hover:scale-110 transition-transform"></i>
                                        Calculate GPA
                                    </button>
                                    <button class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-800/20 text-purple-700 dark:text-purple-300 p-4 rounded-xl hover:from-purple-100 hover:to-purple-200 dark:hover:from-purple-900/30 dark:hover:to-purple-800/30 transition-all duration-200 text-sm font-semibold group">
                                        <i class="fas fa-calendar block text-2xl mb-2 group-hover:scale-110 transition-transform"></i>
                                        View Schedule
                                    </button>
                                    <button class="bg-gradient-to-br from-orange-50 to-orange-100 dark:from-orange-900/20 dark:to-orange-800/20 text-orange-700 dark:text-orange-300 p-4 rounded-xl hover:from-orange-100 hover:to-orange-200 dark:hover:from-orange-900/30 dark:hover:to-orange-800/30 transition-all duration-200 text-sm font-semibold group">
                                        <i class="fas fa-users block text-2xl mb-2 group-hover:scale-110 transition-transform"></i>
                                        Study Groups
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Footer -->
                <footer class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="py-8">
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                                <!-- About Section -->
                                <div class="col-span-1 md:col-span-2">
                                    <div class="flex items-center mb-4">
                                        <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-primary-600 rounded-lg flex items-center justify-center shadow-md">
                                            <i class="fas fa-graduation-cap text-white text-lg"></i>
                                        </div>
                                        <div class="ml-3">
                                            <h3 class="text-lg font-bold text-gray-900 dark:text-white">Academic Hub</h3>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">Student Portal</p>
                                        </div>
                                    </div>
                                    <p class="text-gray-600 dark:text-gray-400 mb-4 leading-relaxed">
                                        Your comprehensive academic companion for managing course resources, tracking academic progress, and connecting with faculty reviews. Built by students, for students.
                                    </p>
                                    <div class="flex space-x-4">
                                        <a href="#" class="text-gray-400 hover:text-primary-500 dark:hover:text-primary-400 transition-colors">
                                            <i class="fab fa-facebook text-xl"></i>
                                        </a>
                                        <a href="#" class="text-gray-400 hover:text-primary-500 dark:hover:text-primary-400 transition-colors">
                                            <i class="fab fa-twitter text-xl"></i>
                                        </a>
                                        <a href="#" class="text-gray-400 hover:text-primary-500 dark:hover:text-primary-400 transition-colors">
                                            <i class="fab fa-instagram text-xl"></i>
                                        </a>
                                        <a href="#" class="text-gray-400 hover:text-primary-500 dark:hover:text-primary-400 transition-colors">
                                            <i class="fab fa-github text-xl"></i>
                                        </a>
                                    </div>
                                </div>
                                
                                <!-- Quick Links -->
                                <div>
                                    <h4 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-4">Quick Links</h4>
                                    <ul class="space-y-2">
                                        <li><a href="#" class="text-gray-600 dark:text-gray-400 hover:text-primary-500 dark:hover:text-primary-400 transition-colors">Faculty Reviews</a></li>
                                        <li><a href="#" class="text-gray-600 dark:text-gray-400 hover:text-primary-500 dark:hover:text-primary-400 transition-colors">Resource Hub</a></li>
                                        <li><a href="#" class="text-gray-600 dark:text-gray-400 hover:text-primary-500 dark:hover:text-primary-400 transition-colors">CGPA Tracker</a></li>
                                        <li><a href="#" class="text-gray-600 dark:text-gray-400 hover:text-primary-500 dark:hover:text-primary-400 transition-colors">Study Schedule</a></li>
                                        <li><a href="#" class="text-gray-600 dark:text-gray-400 hover:text-primary-500 dark:hover:text-primary-400 transition-colors">Study Groups</a></li>
                                    </ul>
                                </div>
                                
                                <!-- Support -->
                                <div>
                                    <h4 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-4">Support</h4>
                                    <ul class="space-y-2">
                                        <li><a href="#" class="text-gray-600 dark:text-gray-400 hover:text-primary-500 dark:hover:text-primary-400 transition-colors">Help Center</a></li>
                                        <li><a href="#" class="text-gray-600 dark:text-gray-400 hover:text-primary-500 dark:hover:text-primary-400 transition-colors">Contact Us</a></li>
                                        <li><a href="#" class="text-gray-600 dark:text-gray-400 hover:text-primary-500 dark:hover:text-primary-400 transition-colors">Privacy Policy</a></li>
                                        <li><a href="#" class="text-gray-600 dark:text-gray-400 hover:text-primary-500 dark:hover:text-primary-400 transition-colors">Terms of Service</a></li>
                                        <li><a href="#" class="text-gray-600 dark:text-gray-400 hover:text-primary-500 dark:hover:text-primary-400 transition-colors">Bug Reports</a></li>
                                    </ul>
                                </div>
                            </div>
                            
                            <!-- Bottom Footer -->
                            <div class="mt-8 pt-8 border-t border-gray-200 dark:border-gray-700">
                                <div class="flex flex-col md:flex-row justify-between items-center">
                                    <div class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
                                        <span>&copy; {{ date('Y') }} Academic Hub. All rights reserved.</span>
                                    </div>
                                    <div class="flex items-center space-x-4 mt-4 md:mt-0">
                                        <span class="text-sm text-gray-500 dark:text-gray-400">Made with</span>
                                        <i class="fas fa-heart text-red-500"></i>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">by Students</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </footer>
            </main>
        </div>
    </div>
    
    <!-- Scripts -->
    <script>
        // Dark mode toggle
        function toggleDarkMode() {
            document.documentElement.classList.toggle('dark');
            localStorage.setItem('darkMode', document.documentElement.classList.contains('dark'));
        }
        
        // Mobile menu toggle
        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobile-menu');
            const overlay = document.getElementById('mobile-menu-overlay');
            
            mobileMenu.classList.toggle('open');
            overlay.style.display = mobileMenu.classList.contains('open') ? 'block' : 'none';
        }
        
        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Check for saved dark mode preference
            if (localStorage.getItem('darkMode') === 'true') {
                document.documentElement.classList.add('dark');
            }
            
            // Mobile menu button
            const mobileMenuButton = document.querySelector('.md\\:hidden button');
            if (mobileMenuButton) {
                mobileMenuButton.addEventListener('click', toggleMobileMenu);
            }
            
            // Close mobile menu when clicking overlay
            const overlay = document.getElementById('mobile-menu-overlay');
            if (overlay) {
                overlay.addEventListener('click', toggleMobileMenu);
            }
        });
    </script>
</body>
</html>



