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
                        primary: '#1e40af',
                        secondary: '#3b82f6',
                        accent: '#60a5fa',
                        success: '#10b981',
                        warning: '#f59e0b',
                        error: '#ef4444',
                        dark: '#111827',
                        light: '#f8fafc',
                    },
                    fontFamily: {
                        'sans': ['Inter', 'ui-sans-serif', 'system-ui'],
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-up': 'slideUp 0.3s ease-out',
                        'bounce-in': 'bounceIn 0.6s ease-out',
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        @keyframes bounceIn {
            0% { transform: scale(0.3); opacity: 0; }
            50% { transform: scale(1.05); }
            70% { transform: scale(0.9); }
            100% { transform: scale(1); opacity: 1; }
        }
        .glass-morphism {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .sidebar-gradient {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        }
        .card-shadow {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .nav-item {
            position: relative;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .nav-item:hover {
            background: rgba(59, 130, 246, 0.1);
            border-radius: 12px;
            transform: translateX(4px);
        }
        .nav-item.active {
            background: rgba(59, 130, 246, 0.15);
            border-radius: 12px;
            border-left: 4px solid #3b82f6;
        }
        .nav-item.active::before {
            content: '';
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 20px;
            background: #3b82f6;
            border-radius: 2px;
        }
        .stat-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }
        .floating-action {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 50;
        }
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.05); opacity: 0.8; }
        }
    </style>
    <script>
        // Enhanced dark mode toggle with animation
        function toggleDarkMode() {
            const html = document.documentElement;
            const isDark = html.classList.contains('dark');
            
            // Add transition class
            html.classList.add('transition-colors', 'duration-300');
            
            // Toggle dark mode
            html.classList.toggle('dark');
            
            // Update localStorage
            localStorage.setItem('darkMode', !isDark);
            
            // Update UI elements
            updateDarkModeUI(!isDark);
            
            // Remove transition class after animation
            setTimeout(() => {
                html.classList.remove('transition-colors', 'duration-300');
            }, 300);
        }

        function updateDarkModeUI(isDark) {
            const moonIcon = document.querySelector('.moon-icon');
            const sunIcon = document.querySelector('.sun-icon');
            const modeText = document.querySelector('.mode-text');
            
            if (moonIcon && sunIcon && modeText) {
                if (isDark) {
                    moonIcon.style.display = 'none';
                    sunIcon.style.display = 'block';
                    modeText.textContent = 'Light Mode';
                } else {
                    moonIcon.style.display = 'block';
                    sunIcon.style.display = 'none';
                    modeText.textContent = 'Dark Mode';
                }
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Load dark mode preference
            const darkMode = localStorage.getItem('darkMode') === 'true';
            if (darkMode) {
                document.documentElement.classList.add('dark');
            }
            updateDarkModeUI(darkMode);
            
            // Add entrance animations
            const elements = document.querySelectorAll('.animate-fade-in');
            elements.forEach((el, index) => {
                el.style.animationDelay = `${index * 0.1}s`;
            });
        });

        // Notification system
        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 z-50 px-6 py-4 rounded-lg text-white font-medium shadow-lg transform transition-all duration-300 ${
                type === 'success' ? 'bg-green-500' : 
                type === 'error' ? 'bg-red-500' : 
                'bg-blue-500'
            }`;
            notification.textContent = message;
            notification.style.transform = 'translateX(100%)';
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.transform = 'translateX(0)';
            }, 100);
            
            setTimeout(() => {
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }
    </script>
</head>
<body class="h-full bg-gradient-to-br from-slate-50 to-blue-50 dark:from-gray-900 dark:to-slate-900 font-sans">
    <div class="min-h-full flex">
        <!-- Enhanced Sidebar -->
        <div class="w-80 bg-white dark:bg-gray-800 shadow-2xl relative z-30">
            <div class="flex flex-col h-full">
                <!-- Logo Section with Gradient -->
                <div class="h-24 sidebar-gradient flex items-center justify-center relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-600/20 to-purple-600/20"></div>
                    <div class="relative flex items-center space-x-4">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                            <i class="fas fa-graduation-cap text-white text-2xl"></i>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-white">Academic Hub</h1>
                            <p class="text-blue-100 text-sm font-medium">Student Portal</p>
                        </div>
                    </div>
                </div>

                <!-- Navigation Menu -->
                <nav class="flex-1 px-6 py-8 space-y-2">
                    <div class="mb-8">
                        <h3 class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-4">Main Navigation</h3>
                        
                        <a href="#" class="nav-item active flex items-center px-4 py-4 text-gray-700 dark:text-gray-200 group">
                            <i class="fas fa-home mr-4 text-xl text-primary group-hover:text-secondary transition-colors"></i>
                            <span class="font-semibold">Dashboard</span>
                        </a>
                        
                        <a href="#" class="nav-item flex items-center px-4 py-4 text-gray-700 dark:text-gray-200 group">
                            <i class="fas fa-star mr-4 text-xl text-gray-400 group-hover:text-primary transition-colors"></i>
                            <span class="font-medium">Faculty Reviews</span>
                        </a>
                        
                        <a href="#" class="nav-item flex items-center px-4 py-4 text-gray-700 dark:text-gray-200 group">
                            <i class="fas fa-cloud mr-4 text-xl text-gray-400 group-hover:text-primary transition-colors"></i>
                            <span class="font-medium">Resource Hub</span>
                        </a>
                        
                        <a href="#" class="nav-item flex items-center px-4 py-4 text-gray-700 dark:text-gray-200 group">
                            <i class="fas fa-chart-line mr-4 text-xl text-gray-400 group-hover:text-primary transition-colors"></i>
                            <span class="font-medium">CGPA Tracker</span>
                        </a>
                        
                        <a href="#" class="nav-item flex items-center px-4 py-4 text-gray-700 dark:text-gray-200 group">
                            <i class="fas fa-calendar-alt mr-4 text-xl text-gray-400 group-hover:text-primary transition-colors"></i>
                            <span class="font-medium">Schedule</span>
                        </a>
                    </div>
                    
                    <div class="mb-8">
                        <h3 class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-4">Academic Tools</h3>
                        
                        <a href="#" class="nav-item flex items-center px-4 py-4 text-gray-700 dark:text-gray-200 group">
                            <i class="fas fa-book mr-4 text-xl text-gray-400 group-hover:text-primary transition-colors"></i>
                            <span class="font-medium">Study Materials</span>
                        </a>
                        
                        <a href="#" class="nav-item flex items-center px-4 py-4 text-gray-700 dark:text-gray-200 group">
                            <i class="fas fa-calculator mr-4 text-xl text-gray-400 group-hover:text-primary transition-colors"></i>
                            <span class="font-medium">Grade Calculator</span>
                        </a>
                        
                        <a href="#" class="nav-item flex items-center px-4 py-4 text-gray-700 dark:text-gray-200 group">
                            <i class="fas fa-users mr-4 text-xl text-gray-400 group-hover:text-primary transition-colors"></i>
                            <span class="font-medium">Study Groups</span>
                        </a>
                    </div>
                </nav>

                <!-- Enhanced User Profile Section -->
                <div class="border-t border-gray-200 dark:border-gray-700 p-6">
                    <div class="flex items-center space-x-4 mb-6">
                        <div class="w-14 h-14 bg-gradient-to-br from-primary to-secondary rounded-2xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-user-graduate text-white text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-bold text-gray-800 dark:text-gray-100">{{ $user->name }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 dark:bg-blue-900/50 text-blue-800 dark:text-blue-200 mt-2">
                                <i class="fas fa-circle text-green-400 mr-1 text-xs"></i>
                                Student
                            </span>
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <button class="nav-item w-full flex items-center px-4 py-3 text-sm text-gray-700 dark:text-gray-200 group">
                            <i class="fas fa-user-cog mr-3 text-gray-400 group-hover:text-primary transition-colors"></i>
                            <span class="font-medium">Profile Settings</span>
                        </button>
                        
                        <button onclick="toggleDarkMode()" class="nav-item w-full flex items-center px-4 py-3 text-sm text-gray-700 dark:text-gray-200 group">
                            <i class="fas fa-moon mr-3 text-gray-400 group-hover:text-primary transition-colors moon-icon"></i>
                            <i class="fas fa-sun mr-3 text-gray-400 group-hover:text-primary transition-colors sun-icon hidden"></i>
                            <span class="font-medium mode-text">Dark Mode</span>
                        </button>
                        
                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <button type="submit" class="nav-item w-full flex items-center px-4 py-3 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 group">
                                <i class="fas fa-sign-out-alt mr-3 text-red-500 group-hover:text-red-600 transition-colors"></i>
                                <span class="font-medium">Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="flex-1 ml-80 min-h-screen">
            <!-- Enhanced Header -->
            <header class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md shadow-sm border-b border-gray-200/50 dark:border-gray-700/50 sticky top-0 z-20">
                <div class="px-8 py-6">
                    <div class="flex items-center justify-between">
                        <div class="animate-fade-in">
                            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Student Dashboard</h1>
                            <p class="text-gray-600 dark:text-gray-400 mt-1">Welcome back, {{ $user->name }}! Ready to achieve your academic goals?</p>
                        </div>
                        <div class="flex items-center space-x-6">
                            <div class="flex items-center space-x-3 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-900/30 dark:to-indigo-900/30 px-4 py-3 rounded-xl">
                                <i class="fas fa-calendar-alt text-primary text-lg"></i>
                                <div>
                                    <p class="text-sm font-semibold text-gray-700 dark:text-gray-200">{{ date('F j, Y') }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ date('l') }}</p>
                                </div>
                            </div>
                            <div class="relative">
                                <button class="relative p-3 text-gray-400 hover:text-primary dark:hover:text-blue-400 transition-colors bg-white dark:bg-gray-800 rounded-xl shadow-sm">
                                    <i class="fas fa-bell text-xl"></i>
                                    <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 rounded-full flex items-center justify-center">
                                        <span class="text-white text-xs font-bold">3</span>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content -->
            <main class="px-8 py-8 space-y-8">
                <!-- Enhanced Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-xl card-hover transition-all duration-300 animate-fade-in border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <div class="space-y-2">
                                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Reviews Submitted</p>
                                <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['reviews_submitted'] }}</p>
                                <div class="flex items-center text-sm text-emerald-600 dark:text-emerald-400">
                                    <i class="fas fa-arrow-up mr-1"></i>
                                    <span>+12% from last month</span>
                                </div>
                            </div>
                            <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-star text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-xl card-hover transition-all duration-300 animate-fade-in border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <div class="space-y-2">
                                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Resources Uploaded</p>
                                <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['resources_uploaded'] }}</p>
                                <div class="flex items-center text-sm text-emerald-600 dark:text-emerald-400">
                                    <i class="fas fa-arrow-up mr-1"></i>
                                    <span>+8% from last week</span>
                                </div>
                            </div>
                            <div class="w-16 h-16 bg-gradient-to-br from-emerald-500 to-green-600 rounded-2xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-cloud-upload-alt text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-xl card-hover transition-all duration-300 animate-fade-in border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <div class="space-y-2">
                                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Courses Tracked</p>
                                <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['courses_tracked'] }}</p>
                                <div class="flex items-center text-sm text-amber-600 dark:text-amber-400">
                                    <i class="fas fa-clock mr-1"></i>
                                    <span>Current semester</span>
                                </div>
                            </div>
                            <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-book text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-xl card-hover transition-all duration-300 animate-fade-in border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <div class="space-y-2">
                                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Current CGPA</p>
                                <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ number_format($stats['current_cgpa'], 2) }}</p>
                                <div class="flex items-center text-sm text-indigo-600 dark:text-indigo-400">
                                    <i class="fas fa-trophy mr-1"></i>
                                    <span>Excellent performance</span>
                                </div>
                            </div>
                            <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-chart-line text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Enhanced Feature Cards -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Faculty Reviews -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 shadow-xl card-hover transition-all duration-300 animate-fade-in border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Faculty Reviews</h3>
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-100 to-blue-200 dark:from-blue-900/50 dark:to-blue-800/50 rounded-xl flex items-center justify-center">
                                <i class="fas fa-star text-blue-600 dark:text-blue-400 text-xl"></i>
                            </div>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400 mb-6 leading-relaxed">Submit detailed reviews and ratings for your faculty members to help future students.</p>
                        <div class="space-y-4">
                            <button onclick="showNotification('Review submission coming soon!', 'info')" class="w-full bg-gradient-to-r from-blue-500 to-blue-600 text-white py-4 px-6 rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-300 font-semibold shadow-lg hover:shadow-xl">
                                <i class="fas fa-plus mr-2"></i>Submit New Review
                            </button>
                            <button class="w-full bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 py-4 px-6 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition-all duration-300 font-semibold">
                                <i class="fas fa-history mr-2"></i>View My Reviews
                            </button>
                        </div>
                    </div>

                    <!-- Resource Hub -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 shadow-xl card-hover transition-all duration-300 animate-fade-in border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Resource Hub</h3>
                            <div class="w-12 h-12 bg-gradient-to-br from-emerald-100 to-emerald-200 dark:from-emerald-900/50 dark:to-emerald-800/50 rounded-xl flex items-center justify-center">
                                <i class="fas fa-cloud text-emerald-600 dark:text-emerald-400 text-xl"></i>
                            </div>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400 mb-6 leading-relaxed">Access and share study materials, notes, and resources with your academic community.</p>
                        <div class="space-y-4">
                            <button onclick="showNotification('Resource upload coming soon!', 'info')" class="w-full bg-gradient-to-r from-emerald-500 to-emerald-600 text-white py-4 px-6 rounded-xl hover:from-emerald-600 hover:to-emerald-700 transition-all duration-300 font-semibold shadow-lg hover:shadow-xl">
                                <i class="fas fa-upload mr-2"></i>Upload Resource
                            </button>
                            <button class="w-full bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 py-4 px-6 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition-all duration-300 font-semibold">
                                <i class="fas fa-search mr-2"></i>Browse Resources
                            </button>
                        </div>
                    </div>

                    <!-- CGPA Tracker -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 shadow-xl card-hover transition-all duration-300 animate-fade-in border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">CGPA Tracker</h3>
                            <div class="w-12 h-12 bg-gradient-to-br from-purple-100 to-purple-200 dark:from-purple-900/50 dark:to-purple-800/50 rounded-xl flex items-center justify-center">
                                <i class="fas fa-chart-line text-purple-600 dark:text-purple-400 text-xl"></i>
                            </div>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400 mb-6 leading-relaxed">Track your academic progress with detailed semester-wise CGPA calculations.</p>
                        <div class="space-y-4">
                            <button onclick="showNotification('CGPA tracking coming soon!', 'info')" class="w-full bg-gradient-to-r from-purple-500 to-purple-600 text-white py-4 px-6 rounded-xl hover:from-purple-600 hover:to-purple-700 transition-all duration-300 font-semibold shadow-lg hover:shadow-xl">
                                <i class="fas fa-plus mr-2"></i>Add Grades
                            </button>
                            <button class="w-full bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 py-4 px-6 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition-all duration-300 font-semibold">
                                <i class="fas fa-chart-bar mr-2"></i>View Analytics
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Enhanced Activity & Quick Actions -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Recent Activity -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 shadow-xl animate-fade-in border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Recent Activity</h3>
                            <button class="text-primary hover:text-secondary text-sm font-semibold px-4 py-2 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-all">
                                View All
                            </button>
                        </div>
                        <div class="space-y-6">
                            <div class="flex items-center space-x-4 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 rounded-xl">
                                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-star text-white"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white">New faculty review submitted</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">2 hours ago</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-4 p-4 bg-gradient-to-r from-emerald-50 to-green-50 dark:from-emerald-900/20 dark:to-green-900/20 rounded-xl">
                                <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-green-600 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-upload text-white"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white">Study material uploaded</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">1 day ago</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-4 p-4 bg-gradient-to-r from-purple-50 to-violet-50 dark:from-purple-900/20 dark:to-violet-900/20 rounded-xl">
                                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-violet-600 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-chart-line text-white"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white">CGPA updated to 3.85</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">3 days ago</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 shadow-xl animate-fade-in border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Quick Actions</h3>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <button class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-900/30 dark:to-indigo-900/30 hover:from-blue-100 hover:to-indigo-100 dark:hover:from-blue-900/50 dark:hover:to-indigo-900/50 text-blue-700 dark:text-blue-400 py-4 px-4 rounded-xl transition-all duration-300 font-semibold border border-blue-200 dark:border-blue-800">
                                <i class="fas fa-code block text-2xl mb-2"></i>
                                <span class="text-sm">CSE Resources</span>
                            </button>
                            <button class="bg-gradient-to-r from-emerald-50 to-green-50 dark:from-emerald-900/30 dark:to-green-900/30 hover:from-emerald-100 hover:to-green-100 dark:hover:from-emerald-900/50 dark:hover:to-green-900/50 text-emerald-700 dark:text-emerald-400 py-4 px-4 rounded-xl transition-all duration-300 font-semibold border border-emerald-200 dark:border-emerald-800">
                                <i class="fas fa-calculator block text-2xl mb-2"></i>
                                <span class="text-sm">GPA Calculator</span>
                            </button>
                            <button class="bg-gradient-to-r from-purple-50 to-violet-50 dark:from-purple-900/30 dark:to-violet-900/30 hover:from-purple-100 hover:to-violet-100 dark:hover:from-purple-900/50 dark:hover:to-violet-900/50 text-purple-700 dark:text-purple-400 py-4 px-4 rounded-xl transition-all duration-300 font-semibold border border-purple-200 dark:border-purple-800">
                                <i class="fas fa-calendar block text-2xl mb-2"></i>
                                <span class="text-sm">Schedule</span>
                            </button>
                            <button class="bg-gradient-to-r from-amber-50 to-orange-50 dark:from-amber-900/30 dark:to-orange-900/30 hover:from-amber-100 hover:to-orange-100 dark:hover:from-amber-900/50 dark:hover:to-orange-900/50 text-amber-700 dark:text-amber-400 py-4 px-4 rounded-xl transition-all duration-300 font-semibold border border-amber-200 dark:border-amber-800">
                                <i class="fas fa-users block text-2xl mb-2"></i>
                                <span class="text-sm">Study Groups</span>
                            </button>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Floating Action Button -->
    <div class="floating-action">
        <button onclick="showNotification('Help system coming soon!', 'info')" class="w-16 h-16 bg-gradient-to-r from-primary to-secondary text-white rounded-full shadow-2xl hover:shadow-3xl transition-all duration-300 pulse-animation">
            <i class="fas fa-question text-xl"></i>
        </button>
    </div>
</body>
</html>
