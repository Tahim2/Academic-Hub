<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Academic Hub</title>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#0ea5e9',
                        secondary: '#0284c7',
                        accent: '#10b981'
                    }
                }
            }
        }
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-white">
    <!-- Navigation Bar -->
    <nav class="bg-blue-600 shadow-lg fixed w-full top-0 z-50">
        <div class="container mx-auto px-4 lg:px-6">
            <div class="flex items-center justify-between h-16">
                <!-- Logo (only item in navbar) -->
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-blue-700 rounded-lg flex items-center justify-center">
                        <i class="fas fa-graduation-cap text-white text-lg"></i>
                    </div>
                    <span class="text-xl font-bold text-white">Academic Hub</span>
                </div>
                <!-- Intentionally empty right side: no links/buttons on welcome navbar -->
                <div class="hidden md:flex"></div>
            </div>
        </div>
    </nav>
    <!-- Hero Section -->
    <section class="flex-grow min-h-screen bg-gradient-to-br from-blue-100 via-blue-200 to-blue-300 flex flex-col justify-center items-center relative pt-16">
        <header class="text-center px-4 relative z-10">
            <h1 class="text-4xl sm:text-5xl md:text-7xl font-extrabold mb-6 tracking-tight text-gray-800">Welcome to <span class="text-blue-600 font-black">Academic Hub</span></h1>
            <p class="text-lg sm:text-xl md:text-2xl mb-4 max-w-3xl mx-auto text-gray-700 font-semibold">Your Ultimate DIU Academic Platform</p>
            <p class="text-base sm:text-lg md:text-xl mb-10 max-w-4xl mx-auto text-gray-600 font-medium">Faculty reviews, shared resources, and CGPA tracking - all in one place. Join thousands of DIU students enhancing their academic journey!</p>
            
            <!-- Call-to-Action Buttons (always show only Sign Up + Login) -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center mb-8">
                <a href="<?php echo e(route('register')); ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-6 sm:px-8 py-3 sm:py-4 rounded-full font-semibold transition transform hover:scale-105 shadow-lg">
                    <i class="fas fa-rocket mr-2"></i>Get Started - Sign Up
                </a>
                <a href="<?php echo e(route('login')); ?>" class="bg-transparent border-2 border-blue-600 hover:bg-blue-600 hover:text-white text-blue-600 px-6 sm:px-8 py-3 sm:py-4 rounded-full font-semibold transition shadow-lg">
                    Already have an account? Login
                </a>
            </div>
        </header>
    </section>

    <!-- Feature Showcase -->
    <section id="features" class="py-12 sm:py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl sm:text-4xl font-bold text-center mb-4 text-blue-800">Why Choose Academic Hub?</h2>
            <p class="text-center text-gray-600 mb-8 sm:mb-12 max-w-2xl mx-auto">Everything you need to excel in your academic journey, powered by student collaboration and real experiences.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
                <!-- Faculty Reviews -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-6 sm:p-8 rounded-xl shadow-lg hover:shadow-xl transition">
                    <div class="text-center">
                        <div class="bg-blue-600 text-white w-12 h-12 sm:w-16 sm:h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-star text-lg sm:text-2xl"></i>
                        </div>
                        <h3 class="text-xl sm:text-2xl font-semibold mb-4 text-blue-800">Faculty Reviews</h3>
                        <p class="text-sm sm:text-base text-gray-600 mb-4">Discover what students say about professors and courses. Make informed decisions for your academic journey.</p>
                    </div>
                </div>

                <!-- Resource Hub -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-6 sm:p-8 rounded-xl shadow-lg hover:shadow-xl transition">
                    <div class="text-center">
                        <div class="bg-blue-500 text-white w-12 h-12 sm:w-16 sm:h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-folder text-lg sm:text-2xl"></i>
                        </div>
                        <h3 class="text-xl sm:text-2xl font-semibold mb-4 text-blue-700">Resource Hub</h3>
                        <p class="text-sm sm:text-base text-gray-600 mb-4">Access course materials, notes, past papers, and study guides shared by the DIU community.</p>
                    </div>
                </div>

                <!-- CGPA Tracker -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-6 sm:p-8 rounded-xl shadow-lg hover:shadow-xl transition">
                    <div class="text-center">
                        <div class="bg-blue-700 text-white w-12 h-12 sm:w-16 sm:h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-chart-line text-lg sm:text-2xl"></i>
                        </div>
                        <h3 class="text-xl sm:text-2xl font-semibold mb-4 text-blue-800">CGPA Tracker</h3>
                        <p class="text-sm sm:text-base text-gray-600 mb-4">Monitor your academic progress with our intuitive CGPA calculator and semester tracking.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-12 sm:py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-3xl sm:text-4xl font-bold mb-4 text-blue-800">About Academic Hub</h2>
                <p class="text-base sm:text-lg text-gray-600 mb-8">Academic Hub is designed by students, for students. We understand the challenges of university life and created a platform that brings together all the resources you need to succeed academically.</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8 mt-8 sm:mt-12">
                    <div class="bg-white p-6 rounded-xl shadow-lg border border-blue-100">
                        <div class="text-blue-600 mb-4">
                            <i class="fas fa-users text-3xl"></i>
                        </div>
                        <h3 class="text-lg sm:text-xl font-semibold mb-3 text-gray-900">Student Community</h3>
                        <p class="text-sm sm:text-base text-gray-600">Connect with fellow DIU students, share experiences, and learn from each other's academic journey.</p>
                    </div>
                    
                    <div class="bg-white p-6 rounded-xl shadow-lg border border-blue-100">
                        <div class="text-blue-500 mb-4">
                            <i class="fas fa-shield-alt text-3xl"></i>
                        </div>
                        <h3 class="text-lg sm:text-xl font-semibold mb-3 text-gray-900">Trusted Reviews</h3>
                        <p class="text-sm sm:text-base text-gray-600">All reviews are verified and moderated to ensure authentic, helpful feedback for the community.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Community Stats -->
    <section class="py-12 sm:py-16 bg-blue-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl sm:text-4xl font-bold text-center mb-8 sm:mb-12 text-blue-800">Join Our Growing Community</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-8 text-center">
                <div class="bg-white p-4 sm:p-6 rounded-xl shadow-lg border border-blue-100">
                    <div class="text-2xl sm:text-4xl font-bold text-blue-600 mb-2">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="text-xs sm:text-base text-gray-700 font-medium">Active Students</div>
                </div>
                <div class="bg-white p-4 sm:p-6 rounded-xl shadow-lg border border-blue-100">
                    <div class="text-2xl sm:text-4xl font-bold text-blue-500 mb-2">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="text-xs sm:text-base text-gray-700 font-medium">Student Reviews</div>
                </div>
                <div class="bg-white p-4 sm:p-6 rounded-xl shadow-lg border border-blue-100">
                    <div class="text-2xl sm:text-4xl font-bold text-blue-400 mb-2">
                        <i class="fas fa-folder"></i>
                    </div>
                    <div class="text-xs sm:text-base text-gray-700 font-medium">Shared Resources</div>
                </div>
                <div class="bg-white p-4 sm:p-6 rounded-xl shadow-lg border border-blue-100">
                    <div class="text-2xl sm:text-4xl font-bold text-blue-700 mb-2">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <div class="text-xs sm:text-base text-gray-700 font-medium">Faculty Members</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Simple Footer -->
    <footer class="bg-gray-900 dark:bg-black text-white py-8 sm:py-12">
        <div class="container mx-auto px-4">
            <div class="text-center">
                <div class="flex items-center justify-center mb-4">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-r from-primary to-secondary rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-graduation-cap text-white text-lg sm:text-xl"></i>
                    </div>
                    <h3 class="text-xl sm:text-2xl font-bold tracking-tight">Academic Hub</h3>
                </div>
                <p class="text-sm sm:text-base text-gray-300 mb-6 max-w-md mx-auto">Empowering DIU students through collaboration, shared knowledge, and academic excellence. Your success is our mission.</p>
                
                <div class="border-t border-gray-800 pt-6">
                    <div class="text-center">
                        <p class="text-gray-400 text-xs sm:text-sm">© 2025 Academic Hub. All rights reserved.</p>
                        <p class="text-gray-500 text-xs sm:text-sm mt-2">Made with ❤️ for DIU Students</p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Mobile menu toggle (guarded if elements are absent)
        (function(){
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            if (btn && menu) {
                btn.addEventListener('click', function() {
                    menu.classList.toggle('hidden');
                });
            }
        })();

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    </script>
</body>
</html>
<?php /**PATH E:\student-hub\resources\views/welcome_new.blade.php ENDPATH**/ ?>