<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        /* Dark mode styles */
        .dark {
            background-color: #0f172a !important;
            color: #f1f5f9 !important;
        }
        .dark .sidebar-bg {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%) !important;
        }
        .dark .bg-white {
            background-color: #1e293b !important;
            border-color: #374151 !important;
        }
        .dark .bg-gray-50 {
            background-color: #111827 !important;
        }
        .dark .bg-gray-100 {
            background-color: #1f2937 !important;
        }
        .dark .bg-gray-200 {
            background-color: #374151 !important;
        }
        .dark .bg-gray-900 {
            background-color: #000000 !important;
        }
        .dark .text-gray-900 {
            color: #f1f5f9 !important;
        }
        .dark .text-gray-800 {
            color: #f1f5f9 !important;
        }
        .dark .text-gray-700 {
            color: #e2e8f0 !important;
        }
        .dark .text-gray-600 {
            color: #cbd5e1 !important;
        }
        
        /* Rating stars */
        .star-rating {
            display: inline-flex;
            gap: 2px;
        }
        .star {
            font-size: 1.25rem;
            color: #d1d5db;
            cursor: pointer;
            transition: color 0.2s;
        }
        .star.active {
            color: #fbbf24;
        }
        .star:hover {
            color: #fbbf24;
        }
        
        /* Footer margin utilities */
        .footer-margin {
            margin-left: 0;
            transition: margin-left 0.3s ease;
        }
        
        .footer-margin.sidebar-expanded {
            margin-left: 16rem;
        }
        
        .footer-margin.sidebar-minimized {
            margin-left: 4rem;
        }
        
        /* Mobile footer adjustment */
        @media (max-width: 1024px) {
            .footer-margin {
                margin-left: 0 !important;
            }
            
            .footer-margin.sidebar-expanded,
            .footer-margin.sidebar-minimized {
                margin-left: 0 !important;
            }
        }
        
        /* Form animations */
        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .scale-in {
            animation: scaleIn 0.3s ease-out;
        }
        
        @keyframes scaleIn {
            from { transform: scale(0.95); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
    </style>
</head>
<body class="bg-gray-50 font-sans min-h-screen">

    <!-- Mobile Sidebar Overlay -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden lg:hidden"></div>

    <!-- Sidebar -->
    <div id="sidebar" class="fixed top-0 left-0 h-full bg-white sidebar-bg z-50 transition-all duration-300 ease-in-out w-64 lg:w-64 -translate-x-full lg:translate-x-0 shadow-xl">
        <!-- Sidebar Header -->
        <div class="flex items-center justify-between p-6 border-b">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-graduation-cap text-white text-lg"></i>
                </div>
                <div class="hidden lg:block">
                    <h1 class="text-xl font-bold text-gray-800">Academic Hub</h1>
                    <p class="text-sm text-gray-500">Student Portal</p>
                </div>
            </div>
            <button id="toggleButton" class="lg:block text-gray-500 hover:text-blue-600 transition-colors">
                <i id="toggleIcon" class="fas fa-chevron-left text-lg"></i>
            </button>
        </div>

        <!-- Navigation Menu -->
        <nav class="p-4 space-y-2">
            <a href="/dashboard" class="sidebar-item flex items-center space-x-3 p-3 text-gray-700 hover:text-blue-600">
                <i class="fas fa-home w-5"></i>
                <span class="hidden lg:block">Dashboard</span>
            </a>
            <a href="/grades" class="sidebar-item flex items-center space-x-3 p-3 text-gray-700 hover:text-blue-600">
                <i class="fas fa-chart-line w-5"></i>
                <span class="hidden lg:block">CGPA Tracker</span>
            </a>
            <a href="/my-courses" class="sidebar-item flex items-center space-x-3 p-3 text-gray-700 hover:text-blue-600">
                <i class="fas fa-book w-5"></i>
                <span class="hidden lg:block">My Courses</span>
            </a>
            <a href="/faculty-reviews" class="sidebar-item active flex items-center space-x-3 p-3 text-gray-700 hover:text-blue-600">
                <i class="fas fa-star w-5"></i>
                <span class="hidden lg:block">Faculty Reviews</span>
            </a>
            <a href="/resource-hub" class="sidebar-item flex items-center space-x-3 p-3 text-gray-700 hover:text-blue-600">
                <i class="fas fa-folder w-5"></i>
                <span class="hidden lg:block">Resource Hub</span>
            </a>
            <a href="/settings" class="sidebar-item flex items-center space-x-3 p-3 text-gray-700 hover:text-blue-600">
                <i class="fas fa-cog w-5"></i>
                <span class="hidden lg:block">Settings</span>
            </a>
        </nav>

        <!-- Dark Mode Toggle -->
        <div class="absolute bottom-4 left-4 right-4">
            <div class="flex items-center justify-between p-3 bg-gray-100 rounded-lg">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-moon text-gray-600"></i>
                    <span class="hidden lg:block text-sm text-gray-600">Dark Mode</span>
                </div>
                <div class="toggle-switch" id="darkModeToggle">
                    <div class="toggle-slider"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div id="mainContent" class="lg:ml-64 transition-all duration-300 ease-in-out min-h-screen sidebar-expanded">
        <!-- Top Navigation -->
        <header class="bg-white shadow-sm border-b sticky top-0 z-30">
            <div class="flex items-center justify-between px-6 py-4">
                <div class="flex items-center space-x-4">
                    <button id="mobileMenuButton" class="lg:hidden text-gray-600 hover:text-blue-600">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Faculty Reviews</h1>
                        <p class="text-gray-600">Rate and review your instructors</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="hidden md:block text-right">
                        <p class="text-sm font-medium text-gray-900">Abu Tahim Habiby</p>
                        <p class="text-xs text-gray-500">Student ID: 221-15-4750</p>
                    </div>
                    <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-white"></i>
                    </div>
                </div>
            </div>
        </header>

        <div class="p-6">
            <!-- Step-by-Step Review Process -->
            <div class="max-w-4xl mx-auto">
                <!-- Progress Indicator -->
                <div class="mb-8">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div id="step1-indicator" class="flex items-center space-x-2">
                                <div class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-semibold">1</div>
                                <span class="text-blue-600 font-medium">Select Semester</span>
                            </div>
                            <div class="w-16 h-0.5 bg-gray-300"></div>
                            <div id="step2-indicator" class="flex items-center space-x-2">
                                <div class="w-8 h-8 bg-gray-300 text-gray-500 rounded-full flex items-center justify-center font-semibold">2</div>
                                <span class="text-gray-500 font-medium">Select Course</span>
                            </div>
                            <div class="w-16 h-0.5 bg-gray-300"></div>
                            <div id="step3-indicator" class="flex items-center space-x-2">
                                <div class="w-8 h-8 bg-gray-300 text-gray-500 rounded-full flex items-center justify-center font-semibold">3</div>
                                <span class="text-gray-500 font-medium">Rate Faculty</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 1: Semester Selection -->
                <div id="step1" class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-calendar-alt text-blue-600 mr-3"></i>
                        Step 1: Select Semester
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Select Level</label>
                            <select id="levelSelect" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Choose Level</option>
                                <option value="1">Level 1</option>
                                <option value="2">Level 2</option>
                                <option value="3">Level 3</option>
                                <option value="4">Level 4</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Select Term</label>
                            <select id="termSelect" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" disabled>
                                <option value="">Choose Term</option>
                                <option value="1">Term 1 (Spring)</option>
                                <option value="2">Term 2 (Summer)</option>
                                <option value="3">Term 3 (Fall)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Course Selection -->
                <div id="step2" class="bg-white rounded-xl shadow-lg p-6 mb-6 hidden">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-book text-blue-600 mr-3"></i>
                        Step 2: Select Course
                    </h2>
                    
                    <div id="coursesContainer">
                        <div class="text-center py-8">
                            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"></div>
                            <p class="text-gray-500 mt-2">Loading courses...</p>
                        </div>
                    </div>
                </div>

                <!-- Step 3: Faculty Review Form -->
                <div id="step3" class="bg-white rounded-xl shadow-lg p-6 mb-6 hidden">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-star text-blue-600 mr-3"></i>
                        Step 3: Rate Faculty
                    </h2>
                    
                    <!-- Faculty Information -->
                    <div id="facultyInfo" class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg p-6 mb-6">
                        <!-- Faculty details will be loaded here -->
                    </div>

                    <!-- Review Form -->
                    <form id="reviewForm">
                        <input type="hidden" id="facultyId" name="faculty_id">
                        <input type="hidden" id="courseId" name="course_id">
                        
                        <!-- Rating Categories -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Overall Rating</label>
                                    <div class="star-rating" data-rating="overall_rating">
                                        <span class="star" data-value="1">★</span>
                                        <span class="star" data-value="2">★</span>
                                        <span class="star" data-value="3">★</span>
                                        <span class="star" data-value="4">★</span>
                                        <span class="star" data-value="5">★</span>
                                    </div>
                                    <input type="hidden" name="overall_rating" id="overall_rating">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Teaching Quality</label>
                                    <div class="star-rating" data-rating="teaching_quality">
                                        <span class="star" data-value="1">★</span>
                                        <span class="star" data-value="2">★</span>
                                        <span class="star" data-value="3">★</span>
                                        <span class="star" data-value="4">★</span>
                                        <span class="star" data-value="5">★</span>
                                    </div>
                                    <input type="hidden" name="teaching_quality" id="teaching_quality">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Communication</label>
                                    <div class="star-rating" data-rating="communication">
                                        <span class="star" data-value="1">★</span>
                                        <span class="star" data-value="2">★</span>
                                        <span class="star" data-value="3">★</span>
                                        <span class="star" data-value="4">★</span>
                                        <span class="star" data-value="5">★</span>
                                    </div>
                                    <input type="hidden" name="communication" id="communication">
                                </div>
                            </div>
                            
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Course Organization</label>
                                    <div class="star-rating" data-rating="course_organization">
                                        <span class="star" data-value="1">★</span>
                                        <span class="star" data-value="2">★</span>
                                        <span class="star" data-value="3">★</span>
                                        <span class="star" data-value="4">★</span>
                                        <span class="star" data-value="5">★</span>
                                    </div>
                                    <input type="hidden" name="course_organization" id="course_organization">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Helpfulness</label>
                                    <div class="star-rating" data-rating="helpfulness">
                                        <span class="star" data-value="1">★</span>
                                        <span class="star" data-value="2">★</span>
                                        <span class="star" data-value="3">★</span>
                                        <span class="star" data-value="4">★</span>
                                        <span class="star" data-value="5">★</span>
                                    </div>
                                    <input type="hidden" name="helpfulness" id="helpfulness">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Fairness</label>
                                    <div class="star-rating" data-rating="fairness">
                                        <span class="star" data-value="1">★</span>
                                        <span class="star" data-value="2">★</span>
                                        <span class="star" data-value="3">★</span>
                                        <span class="star" data-value="4">★</span>
                                        <span class="star" data-value="5">★</span>
                                    </div>
                                    <input type="hidden" name="fairness" id="fairness">
                                </div>
                            </div>
                        </div>

                        <!-- Written Review -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Written Review (Optional)</label>
                            <textarea name="review_text" rows="4" 
                                      class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                      placeholder="Share your experience with this faculty member..."></textarea>
                        </div>

                        <!-- Anonymous Option -->
                        <div class="mb-6">
                            <label class="flex items-center">
                                <input type="checkbox" name="anonymous" value="1" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-700">Submit this review anonymously</span>
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end space-x-4">
                            <button type="button" id="resetForm" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                                Reset Form
                            </button>
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                Submit Review
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Success Message -->
                <div id="successMessage" class="bg-green-50 border border-green-200 rounded-lg p-6 hidden">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-600 text-2xl mr-3"></i>
                        <div>
                            <h3 class="text-lg font-semibold text-green-800">Review Submitted Successfully!</h3>
                            <p class="text-green-700">Thank you for your feedback. Your review helps other students make informed decisions.</p>
                        </div>
                    </div>
                    <button id="startOver" class="mt-4 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                        Submit Another Review
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12 mt-16 footer-margin" id="footer">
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
                    <h3 class="text-lg font-semibold text-white">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="/" class="text-gray-300 hover:text-blue-400 transition-colors">Home</a></li>
                        <li><a href="/dashboard" class="text-gray-300 hover:text-blue-400 transition-colors">Dashboard</a></li>
                        <li><a href="/cgpa-tracker" class="text-gray-300 hover:text-blue-400 transition-colors">CGPA Tracker</a></li>
                        <li><a href="/my-courses" class="text-gray-300 hover:text-blue-400 transition-colors">My Courses</a></li>
                        <li><a href="/faculty-reviews" class="text-gray-300 hover:text-blue-400 transition-colors">Faculty Reviews</a></li>
                        <li><a href="/resource-hub" class="text-gray-300 hover:text-blue-400 transition-colors">Resources</a></li>
                    </ul>
                </div>

                <!-- Features -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-white">Features</h3>
                    <ul class="space-y-2">
                        <li class="text-gray-300 flex items-center">
                            <i class="fas fa-chart-line text-blue-400 mr-2"></i>
                            Course Management
                        </li>
                        <li class="text-gray-300 flex items-center">
                            <i class="fas fa-calculator text-blue-400 mr-2"></i>
                            CGPA Tracking & Analytics
                        </li>
                        <li class="text-gray-300 flex items-center">
                            <i class="fas fa-star text-blue-400 mr-2"></i>
                            Faculty Reviews
                        </li>
                        <li class="text-gray-300 flex items-center">
                            <i class="fas fa-users text-blue-400 mr-2"></i>
                            Academic Progress Monitoring
                        </li>
                        <li class="text-gray-300 flex items-center">
                            <i class="fas fa-tachometer-alt text-blue-400 mr-2"></i>
                            Student Dashboard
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
        
        // CSRF Token setup
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Mobile menu toggle
        document.getElementById('mobileMenuButton').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        });

        // Sidebar overlay click
        document.getElementById('sidebar-overlay').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });

        // Desktop sidebar toggle
        document.getElementById('toggleButton').addEventListener('click', function() {
            toggleSidebarSize();
        });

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
            
            localStorage.setItem('sidebarMinimized', isMinimized);
        }

        // Dark mode toggle
        document.getElementById('darkModeToggle').addEventListener('click', function() {
            this.classList.toggle('active');
            document.body.classList.toggle('dark');
            localStorage.setItem('darkMode', document.body.classList.contains('dark'));
        });

        // Initialize from localStorage
        document.addEventListener('DOMContentLoaded', function() {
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
            
            // Initialize dark mode
            const darkMode = localStorage.getItem('darkMode');
            if (darkMode === 'true') {
                document.body.classList.add('dark');
                document.getElementById('darkModeToggle').classList.add('active');
            }
        });

        // Faculty Review Functionality

        // Step 1: Level and Term selection
        document.getElementById('levelSelect').addEventListener('change', function() {
            const termSelect = document.getElementById('termSelect');
            if (this.value) {
                termSelect.disabled = false;
                updateStepIndicator(1);
            } else {
                termSelect.disabled = true;
                termSelect.value = '';
                hideStep(2);
                hideStep(3);
                updateStepIndicator(1, false);
            }
        });

        document.getElementById('termSelect').addEventListener('change', function() {
            if (this.value) {
                loadCourses();
                updateStepIndicator(2);
            } else {
                hideStep(2);
                hideStep(3);
                updateStepIndicator(2, false);
            }
        });

        // Load courses based on selected semester
        async function loadCourses() {
            const level = document.getElementById('levelSelect').value;
            const term = document.getElementById('termSelect').value;
            
            if (!level || !term) return;

            showStep(2);
            
            try {
                const response = await fetch(`/faculty-reviews/courses?level=${level}&term=${term}`, {
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                });
                
                const data = await response.json();
                
                if (data.courses && data.courses.length > 0) {
                    displayCourses(data.courses);
                } else {
                    displayNoCourses();
                }
            } catch (error) {
                console.error('Error loading courses:', error);
                displayErrorMessage('Failed to load courses. Please try again.');
            }
        }

        // Display courses
        function displayCourses(courses) {
            const container = document.getElementById('coursesContainer');
            
            const coursesHTML = courses.map(course => `
                <div class="course-card bg-gray-50 border border-gray-200 rounded-lg p-4 hover:bg-blue-50 hover:border-blue-300 cursor-pointer transition-colors"
                     data-course-id="${course.id}" data-course-code="${course.code}" data-course-title="${course.title}">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="font-semibold text-gray-900">${course.code}</h3>
                            <p class="text-gray-600">${course.title}</p>
                        </div>
                        <div class="text-right">
                            <span class="text-sm text-gray-500">${course.credits} Credits</span>
                        </div>
                    </div>
                </div>
            `).join('');
            
            container.innerHTML = `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    ${coursesHTML}
                </div>
            `;
            
            // Add click event listeners to course cards
            document.querySelectorAll('.course-card').forEach(card => {
                card.addEventListener('click', function() {
                    // Remove active class from all cards
                    document.querySelectorAll('.course-card').forEach(c => c.classList.remove('bg-blue-100', 'border-blue-500'));
                    
                    // Add active class to clicked card
                    this.classList.add('bg-blue-100', 'border-blue-500');
                    
                    // Load faculty for this course
                    loadFaculty(this.dataset.courseId, this.dataset.courseCode, this.dataset.courseTitle);
                });
            });
        }

        // Display no courses message
        function displayNoCourses() {
            const container = document.getElementById('coursesContainer');
            container.innerHTML = `
                <div class="text-center py-8">
                    <i class="fas fa-book text-gray-400 text-4xl mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No Courses Found</h3>
                    <p class="text-gray-500">No courses are available for the selected semester.</p>
                </div>
            `;
        }

        // Load faculty for selected course
        async function loadFaculty(courseId, courseCode, courseTitle) {
            try {
                const response = await fetch(`/faculty-reviews/faculty?course_id=${courseId}`, {
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                });
                
                const data = await response.json();
                
                if (data.faculty) {
                    displayFacultyReviewForm(data.faculty, courseId, courseCode, courseTitle);
                    showStep(3);
                    updateStepIndicator(3);
                } else {
                    displayErrorMessage('No faculty assigned to this course.');
                }
            } catch (error) {
                console.error('Error loading faculty:', error);
                displayErrorMessage('Failed to load faculty information. Please try again.');
            }
        }

        // Display faculty review form
        function displayFacultyReviewForm(faculty, courseId, courseCode, courseTitle) {
            const facultyInfo = document.getElementById('facultyInfo');
            
            facultyInfo.innerHTML = `
                <div class="flex items-center space-x-4">
                    <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-white text-2xl"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-xl font-semibold text-gray-900">${faculty.user.name}</h3>
                        <p class="text-gray-600">${faculty.designation || 'Faculty Member'}</p>
                        <p class="text-sm text-gray-500">${faculty.department.name} Department</p>
                        <p class="text-sm text-blue-600 font-medium">${courseCode} - ${courseTitle}</p>
                    </div>
                    <div class="text-right">
                        <div class="flex items-center text-yellow-500">
                            <i class="fas fa-star mr-1"></i>
                            <span class="text-gray-900 font-semibold">${faculty.average_rating || '0.0'}</span>
                        </div>
                        <p class="text-xs text-gray-500">${faculty.total_reviews || 0} reviews</p>
                    </div>
                </div>
            `;
            
            // Set hidden form values
            document.getElementById('facultyId').value = faculty.id;
            document.getElementById('courseId').value = courseId;
        }

        // Star rating functionality
        document.querySelectorAll('.star-rating').forEach(rating => {
            const stars = rating.querySelectorAll('.star');
            const hiddenInput = document.getElementById(rating.dataset.rating);
            
            stars.forEach((star, index) => {
                star.addEventListener('click', function() {
                    const value = parseInt(this.dataset.value);
                    hiddenInput.value = value;
                    
                    // Update visual stars
                    stars.forEach((s, i) => {
                        if (i < value) {
                            s.classList.add('active');
                        } else {
                            s.classList.remove('active');
                        }
                    });
                });
                
                star.addEventListener('mouseenter', function() {
                    const value = parseInt(this.dataset.value);
                    stars.forEach((s, i) => {
                        if (i < value) {
                            s.style.color = '#fbbf24';
                        } else {
                            s.style.color = '#d1d5db';
                        }
                    });
                });
            });
            
            rating.addEventListener('mouseleave', function() {
                const currentValue = parseInt(hiddenInput.value) || 0;
                stars.forEach((s, i) => {
                    if (i < currentValue) {
                        s.style.color = '#fbbf24';
                    } else {
                        s.style.color = '#d1d5db';
                    }
                });
            });
        });

        // Review form submission
        document.getElementById('reviewForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Validate required ratings
            const requiredRatings = ['overall_rating', 'teaching_quality', 'communication', 'course_organization', 'helpfulness', 'fairness'];
            let isValid = true;
            
            for (const rating of requiredRatings) {
                if (!document.getElementById(rating).value) {
                    isValid = false;
                    break;
                }
            }
            
            if (!isValid) {
                alert('Please provide ratings for all categories.');
                return;
            }
            
            const formData = new FormData(this);
            
            try {
                const response = await fetch('/faculty-reviews/submit', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    showSuccessMessage();
                } else {
                    alert(data.error || 'Failed to submit review. Please try again.');
                }
            } catch (error) {
                console.error('Error submitting review:', error);
                alert('Failed to submit review. Please try again.');
            }
        });

        // Reset form
        document.getElementById('resetForm').addEventListener('click', function() {
            document.getElementById('reviewForm').reset();
            
            // Reset star ratings
            document.querySelectorAll('.star-rating').forEach(rating => {
                rating.querySelectorAll('.star').forEach(star => {
                    star.classList.remove('active');
                    star.style.color = '#d1d5db';
                });
                document.getElementById(rating.dataset.rating).value = '';
            });
        });

        // Start over
        document.getElementById('startOver').addEventListener('click', function() {
            resetAllSteps();
        });

        // Utility functions
        function showStep(stepNumber) {
            const step = document.getElementById(`step${stepNumber}`);
            if (step) {
                step.classList.remove('hidden');
                step.classList.add('fade-in');
            }
        }

        function hideStep(stepNumber) {
            const step = document.getElementById(`step${stepNumber}`);
            if (step) {
                step.classList.add('hidden');
                step.classList.remove('fade-in');
            }
        }

        function updateStepIndicator(stepNumber, active = true) {
            for (let i = 1; i <= 3; i++) {
                const indicator = document.getElementById(`step${i}-indicator`);
                const circle = indicator.querySelector('div');
                const text = indicator.querySelector('span');
                
                if (i <= stepNumber && active) {
                    circle.classList.remove('bg-gray-300', 'text-gray-500');
                    circle.classList.add('bg-blue-600', 'text-white');
                    text.classList.remove('text-gray-500');
                    text.classList.add('text-blue-600');
                } else {
                    circle.classList.remove('bg-blue-600', 'text-white');
                    circle.classList.add('bg-gray-300', 'text-gray-500');
                    text.classList.remove('text-blue-600');
                    text.classList.add('text-gray-500');
                }
            }
        }

        function showSuccessMessage() {
            hideStep(1);
            hideStep(2);
            hideStep(3);
            document.getElementById('successMessage').classList.remove('hidden');
            document.getElementById('successMessage').classList.add('scale-in');
        }

        function resetAllSteps() {
            // Reset form
            document.getElementById('levelSelect').value = '';
            document.getElementById('termSelect').value = '';
            document.getElementById('termSelect').disabled = true;
            document.getElementById('reviewForm').reset();
            
            // Reset star ratings
            document.querySelectorAll('.star-rating').forEach(rating => {
                rating.querySelectorAll('.star').forEach(star => {
                    star.classList.remove('active');
                    star.style.color = '#d1d5db';
                });
                document.getElementById(rating.dataset.rating).value = '';
            });
            
            // Hide all steps except step 1
            hideStep(2);
            hideStep(3);
            document.getElementById('successMessage').classList.add('hidden');
            
            // Reset step indicators
            updateStepIndicator(1);
        }

        function displayErrorMessage(message) {
            const container = document.getElementById('coursesContainer');
            container.innerHTML = `
                <div class="text-center py-8">
                    <i class="fas fa-exclamation-triangle text-red-400 text-4xl mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Error</h3>
                    <p class="text-gray-500">${message}</p>
                </div>
            `;
        }
    </script>
</body>
</html>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold">{{ $facultyMember->user->name }}</h3>
                                        <p class="text-blue-100">{{ $facultyMember->designation }}</p>
                                        <p class="text-blue-200 text-sm">{{ $facultyMember->department->name }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Faculty Card Body -->
                            <div class="p-6">
                                <!-- Rating Display -->
                                @if($facultyMember->total_reviews > 0)
                                    <div class="mb-4">
                                        <div class="flex items-center justify-between mb-2">
                                            <div class="flex items-center space-x-2">
                                                <div class="flex text-yellow-400">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        @if($i <= floor($facultyMember->average_rating))
                                                            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                            </svg>
                                                        @elseif($i == ceil($facultyMember->average_rating) && $facultyMember->average_rating - floor($facultyMember->average_rating) >= 0.5)
                                                            <svg class="w-5 h-5" viewBox="0 0 20 20">
                                                                <defs>
                                                                    <linearGradient id="half-{{ $facultyMember->id }}-{{ $i }}">
                                                                        <stop offset="50%" stop-color="#FBBF24"/>
                                                                        <stop offset="50%" stop-color="#E5E7EB"/>
                                                                    </linearGradient>
                                                                </defs>
                                                                <path fill="url(#half-{{ $facultyMember->id }}-{{ $i }})" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                            </svg>
                                                        @else
                                                            <svg class="w-5 h-5 text-gray-300 fill-current" viewBox="0 0 20 20">
                                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                            </svg>
                                                        @endif
                                                    @endfor
                                                </div>
                                                <span class="text-lg font-bold text-gray-800 dark:text-white">
                                                    {{ number_format($facultyMember->average_rating, 1) }}
                                                </span>
                                            </div>
                                            <span class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ $facultyMember->total_reviews }} review{{ $facultyMember->total_reviews !== 1 ? 's' : '' }}
                                            </span>
                                        </div>

                                        <!-- Courses -->
                                        <div class="mb-4">
                                            <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Courses:</h4>
                                            @if($facultyMember->approvedReviews->isNotEmpty())
                                                @foreach($facultyMember->approvedReviews->groupBy('course.course_name')->take(3) as $courseName => $courseReviews)
                                                    <span class="inline-block bg-primary bg-opacity-10 text-primary text-xs px-2 py-1 rounded-full mr-1 mb-1">
                                                        {{ $courseName }}
                                                    </span>
                                                @endforeach
                                            @else
                                                <span class="text-xs text-gray-500 dark:text-gray-400">No courses listed</span>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <div class="mb-4">
                                        <div class="flex items-center justify-center py-4">
                                            <span class="text-gray-500 dark:text-gray-400">No reviews yet</span>
                                        </div>
                                    </div>
                                @endif

                                <!-- Bio (truncated) -->
                                @if($facultyMember->bio)
                                    <div class="mb-4">
                                        <p class="text-gray-600 dark:text-gray-300 text-sm">
                                            {{ Str::limit($facultyMember->bio, 100) }}
                                        </p>
                                    </div>
                                @endif

                                <!-- Action Buttons -->
                                <div class="flex space-x-2">
                                    <a href="{{ route('faculty.show', $facultyMember->id) }}" 
                                       class="flex-1 bg-primary text-white px-4 py-2 rounded-lg text-center hover:bg-blue-700 transition duration-300 text-sm">
                                        View Profile
                                    </a>
                                    @auth
                                        @if(auth()->user()->isStudent())
                                            <a href="{{ route('reviews.create', ['faculty' => $facultyMember->id]) }}" 
                                               class="flex-1 bg-accent text-white px-4 py-2 rounded-lg text-center hover:bg-green-700 transition duration-300 text-sm">
                                                Write Review
                                            </a>
                                        @endif
                                    @endauth
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="flex justify-center">
                    {{ $faculty->appends(request()->query())->links() }}
                </div>
            @else
                <!-- No Faculty Found -->
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">No faculty found</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        @if(isset($faculty))
                            Try adjusting your search criteria.
                        @else
                            Loading faculty data...
                        @endif
                    </p>
                </div>
            @endif
        </div>
    </div>

    <!-- Footer -->
    @include('layouts.footer')

    <!-- JavaScript for Dark Mode and Interactions -->
    <script>
        // Dark mode toggle functionality
        document.addEventListener('DOMContentLoaded', function() {
            const settingsToggle = document.getElementById('settings-toggle');
            const settingsDropdown = document.getElementById('settings-dropdown');
            const darkModeToggle = document.getElementById('dark-mode-toggle');

            // Settings dropdown toggle
            if (settingsToggle && settingsDropdown) {
                settingsToggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    settingsDropdown.classList.toggle('hidden');
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', function() {
                    settingsDropdown.classList.add('hidden');
                });

                settingsDropdown.addEventListener('click', function(e) {
                    e.stopPropagation();
                });
            }

            // Dark mode toggle
            if (darkModeToggle) {
                darkModeToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    document.documentElement.classList.toggle('dark');
                    
                    // Save preference to localStorage
                    if (document.documentElement.classList.contains('dark')) {
                        localStorage.setItem('theme', 'dark');
                    } else {
                        localStorage.setItem('theme', 'light');
                    }
                });
            }

            // Apply saved theme on page load
            if (localStorage.getItem('theme') === 'dark') {
                document.documentElement.classList.add('dark');
            }
        });
    </script>
</body>
</html>
