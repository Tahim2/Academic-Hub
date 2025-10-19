<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Reviews - Academic Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
        .toggle-switch {
            position: relative;
            width: 44px;
            height: 24px;
            background-color: #ccc;
            border-radius: 34px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .toggle-switch.active {
            background-color: #0ea5e9;
        }
        .toggle-slider {
            position: absolute;
            top: 2px;
            left: 2px;
            width: 20px;
            height: 20px;
            background-color: white;
            border-radius: 50%;
            transition: transform 0.3s;
        }
        .toggle-switch.active .toggle-slider {
            transform: translateX(20px);
        }
        .stats-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            transition: all 0.3s ease;
        }
        .stats-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        /* Desktop styles */
        @media (min-width: 1024px) {
            .sidebar {
                position: fixed;
                transform: translateX(0);
            }
            .main-content.sidebar-expanded {
                margin-left: 280px;
            }
            .main-content.sidebar-minimized {
                margin-left: 70px;
            }
        }
        
        /* Mobile Styles */
        @media (max-width: 1023px) {
            .sidebar {
                width: 100%;
                max-width: 320px;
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
                padding-left: 1rem;
                padding-right: 1rem;
            }
        }
        
        /* Footer margin utilities */
        .footer-margin {
            margin-left: 0;
            transition: margin-left 0.3s ease;
        }
        
        .footer-margin.sidebar-expanded {
            margin-left: 280px;
        }
        
        .footer-margin.sidebar-minimized {
            margin-left: 70px;
        }
        
        /* Mobile footer adjustment */
        @media (max-width: 1023px) {
            .footer-margin {
                margin-left: 0 !important;
            }
            
            .footer-margin.sidebar-expanded,
            .footer-margin.sidebar-minimized {
                margin-left: 0 !important;
            }
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="gradient-bg shadow-lg fixed w-full top-0 z-40">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <!-- Desktop Sidebar Toggle (shows only on large screens) -->
                    <button onclick="toggleSidebar()" class="hidden lg:block text-white/80 hover:text-white transition-colors p-2 rounded-lg hover:bg-white/20 mr-2">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <a href="<?php echo e(route('faculty.dashboard')); ?>" class="navbar-brand lg:bg-white/20 flex items-center space-x-2">
                        <i class="fas fa-graduation-cap text-xl"></i>
                        <span>Academic Hub</span>
                    </a>
                </div>
                <div class="flex items-center">
                    <!-- Mobile Menu Button - ONLY shows on small screens - moved to right side -->
                    <button onclick="toggleMobileMenu()" class="sm:block md:block lg:hidden xl:hidden text-white/80 hover:text-white transition-colors p-2 rounded-lg hover:bg-white/20 mr-2 border-2 border-white/50">
                        <i class="fas fa-bars text-xl" id="mobile-menu-icon"></i>
                    </button>
                    <a href="<?php echo e(route('faculty.profile') ?? '#'); ?>" class="flex items-center text-white/90 hover:text-white transition-colors group">
                        <?php if(Auth::user()->profile_picture ?? null): ?>
                            <img src="<?php echo e(asset('storage/' . Auth::user()->profile_picture)); ?>" alt="Profile" class="w-8 h-8 rounded-full border-2 border-white/20 group-hover:border-white/40 transition-colors object-cover">
                        <?php else: ?>
                            <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center border-2 border-white/20 group-hover:border-white/40 transition-colors">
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
                    
                    <a href="<?php echo e(route('faculty.courses')); ?>" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors">
                        <i class="fas fa-chalkboard-teacher w-5 text-center mr-3 text-blue-600 dark:text-blue-400"></i>
                        <span>My Classes</span>
                    </a>
                    <a href="<?php echo e(route('faculty.reviews')); ?>" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors bg-blue-50">
                        <i class="fas fa-comments w-5 text-center mr-3 text-orange-600 dark:text-orange-400"></i>
                        <span>Reviews</span>
                    </a>
                    <a href="<?php echo e(route('resources.index')); ?>" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors">
                        <i class="fas fa-upload w-5 text-center mr-3 text-purple-600 dark:text-purple-400"></i>
                        <span>Upload Materials</span>
                    </a>
                    
                    <div class="border-t border-gray-200 dark:border-gray-700 mt-2 pt-2">
                        <a href="<?php echo e(route('faculty.profile')); ?>" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-user w-5 text-center mr-3 text-blue-600 dark:text-blue-400"></i>
                            <span>Profile</span>
                        </a>
                        <button onclick="toggleNightMode()" class="flex items-center justify-between w-full px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors">
                            <div class="flex items-center">
                                <i class="fas fa-moon w-5 text-center mr-3 text-indigo-600 dark:text-indigo-400"></i>
                                <span>Dark Mode</span>
                            </div>
                            <div class="toggle-switch" id="mobileNightModeToggle">
                                <div class="toggle-slider"></div>
                            </div>
                        </button>
                        <a href="<?php echo e(route('faculty.settings')); ?>" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-cog w-5 text-center mr-3 text-gray-600 dark:text-gray-400"></i>
                            <span>Settings</span>
                        </a>
                        <a href="#" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-question-circle w-5 text-center mr-3 text-yellow-600 dark:text-yellow-400"></i>
                            <span>Help & Support</span>
                        </a>
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="flex items-center w-full px-4 py-2 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                <i class="fas fa-sign-out-alt w-5 text-center mr-3"></i>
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
    <div id="sidebar" class="sidebar sidebar-bg">
        <div class="sidebar-header">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="bg-blue-100 dark:bg-blue-900 p-2 rounded-lg">
                        <i class="fas fa-chalkboard-teacher text-blue-600 dark:text-blue-300 text-lg"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-200"><?php echo e(Auth::user()->name ?? 'Faculty User'); ?></p>
                        <p class="text-xs text-gray-600 dark:text-gray-400"><?php echo e(ucfirst(Auth::user()->role ?? 'faculty')); ?></p>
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
                <a href="<?php echo e(route('faculty.courses')); ?>" class="sidebar-item flex items-center space-x-3 px-4 py-3">
                    <i class="fas fa-chalkboard-teacher text-lg"></i>
                    <span class="sidebar-text">My Classes</span>
                </a>
                <a href="<?php echo e(route('faculty.reviews')); ?>" class="sidebar-item active flex items-center space-x-3 px-4 py-3">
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
                        <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition-all duration-300 ease-in-out translate-x-0.5 dark:translate-x-5 mt-0.5"></span>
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
    <div class="main-content sidebar-expanded" id="mainContent">
        <div class="container mx-auto px-6 py-8">
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">My Reviews</h1>
                <p class="text-gray-600">Reviews submitted by students for your courses</p>
            </div>

            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="stats-card bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <i class="fas fa-comments text-blue-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600 mb-1">Total Reviews</p>
                            <p class="text-3xl font-bold text-gray-800"><?php echo e($reviews->total()); ?></p>
                        </div>
                    </div>
                </div>
                <div class="stats-card bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-yellow-100 rounded-lg">
                            <i class="fas fa-star text-yellow-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600 mb-1">Average Rating</p>
                            <p class="text-3xl font-bold text-gray-800"><?php echo e(number_format($reviews->avg('overall_rating') ?: 0, 1)); ?></p>
                        </div>
                    </div>
                </div>
                <div class="stats-card bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-100 rounded-lg">
                            <i class="fas fa-book text-green-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600 mb-1">Courses Reviewed</p>
                            <p class="text-3xl font-bold text-gray-800"><?php echo e($reviews->pluck('course_id')->unique()->count()); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reviews Section -->
            <div class="bg-white rounded-xl shadow-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900">Student Reviews</h2>
                    <p class="text-gray-600 text-sm mt-1">Reviews submitted by students for your courses</p>
                </div>
                
                <div class="p-6">
                    <?php if($reviews->count() > 0): ?>
                        <div class="space-y-6">
                            <?php $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                                <!-- Review Header -->
                                <div class="flex items-start justify-between mb-4">
                                    <div class="flex items-center space-x-4">
                                        <!-- Star Rating -->
                                        <div class="flex items-center">
                                            <?php for($i = 1; $i <= 5; $i++): ?>
                                                <i class="fas fa-star <?php echo e($i <= $review->overall_rating ? 'text-yellow-400' : 'text-gray-300'); ?>"></i>
                                            <?php endfor; ?>
                                            <span class="ml-2 text-gray-600 font-medium"><?php echo e(number_format($review->overall_rating, 1)); ?></span>
                                        </div>
                                        
                                        <!-- Course Info -->
                                        <div class="text-sm">
                                            <span class="font-medium text-blue-600"><?php echo e($review->course->course_code ?? 'N/A'); ?></span>
                                            <span class="text-gray-600 ml-1"><?php echo e($review->course->course_name ?? 'Unknown Course'); ?></span>
                                        </div>
                                    </div>
                                    
                                    <!-- Review Date and Student -->
                                    <div class="text-right text-sm text-gray-500">
                                        <div class="font-medium"><?php echo e($review->user->name ?? 'Anonymous Student'); ?></div>
                                        <div><?php echo e($review->created_at->format('M d, Y')); ?></div>
                                    </div>
                                </div>

                                <!-- Review Text -->
                                <?php if($review->review_text): ?>
                                <div class="mb-4 bg-gray-50 rounded-lg p-4">
                                    <p class="text-gray-700 italic">"<?php echo e($review->review_text); ?>"</p>
                                </div>
                                <?php endif; ?>

                                <!-- Detailed Ratings -->
                                <div class="grid grid-cols-2 md:grid-cols-5 gap-4 text-center text-sm bg-gray-50 rounded-lg p-4">
                                    <div>
                                        <div class="font-medium text-gray-600 mb-1">Teaching</div>
                                        <div class="font-bold text-gray-900 text-lg"><?php echo e(number_format($review->teaching_quality, 1)); ?></div>
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-600 mb-1">Communication</div>
                                        <div class="font-bold text-gray-900 text-lg"><?php echo e(number_format($review->communication, 1)); ?></div>
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-600 mb-1">Organization</div>
                                        <div class="font-bold text-gray-900 text-lg"><?php echo e(number_format($review->course_organization, 1)); ?></div>
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-600 mb-1">Helpfulness</div>
                                        <div class="font-bold text-gray-900 text-lg"><?php echo e(number_format($review->helpfulness, 1)); ?></div>
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-600 mb-1">Fairness</div>
                                        <div class="font-bold text-gray-900 text-lg"><?php echo e(number_format($review->fairness, 1)); ?></div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-6">
                            <?php echo e($reviews->links()); ?>

                        </div>
                    <?php else: ?>
                        <div class="text-center py-12">
                            <i class="fas fa-comments text-gray-300 text-6xl mb-4"></i>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Reviews Yet</h3>
                            <p class="text-gray-600">You haven't received any student reviews yet. Reviews will appear here once students submit them.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer id="footer" class="bg-gray-900 text-white pt-12 pb-8 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Main Footer Content -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- About Section -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-white">Academic Hub</h3>
                    <p class="text-gray-300 text-sm leading-relaxed">
                        Empowering faculty with comprehensive tools for student management, 
                        review analysis, and educational excellence. Your gateway to modern academic administration.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-blue-400 transition-colors">
                            <i class="fab fa-facebook-f text-lg"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-blue-400 transition-colors">
                            <i class="fab fa-twitter text-lg"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-blue-400 transition-colors">
                            <i class="fab fa-instagram text-lg"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-blue-400 transition-colors">
                            <i class="fab fa-linkedin-in text-lg"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-white">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="<?php echo e(route('faculty.dashboard')); ?>" class="text-gray-300 hover:text-blue-400 transition-colors">Faculty Dashboard</a></li>
                        <a href="<?php echo e(route('faculty.courses')); ?>" class="text-gray-300 hover:text-blue-400 transition-colors">My Classes</a></li>
                        <li><a href="<?php echo e(route('faculty.reviews')); ?>" class="text-gray-300 hover:text-blue-400 transition-colors">Reviews</a></li>
                        <li><a href="<?php echo e(route('resources.index')); ?>" class="text-gray-300 hover:text-blue-400 transition-colors">Upload Materials</a></li>
                    </ul>
                </div>

                <!-- Faculty Features -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-white">Faculty Features</h3>
                    <ul class="space-y-2">
                        <li class="text-gray-300 flex items-center">
                            <i class="fas fa-chalkboard-teacher text-blue-400 mr-2"></i>
                            Course Management
                        </li>
                        <li class="text-gray-300 flex items-center">
                            <i class="fas fa-users text-blue-400 mr-2"></i>
                            Student Management
                        </li>
                        <li class="text-gray-300 flex items-center">
                            <i class="fas fa-comments text-blue-400 mr-2"></i>
                            Review Management
                        </li>
                        <li class="text-gray-300 flex items-center">
                            <i class="fas fa-upload text-blue-400 mr-2"></i>
                            Material Upload
                        </li>
                        <li class="text-gray-300 flex items-center">
                            <i class="fas fa-chart-bar text-blue-400 mr-2"></i>
                            Performance Analytics
                        </li>
                    </ul>
                </div>

                <!-- Contact Us -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-white">Contact Us</h3>
                    <div class="space-y-3">
                        <div class="flex items-center text-gray-300">
                            <i class="fas fa-university text-blue-400 mr-3"></i>
                            <span>Daffodil International University</span>
                        </div>
                        <div class="flex items-center text-gray-300">
                            <i class="fas fa-envelope text-blue-400 mr-3"></i>
                            <span>support@diu.edu.bd</span>
                        </div>
                        <div class="flex items-center text-gray-300">
                            <i class="fas fa-phone text-blue-400 mr-3"></i>
                            <span>+880-1234-567890</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Section -->
            <div class="border-t border-gray-700 mt-8 pt-8 text-center">
                <p class="text-gray-400">&copy; 2024 Academic Hub. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        let isMinimized = false;

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        }

        function toggleSidebarSize() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            const footer = document.getElementById('footer');
            const toggleIcon = document.getElementById('toggleIcon');
            
            isMinimized = !isMinimized;
            
            if (isMinimized) {
                sidebar.classList.add('minimized');
                mainContent.classList.remove('sidebar-expanded');
                mainContent.classList.add('sidebar-minimized');
                footer.classList.remove('sidebar-expanded');
                footer.classList.add('sidebar-minimized');
                toggleIcon.classList.remove('fa-chevron-left');
                toggleIcon.classList.add('fa-chevron-right');
            } else {
                sidebar.classList.remove('minimized');
                mainContent.classList.remove('sidebar-minimized');
                mainContent.classList.add('sidebar-expanded');
                footer.classList.remove('sidebar-minimized');
                footer.classList.add('sidebar-expanded');
                toggleIcon.classList.remove('fa-chevron-right');
                toggleIcon.classList.add('fa-chevron-left');
            }
            
            // Save preference
            localStorage.setItem('sidebarMinimized', isMinimized);
        }

        function toggleNightMode() {
            const body = document.body;
            
            // Toggle dark mode on body
            body.classList.toggle('dark');
            
            // Save preference to localStorage
            const isDark = body.classList.contains('dark');
            localStorage.setItem('nightMode', isDark);
        }

        // Mobile Menu Functions
        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobile-menu');
            const menuIcon = document.getElementById('mobile-menu-icon');
            
            mobileMenu.classList.toggle('hidden');
            
            // Animate hamburger icon
            if (mobileMenu.classList.contains('hidden')) {
                menuIcon.classList.remove('fa-times');
                menuIcon.classList.add('fa-bars');
            } else {
                menuIcon.classList.remove('fa-bars');
                menuIcon.classList.add('fa-times');
            }
        }

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileMenuButton = event.target.closest('button[onclick="toggleMobileMenu()"]');
            
            if (!mobileMenu.contains(event.target) && !mobileMenuButton && !mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.add('hidden');
                const menuIcon = document.getElementById('mobile-menu-icon');
                menuIcon.classList.remove('fa-times');
                menuIcon.classList.add('fa-bars');
            }
        });

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize night mode
            const nightMode = localStorage.getItem('nightMode');
            if (nightMode === 'true') {
                document.body.classList.add('dark');
            }
            
            // Initialize sidebar state on desktop
            if (window.innerWidth >= 1024) {
                const sidebar = document.getElementById('sidebar');
                const mainContent = document.getElementById('mainContent');
                const footer = document.getElementById('footer');
                const sidebarMinimized = localStorage.getItem('sidebarMinimized');
                
                if (sidebarMinimized === 'true') {
                    isMinimized = true;
                    sidebar.classList.add('minimized');
                    mainContent.classList.add('sidebar-minimized');
                    footer.classList.add('sidebar-minimized');
                    document.getElementById('toggleIcon').classList.remove('fa-chevron-left');
                    document.getElementById('toggleIcon').classList.add('fa-chevron-right');
                } else {
                    mainContent.classList.add('sidebar-expanded');
                    footer.classList.add('sidebar-expanded');
                }
            }
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            const toggleButton = event.target.closest('button[onclick="toggleSidebar()"]');
            
            if (!sidebar.contains(event.target) && !toggleButton && window.innerWidth < 1024) {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            const mainContent = document.getElementById('mainContent');
            const footer = document.getElementById('footer');
            
            if (window.innerWidth >= 1024) {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
                
                // Apply desktop sidebar state
                if (isMinimized) {
                    mainContent.classList.remove('sidebar-expanded');
                    mainContent.classList.add('sidebar-minimized');
                    footer.classList.remove('sidebar-expanded');
                    footer.classList.add('sidebar-minimized');
                } else {
                    mainContent.classList.remove('sidebar-minimized');
                    mainContent.classList.add('sidebar-expanded');
                    footer.classList.remove('sidebar-minimized');
                    footer.classList.add('sidebar-expanded');
                }
            } else {
                // Reset classes for mobile
                mainContent.classList.remove('sidebar-expanded', 'sidebar-minimized');
                footer.classList.remove('sidebar-expanded', 'sidebar-minimized');
            }
        });

        // Add active state to current page links
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            document.querySelectorAll('.sidebar-item').forEach(item => {
                if (item.getAttribute('href') === currentPath) {
                    item.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>
<?php /**PATH E:\student-hub\resources\views/faculty/reviews.blade.php ENDPATH**/ ?>