<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses - Faculty Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- ALLOW DARK MODE FUNCTIONALITY -->
    <script>
        // Initialize from localStorage - allow both light and dark modes
        if (typeof localStorage !== 'undefined') {
            const nightMode = localStorage.getItem('nightMode');
            if (nightMode === 'true') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        }
    </script>
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
        }
        .sidebar-bg {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        }
        .sidebar {
            position: fixed;
            top: 80px;
            left: 0;
            height: calc(100vh - 80px);
            width: 280px;
            transform: translateX(-100%);
            transition: transform 0.3s ease;
            z-index: 30;
            overflow-y: auto;
        }
        .sidebar.active {
            transform: translateX(0);
        }
        .sidebar.minimized {
            width: 70px;
        }
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 25;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        .sidebar-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        .main-content {
            margin-left: 0;
            padding-top: 80px;
            transition: margin-left 0.3s ease;
        }
        .sidebar-item {
            transition: all 0.3s ease;
            border-radius: 8px;
            margin-bottom: 4px;
        }
        .sidebar-item:hover {
            background: rgba(14, 165, 233, 0.1);
            transform: translateX(4px);
        }
        .sidebar-item.active {
            background: rgba(14, 165, 233, 0.15);
            color: #0ea5e9;
            font-weight: 600;
        }
        .stats-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            transition: all 0.3s ease;
        }
        .stats-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        @media (min-width: 1024px) {
            .sidebar {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 280px;
            }
            .main-content.sidebar-minimized {
                margin-left: 70px;
            }
        }
        .course-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 16px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: all 0.2s ease;
        }
        .course-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px -8px rgba(0, 0, 0, 0.15);
        }

        /* Force light mode by default - override any conflicting styles */
        html:not(.dark) {
            background-color: #f9fafb !important;
        }
        
        html:not(.dark) body {
            background-color: #f9fafb !important;
            color: #111827 !important;
        }

        /* Only force sidebar and navigation elements to light mode */
        html:not(.dark) .sidebar .bg-gray-900 {
            background-color: #f9fafb !important;
        }

        html:not(.dark) .sidebar .text-white {
            color: #111827 !important;
        }

        html:not(.dark) .sidebar .bg-gray-800 {
            background-color: #ffffff !important;
        }

        /* Enhanced sidebar text visibility */
        html:not(.dark) .sidebar .text-gray-800 {
            color: #111827 !important;
            font-weight: 600 !important;
        }

        html:not(.dark) .sidebar .text-gray-600 {
            color: #374151 !important;
            font-weight: 500 !important;
        }

        html:not(.dark) .sidebar .text-gray-400 {
            color: #6b7280 !important;
        }

        /* Ensure sidebar header user info is clearly visible */
        html:not(.dark) .sidebar-header .text-gray-800 {
            color: #111827 !important;
            font-weight: 600 !important;
        }

        html:not(.dark) .sidebar-header .text-gray-600 {
            color: #374151 !important;
            font-weight: 500 !important;
        }

        /* Fix toggle button animation */
        .dark-mode-toggle-inner {
            transform: translateX(0.125rem);
            transition: transform 0.3s ease-in-out;
        }

        html.dark .dark-mode-toggle-inner {
            transform: translateX(1.25rem);
        }

        /* Ensure text visibility in both modes */
        html:not(.dark) .text-gray-300,
        html:not(.dark) .text-gray-400 {
            color: #374151 !important;
        }

        html.dark .text-gray-600,
        html.dark .text-gray-700 {
            color: #d1d5db !important;
        }

        /* Ensure cards display properly in light mode */
        html:not(.dark) .bg-white {
            background-color: #ffffff !important;
            color: #111827 !important;
        }

        html:not(.dark) .bg-white .text-gray-600 {
            color: #374151 !important;
        }

        html:not(.dark) .bg-white .text-gray-500 {
            color: #6b7280 !important;
        }

        html:not(.dark) .bg-white .text-gray-800 {
            color: #1f2937 !important;
        }

        html:not(.dark) .bg-white .text-gray-400 {
            color: #6b7280 !important;
        }

        /* Enhanced heading visibility */
        html:not(.dark) .text-gray-900 {
            color: #111827 !important;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        html:not(.dark) .text-gray-700 {
            color: #374151 !important;
        }

        /* Main content padding to avoid navbar overlap */
        .main-content {
            padding-top: 6rem !important;
        }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900 font-sans">
    <!-- Navigation Header -->
    <nav class="gradient-bg text-white fixed w-full top-0 z-50 h-20">
        <div class="flex items-center justify-between h-full px-6">
            <div class="flex items-center space-x-4">
                <button onclick="toggleSidebar()" class="lg:hidden text-white hover:bg-white/10 p-2 rounded-lg transition-colors">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="flex items-center space-x-3">
                    <a href="<?php echo e(route('faculty.dashboard')); ?>" class="flex items-center space-x-3 hover:opacity-80 transition-opacity">
                        <div>
                            <h1 class="text-xl font-bold">Academic Hub</h1>
                            <p class="text-xs text-blue-100">Faculty Portal</p>
                        </div>
                    </a>
                </div>
            </div>
            
            <div class="flex items-center space-x-4">
                <!-- Desktop sidebar toggle -->
                <button onclick="toggleSidebarSize()" class="hidden lg:flex items-center justify-center w-8 h-8 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors">
                    <i class="fas fa-bars text-sm"></i>
                </button>
                
                <!-- Mobile menu toggle -->
                <button onclick="toggleMobileMenu()" class="lg:hidden text-white hover:bg-white/10 p-2 rounded-lg transition-colors">
                    <i class="fas fa-bars"></i>
                </button>
                
                <div class="flex items-center space-x-3">
                    <a href="<?php echo e(route('profile')); ?>" class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30 transition-colors">
                        <?php if(isset($user->profile_picture) && $user->profile_picture): ?>
                            <img src="<?php echo e($user->profile_picture); ?>" alt="Profile" class="w-8 h-8 rounded-full object-cover">
                        <?php else: ?>
                            <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-sm"></i>
                            </div>
                        <?php endif; ?>
                    </a>
                </div>
            </div>
            
            <!-- Mobile Menu Dropdown - ONLY shows on small screens -->
            <div id="mobile-menu" class="lg:hidden hidden absolute top-full right-0 mt-2 w-72 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-xl z-50 max-h-96 overflow-y-auto">
                <div class="py-2">
                    <a href="<?php echo e(route('faculty.dashboard')); ?>" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors">
                        <i class="fas fa-home w-5 text-center mr-3 text-blue-600 dark:text-blue-400"></i>
                        <span>Dashboard</span>
                    </a>
                    
                    <a href="<?php echo e(route('faculty.courses')); ?>" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors bg-blue-50 dark:bg-gray-700">
                        <i class="fas fa-chalkboard-teacher w-5 text-center mr-3 text-blue-600 dark:text-blue-400"></i>
                        <span>My Classes</span>
                    </a>
                    <a href="<?php echo e(route('faculty.reviews')); ?>" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors">
                        <i class="fas fa-comments w-5 text-center mr-3 text-orange-600 dark:text-orange-400"></i>
                        <span>Reviews</span>
                    </a>
                    <a href="<?php echo e(route('resources.index')); ?>" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors">
                        <i class="fas fa-upload w-5 text-center mr-3 text-purple-600 dark:text-purple-400"></i>
                        <span>Upload Materials</span>
                    </a>
                    <a href="<?php echo e(route('faculty.profile')); ?>" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors">
                        <i class="fas fa-user w-5 text-center mr-3 text-indigo-600 dark:text-indigo-400"></i>
                        <span>Profile</span>
                    </a>
                    <a href="<?php echo e(route('faculty.settings')); ?>" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors">
                        <i class="fas fa-cog w-5 text-center mr-3 text-gray-600"></i>
                        <span>Settings</span>
                    </a>
                    
                    <div class="border-t border-gray-200 mt-2 pt-2">
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="flex items-center w-full px-4 py-2 text-gray-700 hover:bg-red-50 transition-colors">
                                <i class="fas fa-sign-out-alt w-5 text-center mr-3 text-red-600"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar Overlay for Mobile -->
    <div id="sidebar-overlay" class="sidebar-overlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <div class="sidebar sidebar-bg" id="sidebar">
        <div class="sidebar-header">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="bg-blue-100 dark:bg-blue-900 p-2 rounded-lg">
                        <i class="fas fa-chalkboard-teacher text-blue-600 dark:text-blue-300 text-lg"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900 dark:text-gray-200"><?php echo e(Auth::user()->name ?? 'Faculty User'); ?></p>
                        <p class="text-xs font-medium text-gray-700 dark:text-gray-400"><?php echo e(ucfirst(Auth::user()->role ?? 'faculty')); ?></p>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <button onclick="toggleSidebarSize()" class="hidden lg:flex items-center justify-center w-8 h-8 text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors border border-gray-300 dark:border-gray-600">
                        <i class="fas fa-chevron-left text-sm" id="toggleIcon"></i>
                    </button>
                    <button onclick="toggleSidebar()" class="lg:hidden text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200 p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <div class="space-y-2">
                <a href="<?php echo e(route('faculty.dashboard')); ?>" class="sidebar-item flex items-center space-x-3 px-4 py-3">
                    <i class="fas fa-home text-lg"></i>
                    <span class="sidebar-text">Dashboard</span>
                </a>
                <a href="<?php echo e(route('faculty.courses')); ?>" class="sidebar-item active flex items-center space-x-3 px-4 py-3">
                    <i class="fas fa-chalkboard-teacher text-lg"></i>
                    <span class="sidebar-text">My Classes</span>
                </a>
                <a href="<?php echo e(route('faculty.reviews')); ?>" class="sidebar-item flex items-center space-x-3 px-4 py-3">
                    <i class="fas fa-comments text-lg"></i>
                    <span class="sidebar-text">Reviews</span>
                </a>
                <a href="<?php echo e(route('resources.index')); ?>" class="sidebar-item flex items-center space-x-3 px-4 py-3">
                    <i class="fas fa-upload text-lg"></i>
                    <span class="sidebar-text">Upload Materials</span>
                </a>
                <a href="<?php echo e(route('faculty.profile')); ?>" class="sidebar-item flex items-center space-x-3 px-4 py-3">
                    <i class="fas fa-user text-lg"></i>
                    <span class="sidebar-text">Profile</span>
                </a>
                <a href="<?php echo e(route('faculty.settings')); ?>" class="sidebar-item flex items-center space-x-3 px-4 py-3">
                    <i class="fas fa-cog text-lg"></i>
                    <span class="sidebar-text">Settings</span>
                </a>
            </div>
            
            <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-600">
                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-moon text-gray-600 dark:text-gray-300"></i>
                        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 sidebar-text">Dark Mode</span>
                    </div>
                    <button onclick="toggleNightMode()" id="nightModeToggle" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full bg-gray-300 dark:bg-indigo-600 transition-all duration-300 ease-in-out focus:outline-none">
                        <span class="dark-mode-toggle-inner pointer-events-none inline-block h-5 w-5 rounded-full bg-white shadow ring-0 mt-0.5"></span>
                    </button>
                </div>
                
                <div class="mt-4">
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="sidebar-item flex items-center space-x-3 px-4 py-3 w-full text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900 rounded-lg transition-all duration-200">
                            <i class="fas fa-sign-out-alt text-lg"></i>
                            <span class="sidebar-text font-medium">Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div id="mainContent" class="main-content p-6">
        <div class="container mx-auto px-4 py-6">
            <!-- Header -->
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">My Courses</h1>
                    <p class="text-gray-700 dark:text-gray-300 mt-2">Manage your assigned courses for the current semester</p>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="stats-card bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Courses</p>
                            <p class="text-3xl font-bold text-gray-900 dark:text-gray-100"><?php echo e($assigned_courses->count()); ?></p>
                        </div>
                        <div class="p-3 bg-blue-100 dark:bg-blue-900 rounded-full">
                            <i class="fas fa-book text-blue-600 dark:text-blue-400 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stats-card bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Active Courses</p>
                            <p class="text-3xl font-bold text-gray-900 dark:text-gray-100"><?php echo e($assigned_courses->where('is_active', true)->count()); ?></p>
                        </div>
                        <div class="p-3 bg-green-100 dark:bg-green-900 rounded-full">
                            <i class="fas fa-play-circle text-green-600 dark:text-green-400 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stats-card bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Current Semester</p>
                            <p class="text-xl font-bold text-gray-900 dark:text-gray-100">Summer 2025</p>
                        </div>
                        <div class="p-3 bg-purple-100 dark:bg-purple-900 rounded-full">
                            <i class="fas fa-calendar text-purple-600 dark:text-purple-400 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Courses List -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100">Assigned Courses - Summer 2025</h2>
                </div>

                <?php if($assigned_courses->count() > 0): ?>
                    <div class="divide-y divide-gray-200 dark:divide-gray-700">
                        <?php $__currentLoopData = $assigned_courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="p-6 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-4">
                                            <div class="flex-shrink-0">
                                                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                                                    <span class="text-white font-bold text-lg"><?php echo e(substr($assignment->course->course_code, 0, 1)); ?></span>
                                                </div>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 truncate">
                                                    <?php echo e($assignment->course->course_code); ?>: <?php echo e($assignment->course->course_name); ?>

                                                </h3>
                                                <div class="mt-1 flex items-center space-x-4 text-sm text-gray-500 dark:text-gray-400">
                                                    <span class="flex items-center">
                                                        <i class="fas fa-building mr-1"></i>
                                                        <?php echo e($assignment->course->department->name ?? 'N/A'); ?>

                                                    </span>
                                                    <span class="flex items-center">
                                                        <i class="fas fa-credit-card mr-1"></i>
                                                        <?php echo e($assignment->course->credits); ?> Credits
                                                    </span>
                                                    <span class="flex items-center">
                                                        <i class="fas fa-calendar mr-1"></i>
                                                        <?php echo e($assignment->semester); ?>

                                                    </span>
                                                </div>
                                                <?php if($assignment->course->description): ?>
                                                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400 line-clamp-2">
                                                        <?php echo e($assignment->course->description); ?>

                                                    </p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($assignment->is_active ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200' : 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200'); ?>">
                                            <?php echo e($assignment->is_active ? 'Active' : 'Inactive'); ?>

                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php else: ?>
                    <div class="p-12 text-center">
                        <div class="w-24 h-24 mx-auto mb-4 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center">
                            <i class="fas fa-book text-4xl text-gray-400 dark:text-gray-500"></i>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">No Courses Assigned</h3>
                        <p class="text-gray-500 dark:text-gray-400 mb-4">You don't have any courses assigned for the current semester.</p>
                        <div class="text-sm text-gray-400 dark:text-gray-500">
                            Contact the administration if you believe this is an error.
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 dark:bg-gray-800 border-t border-gray-700 dark:border-gray-700 py-12 mt-16">
        <div class="container mx-auto px-4 lg:px-6 ml-0 lg:ml-80">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center space-x-2 mb-4">
                        <i class="fas fa-chalkboard-teacher text-2xl text-blue-400"></i>
                        <span class="text-xl font-bold text-gray-200">Academic Hub</span>
                    </div>
                    <p class="text-gray-400 mb-4">
                        Empowering educators with modern tools for course management and student engagement.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-gray-200">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="<?php echo e(route('faculty.dashboard')); ?>" class="text-gray-400 hover:text-blue-400 transition-colors">Dashboard</a></li>
                        <li><a href="<?php echo e(route('faculty.courses')); ?>" class="text-gray-400 hover:text-blue-400 transition-colors">My Courses</a></li>
                        <li><a href="<?php echo e(route('faculty.reviews')); ?>" class="text-gray-400 hover:text-blue-400 transition-colors">Reviews</a></li>
                        <li><a href="<?php echo e(route('resources.index')); ?>" class="text-gray-400 hover:text-blue-400 transition-colors">Upload Materials</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-gray-200">Support</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-blue-400 transition-colors">Help Center</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-blue-400 transition-colors">Contact Support</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-blue-400 transition-colors">Documentation</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-600 mt-8 pt-8 text-center">
                <p class="text-gray-400">
                    &copy; 2025 Faculty Portal. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            
            // Mobile behavior (< 1024px)
            if (window.innerWidth < 1024) {
                sidebar.classList.toggle('active');
                overlay.classList.toggle('active');
            }
        }

        function toggleSidebarSize() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            const toggleIcon = document.getElementById('toggleIcon');

            sidebar.classList.toggle('minimized');
            
            if (sidebar.classList.contains('minimized')) {
                mainContent.classList.remove('sidebar-expanded');
                mainContent.classList.add('sidebar-minimized');
                toggleIcon.classList.remove('fa-chevron-left');
                toggleIcon.classList.add('fa-chevron-right');
            } else {
                mainContent.classList.remove('sidebar-minimized');
                mainContent.classList.add('sidebar-expanded');
                toggleIcon.classList.remove('fa-chevron-right');
                toggleIcon.classList.add('fa-chevron-left');
            }
        }

        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        }

        function toggleNightMode() {
            const html = document.documentElement;
            const isCurrentlyDark = html.classList.contains('dark');
            const toggle = document.getElementById('nightModeToggle');
            const toggleSpan = toggle.querySelector('span');

            if (isCurrentlyDark) {
                // Switch to light mode
                html.classList.remove('dark');
                toggle.classList.remove('bg-indigo-600');
                toggle.classList.add('bg-gray-300');
                toggleSpan.classList.remove('translate-x-5');
                toggleSpan.classList.add('translate-x-0.5');
                localStorage.setItem('nightMode', 'false');
            } else {
                // Switch to dark mode
                html.classList.add('dark');
                toggle.classList.remove('bg-gray-300');
                toggle.classList.add('bg-indigo-600');
                toggleSpan.classList.remove('translate-x-0.5');
                toggleSpan.classList.add('translate-x-5');
                localStorage.setItem('nightMode', 'true');
            }
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize dark mode from localStorage
            const nightMode = localStorage.getItem('nightMode');
            const html = document.documentElement;
            const toggle = document.getElementById('nightModeToggle');
            const toggleSpan = toggle ? toggle.querySelector('span') : null;

            if (nightMode === 'true') {
                html.classList.add('dark');
                if (toggle) {
                    toggle.classList.remove('bg-gray-300');
                    toggle.classList.add('bg-indigo-600');
                }
                if (toggleSpan) {
                    toggleSpan.classList.remove('translate-x-0.5');
                    toggleSpan.classList.add('translate-x-5');
                }
            } else {
                html.classList.remove('dark');
                if (toggle) {
                    toggle.classList.remove('bg-indigo-600');
                    toggle.classList.add('bg-gray-300');
                }
                if (toggleSpan) {
                    toggleSpan.classList.remove('translate-x-5');
                    toggleSpan.classList.add('translate-x-0.5');
                }
            }
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileMenuButton = document.querySelector('[onclick="toggleMobileMenu()"]');
            
            // Close mobile menu
            if (mobileMenu && mobileMenuButton && 
                !mobileMenu.contains(event.target) && 
                !mobileMenuButton.contains(event.target) && 
                !mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.add('hidden');
            }
        });

        // Handle responsive behavior
        window.addEventListener('resize', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            
            if (window.innerWidth >= 1024 && mobileMenu) {
                mobileMenu.classList.add('hidden');
            }
        });
    </script>
</body>
</html>
<?php /**PATH E:\student-hub\resources\views/faculty/courses.blade.php ENDPATH**/ ?>