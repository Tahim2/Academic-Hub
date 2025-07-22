<!DOCTYPE html>
<html lang="en" class="dark:bg-gray-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniHub - DIU Academic Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#1E40AF',
                        secondary: '#F59E0B',
                        accent: '#10B981',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gradient-to-b from-blue-100 to-blue-200 dark:from-gray-900 dark:to-gray-800 font-sans flex flex-col min-h-screen transition-colors duration-300">

    <!-- Hero Section -->
    <section class="flex-grow min-h-screen bg-gradient-to-br from-primary to-indigo-700 flex flex-col justify-center items-center text-white relative">
        
        <header class="text-center px-4 relative z-10">
            <h1 class="text-5xl md:text-7xl font-extrabold mb-6 tracking-tight">Welcome to <span class="text-secondary">UniHub</span></h1>
            <p class="text-xl md:text-2xl mb-4 max-w-3xl mx-auto">Your Ultimate DIU Academic Platform</p>
            <p class="text-lg md:text-xl mb-10 max-w-4xl mx-auto opacity-90">Faculty reviews, shared resources, and CGPA tracking - all in one place. Join thousands of DIU students enhancing their academic journey!</p>
            
            <!-- Call-to-Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center mb-8">
                <!-- Register link removed -->
                    Get Started - Sign Up
                </a>
                <a href="/login" class="bg-transparent border-2 border-white hover:bg-white hover:text-primary text-white px-8 py-4 rounded-full font-semibold transition">
                    Already have an account? Login
                </a>
            </div>
            
            <!-- Quick Stats Preview -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-8 max-w-2xl mx-auto">
                <div class="text-center">
                    <div class="text-2xl font-bold text-secondary">1,234</div>
                    <div class="text-sm opacity-80">Students</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-secondary">2,567</div>
                    <div class="text-sm opacity-80">Reviews</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-secondary">1,890</div>
                    <div class="text-sm opacity-80">Resources</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-secondary">150+</div>
                    <div class="text-sm opacity-80">Faculty</div>
                </div>
            </div>
        </header>
    </section>

    <!-- Feature Showcase -->
    <section class="py-16 bg-white dark:bg-gray-900">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl font-bold text-center mb-4 text-primary dark:text-white">Why Choose UniHub?</h2>
            <p class="text-center text-gray-600 dark:text-gray-300 mb-12 max-w-2xl mx-auto">Everything you need to excel in your academic journey, powered by student collaboration and real experiences.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Faculty Reviews -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-100 dark:from-gray-800 dark:to-gray-700 p-8 rounded-xl shadow-lg hover:shadow-xl transition">
                    <div class="text-center">
                        <div class="bg-primary text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-semibold mb-4 text-primary dark:text-blue-400">Faculty Reviews</h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-4">Discover what students say about professors and courses. Make informed decisions for your academic journey.</p>
                        
                        <div class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                            <span class="font-semibold text-accent">500+</span> Reviews • <span class="font-semibold text-accent">150+</span> Faculty
                        </div>
                        <a href="/faculty-reviews" class="bg-primary text-white px-6 py-2 rounded-full hover:bg-blue-700 transition inline-block">Browse Reviews</a>
                    </div>
                </div>

                <!-- Resource Hub -->
                <div class="bg-gradient-to-br from-green-50 to-emerald-100 dark:from-gray-800 dark:to-gray-700 p-8 rounded-xl shadow-lg hover:shadow-xl transition">
                    <div class="text-center">
                        <div class="bg-accent text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-semibold mb-4 text-accent dark:text-green-400">Resource Hub</h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-4">Access course materials, notes, past papers, and study guides shared by the DIU community.</p>
                        
                        <div class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                            <span class="font-semibold text-accent">1,000+</span> Resources • <span class="font-semibold text-accent">50+</span> Courses
                        </div>
                        <a href="/resource-hub" class="bg-accent text-white px-6 py-2 rounded-full hover:bg-green-700 transition inline-block">Explore Resources</a>
                    </div>
                </div>

                <!-- CGPA Tracker -->
                <div class="bg-gradient-to-br from-yellow-50 to-orange-100 dark:from-gray-800 dark:to-gray-700 p-8 rounded-xl shadow-lg hover:shadow-xl transition">
                    <div class="text-center">
                        <div class="bg-secondary text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-semibold mb-4 text-secondary dark:text-yellow-400">CGPA Tracker</h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-4">Monitor your academic progress with our intuitive CGPA calculator and semester tracking.</p>
                        
                        <div class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                            Track <span class="font-semibold text-secondary">GPA</span> • <span class="font-semibold text-secondary">Semester</span> Analysis
                        </div>
                        <a href="/cgpa-tracker" class="bg-secondary text-white px-6 py-2 rounded-full hover:bg-yellow-600 transition inline-block">Start Tracking</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Community Stats -->
    <section class="py-16 bg-blue-50 dark:bg-gray-800">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl font-bold text-center mb-12 text-primary dark:text-white">Join Our Growing Community</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
                <div class="bg-white dark:bg-gray-700 p-6 rounded-xl shadow-lg">
                    <div class="text-4xl font-bold text-primary dark:text-blue-400 mb-2">1,234</div>
                    <div class="text-gray-600 dark:text-gray-300">Active Students</div>
                </div>
                <div class="bg-white dark:bg-gray-700 p-6 rounded-xl shadow-lg">
                    <div class="text-4xl font-bold text-accent dark:text-green-400 mb-2">2,567</div>
                    <div class="text-gray-600 dark:text-gray-300">Total Reviews</div>
                </div>
                <div class="bg-white dark:bg-gray-700 p-6 rounded-xl shadow-lg">
                    <div class="text-4xl font-bold text-secondary dark:text-yellow-400 mb-2">1,890</div>
                    <div class="text-gray-600 dark:text-gray-300">Resources Shared</div>
                </div>
                <div class="bg-white dark:bg-gray-700 p-6 rounded-xl shadow-lg">
                    <div class="text-4xl font-bold text-purple-600 dark:text-purple-400 mb-2">150+</div>
                    <div class="text-gray-600 dark:text-gray-300">Faculty Members</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Simple Footer -->
    <footer class="bg-gray-900 dark:bg-black text-white py-12">
        <div class="container mx-auto px-4">
            <div class="text-center">
                <div class="flex items-center justify-center mb-4">
                    <div class="w-10 h-10 bg-gradient-to-r from-primary to-blue-600 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold tracking-tight">UniHub</h3>
                </div>
                <p class="text-gray-300 mb-6 max-w-md mx-auto">Empowering DIU students through collaboration, shared knowledge, and academic excellence. Your success is our mission.</p>
                
                <div class="border-t border-gray-800 pt-6">
                    <div class="text-center">
                        <p class="text-gray-400 text-sm">© 2025 UniHub. All rights reserved.</p>
                        <p class="text-gray-500 text-sm mt-2">Made with ❤️ for DIU Students</p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Simple JavaScript -->
    <script>
        // Dark mode toggle (basic)
        document.addEventListener('DOMContentLoaded', function() {
            // Apply saved theme on page load
            if (localStorage.getItem('theme') === 'dark') {
                document.documentElement.classList.add('dark');
            }
        });
    </script>
</body>
</html>
