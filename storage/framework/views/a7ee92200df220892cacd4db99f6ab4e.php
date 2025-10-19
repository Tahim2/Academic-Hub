<!DOCTYPE html>
<html lang="en">
<!-- Resources Page with Consistent Layout - Based on Dashboard Structure -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Resources - Academic Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
        }
        .sidebar-bg {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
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
        .main-content {
            margin-left: 0;
            padding-top: 80px;
            min-height: calc(100vh - 80px);
            transition: margin-left 0.3s ease;
        }
        .sidebar {
            position: fixed;
            left: -300px;
            top: 80px;
            width: 300px;
            height: calc(100vh - 80px);
            background: white;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            transition: left 0.3s ease;
            z-index: 30;
            overflow-y: auto;
        }
        .sidebar.open {
            left: 0;
        }
        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid #e5e7eb;
        }
        @media (min-width: 1024px) {
            .sidebar {
                left: 0;
                position: fixed;
            }
            .main-content {
                margin-left: 300px;
            }
            .sidebar.minimized {
                width: 80px;
            }
            .sidebar.minimized .sidebar-text {
                display: none;
            }
            .sidebar.minimized ~ .main-content {
                margin-left: 80px;
            }
            .footer {
                margin-left: 300px;
            }
            .sidebar.minimized ~ .footer {
                margin-left: 80px;
            }
        }
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        body.dark {
            background-color: #111827 !important;
            color: #f9fafb !important;
        }
        
        /* Enhanced text visibility for dark mode */
        body.dark h1, body.dark h2, body.dark h3, body.dark h4, body.dark h5, body.dark h6 {
            color: #f9fafb !important;
            font-weight: 700;
        }
        
        /* Specific header styling for dark mode */
        body.dark .resource-title {
            color: #ffffff !important;
            font-weight: 800 !important;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        body.dark .resource-subtitle {
            color: #e5e7eb !important;
            font-weight: 600 !important;
        }
        
        body.dark p, body.dark span, body.dark div {
            color: #e5e7eb !important;
        }
        
        body.dark label {
            color: #f3f4f6 !important;
            font-weight: 600;
        }
        
        /* Dark mode textarea and input styling */
        body.dark textarea, body.dark input {
            background-color: #374151 !important;
            border: 2px solid #4b5563 !important;
            color: #f9fafb !important;
        }
        
        body.dark textarea:focus, body.dark input:focus {
            border-color: #60a5fa !important;
            box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.1) !important;
        }
        
        /* Dark mode placeholder text */
        body.dark textarea::placeholder, body.dark input::placeholder {
            color: #9ca3af !important;
        }
        body.dark .bg-white {
            background-color: #1f2937 !important;
        }
        body.dark .bg-gray-50 {
            background-color: #111827 !important;
        }
        body.dark .bg-gray-100 {
            background-color: #374151 !important;
        }
        body.dark .bg-gray-200 {
            background-color: #374151 !important;
        }
        body.dark .bg-gray-900 {
            background-color: #000000 !important;
        }
        body.dark .text-gray-900 {
            color: #f1f5f9 !important;
        }
        body.dark .text-gray-800 {
            color: #f1f5f9 !important;
        }
        body.dark .text-gray-700 {
            color: #e2e8f0 !important;
        }
        body.dark .text-gray-600 {
            color: #cbd5e1 !important;
        }
        body.dark .text-gray-500 {
            color: #9ca3af !important;
        }
        body.dark .text-gray-400 {
            color: #9ca3af !important;
        }
        body.dark .text-gray-300 {
            color: #d1d5db !important;
        }
        .dark .border-gray-200 {
            border-color: #374151 !important;
        }
        body.dark .border-gray-300 {
            border-color: #4b5563 !important;
        }
        body.dark .border-gray-800 {
            border-color: #1f2937 !important;
        }
        body.dark .hover\:bg-gray-100:hover {
            background-color: #374151 !important;
        }
        body.dark .bg-blue-100 {
            background-color: #1e40af !important;
        }
        body.dark .text-blue-600 {
            color: #60a5fa !important;
        }
        body.dark .text-blue-400 {
            color: #60a5fa !important;
        }
        body.dark .hover\:text-blue-400:hover {
            color: #93c5fd !important;
        }
        body.dark .hover\:text-white:hover {
            color: #ffffff !important;
        }
        body.dark .shadow-lg {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5), 0 4px 6px -2px rgba(0, 0, 0, 0.3) !important;
        }
        body.dark .sidebar-header {
            border-bottom-color: #374151 !important;
        }
        body.dark .card-hover:hover {
            box-shadow: 0 20px 40px rgba(0,0,0,0.4) !important;
        }
        body.dark .bg-blue-50 {
            background-color: #1e3a8a !important;
        }
        body.dark .bg-purple-50 {
            background-color: #581c87 !important;
        }
        body.dark .bg-green-50 {
            background-color: #14532d !important;
        }
        body.dark .bg-yellow-50 {
            background-color: #713f12 !important;
        }
        body.dark .bg-red-50 {
            background-color: #7f1d1d !important;
        }
        body.dark .sidebar-bg {
            background: #1f2937 !important;
        }
        body.dark .sidebar {
            background: #1f2937 !important;
        }
        body.dark .sidebar-item:hover {
            background: rgba(59, 130, 246, 0.1) !important;
        }
        body.dark .sidebar-item.active {
            background: rgba(59, 130, 246, 0.2) !important;
            color: #60a5fa !important;
        }
        body.dark input[type="file"] {
            background-color: #374151 !important;
            color: #f9fafb !important;
            border-color: #4b5563 !important;
        }
        body.dark .bg-indigo-600 {
            background-color: #4f46e5 !important;
        }
        body.dark .hover\:bg-indigo-700:hover {
            background-color: #3730a3 !important;
        }
        body.dark .bg-yellow-50 {
            background-color: #451a03 !important;
        }
        body.dark .border-yellow-200 {
            border-color: #92400e !important;
        }
        body.dark .text-yellow-800 {
            color: #fbbf24 !important;
        }
        body.dark .text-yellow-700 {
            color: #f59e0b !important;
        }
        body.dark .bg-green-50 {
            background-color: #052e16 !important;
        }
        body.dark .border-green-200 {
            border-color: #166534 !important;
        }
        body.dark .text-green-800 {
            color: #22c55e !important;
        }

        /* Dark mode overrides for upload section */
        body.dark .bg-gradient-to-br {
            background: #374151 !important;
        }
        body.dark .border-blue-200 {
            border-color: #4b5563 !important;
        }
        body.dark .text-blue-900 {
            color: #93c5fd !important;
        }
        body.dark .text-blue-800 {
            color: #bfdbfe !important;
        }
        body.dark .text-blue-700 {
            color: #dbeafe !important;
        }
        body.dark .text-blue-600 {
            color: #93c5fd !important;
        }
        body.dark .border-blue-300 {
            border-color: #4b5563 !important;
        }
        
        /* Dark mode file upload area */
        body.dark .upload-area {
            border-color: #60a5fa !important;
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%) !important;
            color: #bfdbfe !important;
        }
        
        body.dark .upload-area:hover {
            border-color: #93c5fd !important;
            background: linear-gradient(135deg, #1e40af 0%, #2563eb 100%) !important;
        }
        
        /* Dark mode alerts */
        body.dark .alert-success {
            background-color: #064e3b !important;
            border-color: #059669 !important;
            color: #a7f3d0 !important;
        }
        
        body.dark .alert-error {
            background-color: #7f1d1d !important;
            border-color: #dc2626 !important;
            color: #fca5a5 !important;
        }
        
        /* Dark mode sidebar text */
        body.dark .sidebar a, body.dark .sidebar span {
            color: #d1d5db !important;
        }
        
        body.dark .sidebar-item.active a, body.dark .sidebar-item.active span {
            color: #60a5fa !important;
        }

        /* Force light mode by default - override Tailwind's dark mode classes */
        html:not(.dark) body {
            background-color: #f9fafb !important;
            color: #111827 !important;
        }

        html:not(.dark) .bg-gray-50 {
            background-color: #f9fafb !important;
        }

        html:not(.dark) .bg-gray-900 {
            background-color: #f9fafb !important;
        }

        html:not(.dark) .text-gray-900,
        html:not(.dark) .text-gray-800,
        html:not(.dark) .text-gray-700 {
            color: #111827 !important;
        }

        html:not(.dark) .bg-white {
            background-color: #ffffff !important;
        }

        html:not(.dark) .resource-title {
            color: #111827 !important;
            font-weight: 800 !important;
        }

        html:not(.dark) .resource-subtitle {
            color: #374151 !important;
            font-weight: 600 !important;
        }

        /* Dark mode sidebar account name fix */
        html:not(.dark) .sidebar .text-gray-800 {
            color: #111827 !important;
            font-weight: 600 !important;
        }

        /* Enhanced sidebar user name visibility for all pages */
        html:not(.dark) .sidebar-header p {
            color: #111827 !important;
            font-weight: 700 !important;
        }

        html:not(.dark) .sidebar-header .text-xs {
            color: #374151 !important;
            font-weight: 600 !important;
        }

        /* Dark mode sidebar user name */
        body.dark .sidebar-header p {
            color: #f9fafb !important;
            font-weight: 700 !important;
        }

        body.dark .sidebar-header .text-xs {
            color: #d1d5db !important;
            font-weight: 600 !important;
        }

        /* Ensure upload form elements are properly styled in light mode */
        html:not(.dark) .bg-gradient-to-br {
            background: linear-gradient(135deg, #eff6ff 0%, #e0f2fe 100%) !important;
        }

        html:not(.dark) .border-blue-200 {
            border-color: #bfdbfe !important;
        }

        html:not(.dark) .text-blue-900 {
            color: #1e3a8a !important;
        }

        html:not(.dark) .text-blue-800 {
            color: #1e40af !important;
        }

        html:not(.dark) .text-blue-700 {
            color: #1d4ed8 !important;
        }

        html:not(.dark) .bg-yellow-50 {
            background-color: #fefce8 !important;
        }

        html:not(.dark) .border-yellow-200 {
            border-color: #fde68a !important;
        }

        html:not(.dark) .text-yellow-800 {
            color: #92400e !important;
        }

        html:not(.dark) .bg-green-50 {
            background-color: #f0fdf4 !important;
        }

        html:not(.dark) .border-green-200 {
            border-color: #bbf7d0 !important;
        }

        html:not(.dark) .text-green-800 {
            color: #166534 !important;
        }

        /* Enhanced text visibility for all headings and content */
        html:not(.dark) h1, html:not(.dark) h2, html:not(.dark) h3, 
        html:not(.dark) h4, html:not(.dark) h5, html:not(.dark) h6 {
            color: #111827 !important;
            font-weight: 700 !important;
        }

        html:not(.dark) p, html:not(.dark) span, html:not(.dark) div {
            color: #374151 !important;
        }

        html:not(.dark) label {
            color: #111827 !important;
            font-weight: 600 !important;
        }
        
        /* Dark mode navigation and footer */
        body.dark nav a, body.dark nav span, body.dark nav button {
            color: #ffffff !important;
        }
        
        body.dark footer, body.dark footer p, body.dark footer span {
            color: #9ca3af !important;
        }
        
        /* File upload area styles */
        .upload-area {
            border: 2px dashed #3b82f6;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            color: #1e40af !important;
        }
        
        .upload-area:hover {
            border-color: #2563eb;
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        }
        
        /* Success/Error message styling */
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            font-weight: 500;
        }
        
        .alert-success {
            background-color: #d1fae5 !important;
            border: 1px solid #a7f3d0 !important;
            color: #065f46 !important;
        }
        
        .alert-error {
            background-color: #fee2e2 !important;
            border: 1px solid #fca5a5 !important;
            color: #991b1b !important;
        }
        
        /* Sidebar text visibility */
        .sidebar a, .sidebar span {
            color: #374151 !important;
            font-weight: 500;
        }
        
        .sidebar-item.active a, .sidebar-item.active span {
            color: #0ea5e9 !important;
            font-weight: 600;
        }
        
        /* Navigation text */
        nav a, nav span, nav button {
            color: #ffffff !important;
            font-weight: 500;
        }
        
        /* Footer styling - keep dark footer consistent across all pages */
        footer {
            background-color: #111827 !important;
        }
        
        footer h3, footer h4 {
            color: #ffffff !important;
            font-weight: 600;
        }
        
        footer p, footer span, footer a {
            color: #9ca3af !important;
        }
        
        footer a:hover {
            color: #60a5fa !important;
        }
            border-radius: 12px;
            padding: 3rem 2rem;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            background-color: #ffffff;
        }
        .upload-area:hover {
            border-color: #3b82f6;
            background-color: #eff6ff;
        }
        .dark .upload-area {
            border-color: #4b5563 !important;
            background-color: #374151 !important;
        }
        .dark .upload-area:hover {
            border-color: #6b7280 !important;
            background-color: #4b5563 !important;
        }
        .upload-area.dragover {
            border-color: #2563eb;
            background-color: #dbeafe;
        }
        .dark .upload-area.dragover {
            border-color: #6b7280 !important;
            background-color: #1f2937 !important;
        }
    </style>
    
    <!-- FORCE LIGHT MODE IMMEDIATELY -->
    <script>
        // Remove dark class immediately, before page renders
        document.documentElement.classList.remove('dark');
        if (document.body) {
            document.body.classList.remove('dark');
        }
        // Clear any existing dark mode storage
        if (typeof localStorage !== 'undefined') {
            localStorage.removeItem('darkMode');
            localStorage.setItem('darkMode', 'false');
        }
    </script>
</head>
<body class="bg-gray-50 dark:bg-gray-900 min-h-screen">
    <!-- Navigation -->
    <nav class="gradient-bg shadow-lg fixed w-full top-0 z-40">
        <div class="container mx-auto px-6 py-4 relative">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <!-- Desktop Sidebar Toggle - ONLY shows on large screens -->
                    <button onclick="toggleSidebar()" class="hidden lg:block text-white/80 hover:text-white transition-colors p-2 rounded-lg hover:bg-white/20 mr-2">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <a href="<?php echo e(route('dashboard')); ?>" class="navbar-brand lg:bg-white/20 flex items-center space-x-2">
                        <i class="fas fa-graduation-cap text-xl"></i>
                        <span>Academic Hub</span>
                    </a>
                </div>
                <div class="flex items-center">
                    <!-- Mobile Menu Button - ONLY shows on small screens - moved to right side -->
                    <button onclick="toggleMobileMenu()" class="sm:block md:block lg:hidden xl:hidden text-white/80 hover:text-white transition-colors p-2 rounded-lg hover:bg-white/20 mr-2 border-2 border-white/50">
                        <i class="fas fa-bars text-xl" id="mobile-menu-icon"></i>
                    </button>
                    <a href="<?php echo e(route('profile') ?? '#'); ?>" class="flex items-center text-white/90 hover:text-white transition-colors group">
                        <?php if($user->profile_picture ?? null): ?>
                            <img src="<?php echo e(asset('storage/' . $user->profile_picture)); ?>" alt="Profile" class="w-8 h-8 rounded-full border-2 border-white/20 group-hover:border-white/40 transition-colors object-cover">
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
                    <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors">
                        <i class="fas fa-home w-5 text-center mr-3 text-blue-600 dark:text-blue-400"></i>
                        <span>Dashboard</span>
                    </a>
                    
                    <?php if(($user->role ?? 'student') === 'student'): ?>
                        <a href="<?php echo e(route('courses.my-courses')); ?>" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-book w-5 text-center mr-3 text-green-600 dark:text-green-400"></i>
                            <span>My Courses</span>
                        </a>
                        <a href="<?php echo e(route('grades.index')); ?>" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-chart-line w-5 text-center mr-3 text-purple-600 dark:text-purple-400"></i>
                            <span>CGPA Tracker</span>
                        </a>
                        <a href="<?php echo e(route('faculty.reviews')); ?>" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-star w-5 text-center mr-3 text-yellow-600 dark:text-yellow-400"></i>
                            <span>Rate Faculty</span>
                        </a>
                        <a href="<?php echo e(route('resources.index')); ?>" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors <?php echo e(request()->routeIs('resources.*') ? 'bg-blue-50 text-blue-600' : ''); ?>">
                            <i class="fas fa-download w-5 text-center mr-3 text-indigo-600 dark:text-indigo-400"></i>
                            <span>Resources</span>
                        </a>
                    <?php elseif(($user->role ?? 'student') === 'faculty'): ?>
                        <a href="<?php echo e(route('faculty.dashboard')); ?>" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-tachometer-alt w-5 text-center mr-3 text-blue-600 dark:text-blue-400"></i>
                            <span>Dashboard</span>
                        </a>
                        <a href="<?php echo e(route('faculty.courses')); ?>" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-book w-5 text-center mr-3 text-green-600 dark:text-green-400"></i>
                            <span>My Courses</span>
                        </a>
                        <a href="<?php echo e(route('resources.index')); ?>" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors <?php echo e(request()->routeIs('resources.*') ? 'bg-blue-50 text-blue-600' : ''); ?>">
                            <i class="fas fa-file-alt w-5 text-center mr-3 text-purple-600 dark:text-purple-400"></i>
                            <span>Resources</span>
                        </a>
                        <a href="<?php echo e(route('faculty.reviews')); ?>" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-comments w-5 text-center mr-3 text-orange-600 dark:text-orange-400"></i>
                            <span>Reviews</span>
                        </a>
                    <?php elseif(($user->role ?? 'student') === 'admin'): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-tachometer-alt w-5 text-center mr-3 text-blue-600 dark:text-blue-400"></i>
                            <span>Dashboard</span>
                        </a>
                        <a href="<?php echo e(route('admin.courses.index')); ?>" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-book w-5 text-center mr-3 text-blue-600 dark:text-blue-400"></i>
                            <span>Courses</span>
                        </a>
                        <a href="<?php echo e(route('admin.course-assignments.index')); ?>" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-users w-5 text-center mr-3 text-green-600 dark:text-green-400"></i>
                            <span>Assignments</span>
                        </a>
                        <a href="<?php echo e(route('resources.index')); ?>" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors <?php echo e(request()->routeIs('resources.*') ? 'bg-blue-50 text-blue-600' : ''); ?>">
                            <i class="fas fa-download w-5 text-center mr-3 text-indigo-600 dark:text-indigo-400"></i>
                            <span>Resources</span>
                        </a>
                    <?php endif; ?>
                    <hr class="my-2">
                    <button class="flex items-center justify-between w-full px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors" onclick="toggleMobileNightMode()">
                        <div class="flex items-center">
                            <i class="fas fa-moon w-5 text-center mr-3 text-indigo-600 dark:text-indigo-400"></i>
                            <span>Dark Mode</span>
                        </div>
                        <div class="toggle-switch" id="mobileNightModeToggle">
                            <div class="toggle-slider"></div>
                        </div>
                    </button>
                    <?php if(($user->role ?? 'student') === 'student'): ?>
                        <a href="<?php echo e(route('settings')); ?>" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-cog w-5 text-center mr-3 text-gray-600 dark:text-gray-400"></i>
                            <span>Settings</span>
                        </a>
                    <?php elseif(($user->role ?? 'student') === 'faculty'): ?>
                        <a href="<?php echo e(route('faculty.settings')); ?>" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-cog w-5 text-center mr-3 text-gray-600 dark:text-gray-400"></i>
                            <span>Settings</span>
                        </a>
                    <?php elseif(($user->role ?? 'student') === 'admin'): ?>
                        <a href="<?php echo e(route('admin.settings')); ?>" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-cog w-5 text-center mr-3 text-gray-600 dark:text-gray-400"></i>
                            <span>Settings</span>
                        </a>
                    <?php endif; ?>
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
    </nav>
    
    <!-- Sidebar (single, consistent) -->
    <div id="sidebar" class="sidebar sidebar-bg">
        <div class="sidebar-header">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="bg-blue-100 dark:bg-blue-900 p-2 rounded-lg">
                        <i class="fas fa-user text-blue-600 dark:text-blue-300 text-lg"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900 dark:text-gray-100"><?php echo e($user->name ?? 'User'); ?></p>
                        <p class="text-xs text-gray-600 dark:text-gray-400"><?php echo e(ucfirst($user->role ?? 'student')); ?></p>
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
                <?php if(($user->role ?? 'student') === 'student'): ?>
                    <a href="<?php echo e(route('dashboard')); ?>" class="sidebar-item flex items-center space-x-3 px-4 py-3">
                        <i class="fas fa-home text-lg"></i>
                        <span class="sidebar-text">Dashboard</span>
                    </a>
                    <a href="<?php echo e(route('courses.my-courses')); ?>" class="sidebar-item flex items-center space-x-3 px-4 py-3">
                        <i class="fas fa-book text-lg"></i>
                        <span class="sidebar-text">My Courses</span>
                    </a>
                    <a href="<?php echo e(route('grades.index')); ?>" class="sidebar-item flex items-center space-x-3 px-4 py-3">
                        <i class="fas fa-chart-line text-lg"></i>
                        <span class="sidebar-text">CGPA Tracker</span>
                    </a>
                    <a href="<?php echo e(route('student.faculty-reviews.index')); ?>" class="sidebar-item flex items-center space-x-3 px-4 py-3">
                        <i class="fas fa-star text-lg"></i>
                        <span class="sidebar-text">Rate Faculty</span>
                    </a>
                    <a href="<?php echo e(route('resources.index')); ?>" class="sidebar-item active flex items-center space-x-3 px-4 py-3">
                        <i class="fas fa-download text-lg"></i>
                        <span class="sidebar-text">Resources</span>
                    </a>
                <?php elseif(($user->role ?? 'student') === 'faculty'): ?>
                    <a href="<?php echo e(route('faculty.dashboard')); ?>" class="sidebar-item flex items-center space-x-3 px-4 py-3">
                        <i class="fas fa-home text-lg"></i>
                        <span class="sidebar-text">Dashboard</span>
                    </a>
                    <a href="<?php echo e(route('faculty.courses')); ?>" class="sidebar-item flex items-center space-x-3 px-4 py-3">
                        <i class="fas fa-chalkboard-teacher text-lg"></i>
                        <span class="sidebar-text">My Classes</span>
                    </a>
                    <a href="<?php echo e(route('faculty.reviews')); ?>" class="sidebar-item flex items-center space-x-3 px-4 py-3">
                        <i class="fas fa-comments text-lg"></i>
                        <span class="sidebar-text">Reviews</span>
                    </a>
                    <a href="<?php echo e(route('resources.index')); ?>" class="sidebar-item active flex items-center space-x-3 px-4 py-3">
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
                <?php elseif(($user->role ?? 'student') === 'admin'): ?>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="sidebar-item flex items-center space-x-3 px-4 py-3">
                        <i class="fas fa-tachometer-alt text-lg"></i>
                        <span class="sidebar-text">Dashboard</span>
                    </a>
                    <a href="<?php echo e(route('admin.courses.index')); ?>" class="sidebar-item flex items-center space-x-3 px-4 py-3">
                        <i class="fas fa-book text-lg"></i>
                        <span class="sidebar-text">Courses</span>
                    </a>
                    <a href="<?php echo e(route('admin.course-assignments.index')); ?>" class="sidebar-item flex items-center space-x-3 px-4 py-3">
                        <i class="fas fa-users text-lg"></i>
                        <span class="sidebar-text">Assignments</span>
                    </a>
                    <a href="<?php echo e(route('resources.index')); ?>" class="sidebar-item active flex items-center space-x-3 px-4 py-3">
                        <i class="fas fa-download text-lg"></i>
                        <span class="sidebar-text">Resources</span>
                    </a>
                <?php endif; ?>
            </div>
            
            <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-600">
                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-moon text-gray-600 dark:text-gray-300"></i>
                        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200 sidebar-text">Dark Mode</span>
                    </div>
                    <button onclick="toggleNightMode()" id="nightModeToggle" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full bg-gray-300 dark:bg-indigo-600 transition-all duration-300 ease-in-out focus:outline-none">
                        <span id="nightModeSlider" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition-all duration-300 ease-in-out translate-x-0.5 dark:translate-x-5 mt-0.5"></span>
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
    </div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <div class="container mx-auto px-4 lg:px-6 py-8">
            <!-- Resources Header -->
            <div class="mb-8">
                <h1 class="text-4xl font-extrabold mb-4 drop-shadow-sm resource-title">Resources</h1>
                <p class="text-lg font-semibold resource-subtitle">Upload files directly to your Google Drive</p>
            </div>

            <?php if(!$driveConnected): ?>
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-6">
            <div class="flex items-center mb-4">
                <div class="flex-shrink-0">
                    <svg class="h-8 w-8 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-lg font-medium text-yellow-800">Connect Google Drive</h3>
                    <p class="mt-1 text-sm text-yellow-700">
                        To upload files, you need to connect your Google Drive account.
                    </p>
                </div>
            </div>
            <div class="mt-4">
                <a href="/auth/google" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    Connect Google Drive
                </a>
            </div>
        </div>
        <?php else: ?>
        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
            <div class="flex items-center">
                <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span class="ml-2 text-sm text-green-800">Google Drive connected as <strong><?php echo e($user->email); ?></strong></span>
            </div>
        </div>

        <!-- Upload Section -->
        <div class="bg-gradient-to-br from-blue-50 to-indigo-100 dark:bg-gray-800 border border-blue-200 dark:border-gray-600 rounded-lg shadow-lg p-6">
            <h2 class="text-xl font-semibold text-blue-900 dark:text-gray-200 mb-4">Upload File</h2>
            
            <form id="uploadForm" class="space-y-4">
                <?php echo csrf_field(); ?>
                
                <!-- File Upload -->
                <div>
                    <label for="file-input" class="block text-sm font-medium text-blue-800 dark:text-gray-300 mb-2">
                        Select File (Max: 50MB)
                    </label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-blue-300 border-dashed rounded-md bg-gradient-to-br from-blue-50 to-indigo-50 hover:border-blue-400 hover:bg-gradient-to-br hover:from-blue-100 hover:to-indigo-100 transition-all duration-300">
                        <div class="space-y-1 text-center">
                            <svg class="mx-auto h-12 w-12 text-blue-500" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <div class="flex text-sm text-blue-700">
                                <label for="file-input" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500 px-2 py-1">
                                    <span>Upload a file</span>
                                    <input id="file-input" name="file" type="file" class="sr-only" required>
                                </label>
                                <p class="pl-1">or drag and drop</p>
                            </div>
                            <p class="text-xs text-blue-600">PDF, DOC, PPT, Images up to 50MB</p>
                        </div>
                    </div>
                    <div id="file-info" class="mt-2 hidden">
                        <div class="flex items-center justify-between bg-blue-100 border border-blue-200 rounded-md p-3">
                            <div class="flex items-center">
                                <svg class="h-5 w-5 text-blue-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                                <span id="file-name" class="text-sm text-blue-800"></span>
                            </div>
                            <button type="button" id="remove-file" class="text-red-500 hover:text-red-700">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-blue-800 dark:text-gray-300 mb-2">
                        Description (Optional)
                    </label>
                    <textarea id="description" name="description" rows="3" class="w-full border border-blue-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 text-blue-900 dark:text-gray-200 placeholder-blue-500 dark:placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Add a description for this file..."></textarea>
                </div>

                <!-- Upload Button -->
                <div>
                    <button type="submit" id="upload-btn" class="w-full bg-blue-600 text-white py-3 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-150 ease-in-out disabled:opacity-50 disabled:cursor-not-allowed">
                        <span id="btn-text">Upload to Google Drive</span>
                        <span id="btn-loading" class="hidden">
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Uploading...
                        </span>
                    </button>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <!-- Uploaded Documents Section -->
        <?php if($driveConnected && $uploadedResources->count() > 0): ?>
        <div class="mt-8 bg-white border border-gray-200 rounded-lg shadow-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold resource-title">
                    <i class="fas fa-file-alt mr-2 text-blue-600"></i>
                    My Uploaded Documents
                </h2>
                <p class="text-sm resource-subtitle mt-1"><?php echo e($uploadedResources->count()); ?> document(s) uploaded</p>
            </div>
            
            <div class="divide-y divide-gray-200">
                <?php $__currentLoopData = $uploadedResources; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $resource): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="px-6 py-4 hover:bg-gray-50 transition-colors duration-200">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <div class="flex items-center space-x-3">
                                <!-- File Type Icon -->
                                <div class="flex-shrink-0">
                                    <?php
                                        $fileType = strtolower($resource->file_type ?? '');
                                        $iconClass = 'fas fa-file text-gray-500';
                                        $bgClass = 'bg-gray-100';
                                        
                                        if (in_array($fileType, ['pdf'])) {
                                            $iconClass = 'fas fa-file-pdf text-red-500';
                                            $bgClass = 'bg-red-100';
                                        } elseif (in_array($fileType, ['doc', 'docx'])) {
                                            $iconClass = 'fas fa-file-word text-blue-500';
                                            $bgClass = 'bg-blue-100';
                                        } elseif (in_array($fileType, ['ppt', 'pptx'])) {
                                            $iconClass = 'fas fa-file-powerpoint text-orange-500';
                                            $bgClass = 'bg-orange-100';
                                        } elseif (in_array($fileType, ['xls', 'xlsx'])) {
                                            $iconClass = 'fas fa-file-excel text-green-500';
                                            $bgClass = 'bg-green-100';
                                        } elseif (in_array($fileType, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                                            $iconClass = 'fas fa-image text-purple-500';
                                            $bgClass = 'bg-purple-100';
                                        } elseif (in_array($fileType, ['zip', 'rar', '7z'])) {
                                            $iconClass = 'fas fa-file-archive text-yellow-500';
                                            $bgClass = 'bg-yellow-100';
                                        }
                                    ?>
                                    <div class="w-10 h-10 <?php echo e($bgClass); ?> rounded-lg flex items-center justify-center">
                                        <i class="<?php echo e($iconClass); ?>"></i>
                                    </div>
                                </div>
                                
                                <!-- File Info -->
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-sm font-medium text-gray-900 truncate">
                                        <?php echo e($resource->title); ?>

                                    </h3>
                                    <?php if($resource->description): ?>
                                    <p class="text-sm text-gray-500 mt-1 line-clamp-2">
                                        <?php echo e($resource->description); ?>

                                    </p>
                                    <?php endif; ?>
                                    <div class="flex items-center space-x-4 mt-2 text-xs text-gray-400">
                                        <span>
                                            <i class="fas fa-clock mr-1"></i>
                                            <?php echo e($resource->created_at->diffForHumans()); ?>

                                        </span>
                                        <?php if($resource->file_size): ?>
                                        <span>
                                            <i class="fas fa-hdd mr-1"></i>
                                            <?php echo e(number_format($resource->file_size / 1024 / 1024, 2)); ?> MB
                                        </span>
                                        <?php endif; ?>
                                        <?php if($resource->course): ?>
                                        <span>
                                            <i class="fas fa-graduation-cap mr-1"></i>
                                            <?php echo e($resource->course->course_code); ?>

                                        </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Action Button -->
                        <div class="flex-shrink-0 ml-4">
                            <?php if($resource->google_drive_id): ?>
                            <a href="https://drive.google.com/file/d/<?php echo e($resource->google_drive_id); ?>/view" 
                               target="_blank"
                               class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700 transition-colors duration-200">
                                <i class="fas fa-external-link-alt mr-1.5"></i>
                                View in Drive
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <?php elseif($driveConnected && $uploadedResources->count() === 0): ?>
        <div class="mt-8 bg-gray-50 border border-gray-200 rounded-lg p-6 text-center">
            <div class="text-gray-400 mb-3">
                <i class="fas fa-file-alt text-4xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No documents uploaded yet</h3>
            <p class="text-gray-500">Start by uploading your first document using the form above.</p>
        </div>
        <?php endif; ?>

        </div>
    </div>>

<!-- Success/Error Modal -->
<div id="result-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
        <div id="result-content">
            <!-- Content will be inserted here -->
        </div>
        <div class="mt-4">
            <button id="close-modal" class="w-full bg-gray-500 text-white py-2 px-4 rounded-md hover:bg-gray-600 transition duration-150">
                Close
            </button>
        </div>
    </div>
</div>

    <?php if($driveConnected): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('file-input');
    const fileInfo = document.getElementById('file-info');
    const fileName = document.getElementById('file-name');
    const removeFileBtn = document.getElementById('remove-file');
    const uploadForm = document.getElementById('uploadForm');
    const uploadBtn = document.getElementById('upload-btn');
    const btnText = document.getElementById('btn-text');
    const btnLoading = document.getElementById('btn-loading');
    const modal = document.getElementById('result-modal');
    const resultContent = document.getElementById('result-content');
    const closeModal = document.getElementById('close-modal');

    // File input handling
    fileInput.addEventListener('change', handleFileSelect);
    removeFileBtn.addEventListener('click', clearFile);

    // Form submission
    uploadForm.addEventListener('submit', handleUpload);

    // Modal handling
    closeModal.addEventListener('click', () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    });

    function handleFileSelect(e) {
        const file = e.target.files[0];
        if (file) {
            fileName.textContent = `${file.name} (${formatFileSize(file.size)})`;
            fileInfo.classList.remove('hidden');
        }
    }

    function clearFile() {
        fileInput.value = '';
        fileInfo.classList.add('hidden');
    }

    function handleUpload(e) {
        e.preventDefault();
        
        const formData = new FormData(uploadForm);
        
        // Disable button and show loading
        uploadBtn.disabled = true;
        btnText.classList.add('hidden');
        btnLoading.classList.remove('hidden');

        fetch('/drive/upload', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
            }
        })
        .then(response => {
            if (!response.ok) {
                return response.text().then(text => {
                    console.error('Server response (not ok):', text);
                    try {
                        const data = JSON.parse(text);
                        throw new Error(data.error || 'Upload failed');
                    } catch (e) {
                        throw new Error('Server returned HTML error page: ' + text.substring(0, 200));
                    }
                });
            }
            return response.text().then(text => {
                console.log('Server response (ok):', text);
                try {
                    return JSON.parse(text);
                } catch (e) {
                    throw new Error('Server returned non-JSON response: ' + text.substring(0, 200));
                }
            });
        })
        .then(data => {
            showResult(data);
            if (data.success) {
                uploadForm.reset();
                clearFile();
            }
        })
        .catch(error => {
            console.error('Upload error:', error);
            showResult({
                success: false,
                error: error.message || 'Upload failed. Please try again.'
            });
        })
        .finally(() => {
            // Re-enable button
            uploadBtn.disabled = false;
            btnText.classList.remove('hidden');
            btnLoading.classList.add('hidden');
        });
    }

    function showResult(data) {
        if (data.success) {
            resultContent.innerHTML = `
                <div class="text-center">
                    <svg class="mx-auto h-12 w-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <h3 class="mt-2 text-lg font-medium text-gray-900">Upload Successful!</h3>
                    <p class="mt-1 text-sm text-gray-500">Your file has been uploaded to Google Drive successfully.</p>
                    ${data.webViewLink ? `<a href="${data.webViewLink}" target="_blank" class="mt-2 inline-flex items-center text-blue-600 hover:text-blue-800 text-sm">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        View in Google Drive
                    </a>` : ''}
                </div>
            `;
        } else {
            let errorMessage = data.error || 'An unexpected error occurred.';
            let actionRequired = data.action_required ? `<br><strong>Action:</strong> ${data.action_required}` : '';
            
            resultContent.innerHTML = `
                <div class="text-center">
                    <svg class="mx-auto h-12 w-12 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <h3 class="mt-2 text-lg font-medium text-gray-900">Upload Failed</h3>
                    <p class="mt-1 text-sm text-gray-500">${errorMessage}${actionRequired}</p>
                    ${data.action_required && data.action_required.includes('/auth/google') ? 
                        `<a href="/auth/google" class="mt-3 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Connect Google Drive
                        </a>` : ''
                    }
                </div>
            `;
        }
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
});
</script>
<?php endif; ?>

        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12 mt-16" id="footer">
        <div class="container mx-auto px-4 lg:px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- About Section -->
                <div class="space-y-4">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-graduation-cap text-blue-400 text-2xl"></i>
                        <h3 class="text-xl font-bold">Academic Hub</h3>
                    </div>
                    <p class="text-gray-300 leading-relaxed">
                        Revolutionizing university education through innovative technology solutions for students, faculty, and administrators.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-blue-400 transition-colors">
                            <i class="fab fa-facebook-f text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-blue-400 transition-colors">
                            <i class="fab fa-twitter text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-blue-400 transition-colors">
                            <i class="fab fa-linkedin-in text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-blue-400 transition-colors">
                            <i class="fab fa-instagram text-xl"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="space-y-4">
                    <h4 class="text-lg font-semibold text-white">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="<?php echo e(route('dashboard')); ?>" class="text-gray-300 hover:text-white transition-colors">Dashboard</a></li>
                        <li><a href="<?php echo e(route('courses.my-courses')); ?>" class="text-gray-300 hover:text-white transition-colors">My Courses</a></li>
                        <li><a href="<?php echo e(route('grades.index')); ?>" class="text-gray-300 hover:text-white transition-colors">Grades</a></li>
                        <li><a href="<?php echo e(route('resources.index')); ?>" class="text-gray-300 hover:text-white transition-colors">Resources</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors">Help & Support</a></li>
                    </ul>
                </div>

                <!-- Services -->
                <div class="space-y-4">
                    <h4 class="text-lg font-semibold text-white">Services</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors">Faculty Reviews</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors">CGPA Calculator</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors">Course Resources</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors">Academic Calendar</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors">Study Groups</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div class="space-y-4">
                    <h4 class="text-lg font-semibold text-white">Contact</h4>
                    <div class="space-y-2 text-gray-300">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-envelope text-blue-400"></i>
                            <span>support@academichub.edu</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-phone text-blue-400"></i>
                            <span>+880-XXXX-XXXX</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-map-marker-alt text-blue-400"></i>
                            <span>Dhaka, Bangladesh</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="border-t border-gray-700 mt-8 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-400 text-sm">© 2025 Academic Hub. All rights reserved.</p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors">Privacy Policy</a>
                    <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors">Terms of Service</a>
                    <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors">Cookie Policy</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Sidebar functionality
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('open');
        }

        function toggleSidebarSize() {
            const sidebar = document.getElementById('sidebar');
            const toggleIcon = document.getElementById('toggleIcon');
            const footer = document.getElementById('footer');
            const isMinimized = sidebar.classList.contains('minimized');
            
            if (isMinimized) {
                sidebar.classList.remove('minimized');
                toggleIcon.classList.remove('fa-chevron-right');
                toggleIcon.classList.add('fa-chevron-left');
                if (window.innerWidth >= 1024) {
                    footer.style.marginLeft = '300px';
                }
            } else {
                sidebar.classList.add('minimized');
                toggleIcon.classList.remove('fa-chevron-left');
                toggleIcon.classList.add('fa-chevron-right');
                if (window.innerWidth >= 1024) {
                    footer.style.marginLeft = '80px';
                }
            }
        }

        // Mobile menu functionality
        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobile-menu');
            const menuIcon = document.getElementById('mobile-menu-icon');
            
            if (mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.remove('hidden');
                menuIcon.classList.remove('fa-bars');
                menuIcon.classList.add('fa-times');
            } else {
                mobileMenu.classList.add('hidden');
                menuIcon.classList.remove('fa-times');
                menuIcon.classList.add('fa-bars');
            }
        }

        // Dark mode functionality
        function toggleNightMode() {
            const body = document.body;
            const html = document.documentElement;
            const slider = document.getElementById('nightModeSlider');
            
            body.classList.toggle('dark');
            html.classList.toggle('dark');
            
            // Animate the toggle slider
            if (body.classList.contains('dark')) {
                slider.style.transform = 'translateX(1.25rem)';
            } else {
                slider.style.transform = 'translateX(0.125rem)';
            }
            
            // Save preference
            const isDark = body.classList.contains('dark');
            localStorage.setItem('nightMode', isDark);
        }

        function toggleMobileNightMode() {
            const body = document.body;
            const html = document.documentElement;
            const mobileToggle = document.getElementById('mobileNightModeToggle');
            
            body.classList.toggle('dark');
            html.classList.toggle('dark');
            
            // Update mobile toggle appearance
            if (body.classList.contains('dark')) {
                mobileToggle.classList.add('active');
            } else {
                mobileToggle.classList.remove('active');
            }
            
            // Save preference
            const isDark = body.classList.contains('dark');
            localStorage.setItem('nightMode', isDark);
        }

        // Load dark mode preference
        document.addEventListener('DOMContentLoaded', function() {
            // Force light mode by default - clear any existing dark mode
            const body = document.body;
            const html = document.documentElement;
            const slider = document.getElementById('nightModeSlider');
            
            // Initialize from localStorage
            const nightMode = localStorage.getItem('nightMode');
            if (nightMode === 'true') {
                body.classList.add('dark');
                html.classList.add('dark');
                if (slider) {
                    slider.style.transform = 'translateX(1.25rem)';
                }
            } else {
                body.classList.remove('dark');
                html.classList.remove('dark');
                if (slider) {
                    slider.style.transform = 'translateX(0.125rem)';
                }
            }

            // Add active state to current page links
            const currentPath = window.location.pathname;
            document.querySelectorAll('.sidebar-item').forEach(item => {
                if (item.getAttribute('href') === currentPath) {
                    item.classList.add('active');
                }
            });
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileMenuButton = event.target.closest('button[onclick="toggleMobileMenu()"]');
            
            if (!mobileMenu.contains(event.target) && !mobileMenuButton) {
                mobileMenu.classList.add('hidden');
                const menuIcon = document.getElementById('mobile-menu-icon');
                menuIcon.classList.remove('fa-times');
                menuIcon.classList.add('fa-bars');
            }
        });

        // Responsive sidebar handling
        window.addEventListener('resize', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            const footer = document.getElementById('footer');
            
            if (window.innerWidth >= 1024) {
                // Desktop - adjust footer margin based on sidebar state
                if (sidebar.classList.contains('minimized')) {
                    footer.style.marginLeft = '80px';
                } else {
                    footer.style.marginLeft = '300px';
                }
            } else {
                // Mobile - reset footer margin
                footer.style.marginLeft = '0';
            }
        });

        // Initialize footer margin on page load
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const footer = document.getElementById('footer');
            
            if (window.innerWidth >= 1024) {
                if (sidebar.classList.contains('minimized')) {
                    footer.style.marginLeft = '80px';
                } else {
                    footer.style.marginLeft = '300px';
                }
            }
        });
    </script>

</body>
</html>
<?php /**PATH E:\student-hub\resources\views/resources/index.blade.php ENDPATH**/ ?>