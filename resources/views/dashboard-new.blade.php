<!DOCTYPE html>
<html lang="en" class="dark:bg-gray-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - UniHub</title>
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
                    },
                    animation: {
                        'fade-in': 'fadeIn 1s ease-in-out',
                        'slide-up': 'slideUp 0.5s ease-out',
                    },
                    keyframes: {
                        fadeIn: { '0%': { opacity: '0' }, '100%': { opacity: '1' } },
                        slideUp: { '0%': { transform: 'translateY(20px)', opacity: '0' }, '100%': { transform: 'translateY(0)', opacity: '1' } },
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 font-sans flex flex-col min-h-screen transition-colors duration-300">
    <!-- Responsive Navbar -->
    <nav class="bg-primary dark:bg-gray-800 text-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-2xl font-bold tracking-tight">UniHub</a>
            <div class="hidden md:flex space-x-6 items-center">
                <a href="{{ url('/') }}" class="hover:text-secondary transition duration-300">Home</a>
                <a href="{{ route('faculty-reviews') }}" class="hover:text-secondary transition duration-300">Faculty Reviews</a>
                <a href="{{ route('resource-hub') }}" class="hover:text-secondary transition duration-300">Resource Hub</a>
                <a href="{{ route('cgpa-tracker') }}" class="hover:text-secondary transition duration-300">CGPA Tracker</a>
                <a href="{{ route('user-profile') }}" class="hover:text-secondary transition duration-300">Profile</a>
                <a href="{{ route('dashboard') }}" class="hover:text-secondary transition duration-300">Dashboard</a>
                
                <!-- Settings Dropdown -->
                <div class="relative">
                    <button id="settings-toggle" class="p-2 rounded-full hover:bg-secondary transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </button>
                    <div id="settings-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-lg shadow-xl border border-gray-200 dark:border-gray-600 z-50">
                        <div class="py-2">
                            <a href="{{ route('user-profile') }}" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 transition">
                                <svg class="w-4 h-4 mr-3 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Profile Settings
                            </a>
                            <button id="theme-toggle-dropdown" class="flex items-center w-full px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 transition text-left">
                                <svg class="w-4 h-4 mr-3 text-gray-500 dark:text-gray-400 dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                                </svg>
                                <svg class="w-4 h-4 mr-3 text-gray-500 dark:text-gray-400 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                                <span class="dark:hidden">Dark Mode</span>
                                <span class="hidden dark:block">Light Mode</span>
                            </button>
                            <a href="#" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 transition">
                                <svg class="w-4 h-4 mr-3 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM4 12v5h5l-5-5zM4 7V2l5 5H4z"></path>
                                </svg>
                                Notifications
                            </a>
                            <a href="#" class="flex items-center px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 transition">
                                <svg class="w-4 h-4 mr-3 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                                Privacy
                            </a>
                            <hr class="my-2 border-gray-200 dark:border-gray-600">
                            <form method="POST" action="{{ route('logout') }}" class="w-full">
                                @csrf
                                <button type="submit" class="flex items-center w-full px-4 py-2 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 hover:text-red-700 dark:hover:text-red-300 transition text-left">
                                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                    </svg>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <button class="md:hidden focus:outline-none" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                </svg>
            </button>
        </div>
        <div id="mobile-menu" class="hidden md:hidden bg-primary dark:bg-gray-800 transition-all duration-300 ease-in-out">
            <a href="{{ url('/') }}" class="block px-4 py-2 hover:bg-secondary hover:text-white transition duration-300">Home</a>
            <a href="{{ route('faculty-reviews') }}" class="block px-4 py-2 hover:bg-secondary hover:text-white transition duration-300">Faculty Reviews</a>
            <a href="{{ route('resource-hub') }}" class="block px-4 py-2 hover:bg-secondary hover:text-white transition duration-300">Resource Hub</a>
            <a href="{{ route('cgpa-tracker') }}" class="block px-4 py-2 hover:bg-secondary hover:text-white transition duration-300">CGPA Tracker</a>
            <a href="{{ route('user-profile') }}" class="block px-4 py-2 hover:bg-secondary hover:text-white transition duration-300">Profile</a>
            <a href="{{ route('dashboard') }}" class="block px-4 py-2 hover:bg-secondary hover:text-white transition duration-300">Dashboard</a>
            
            <!-- Mobile Settings Section -->
            <div class="border-t border-gray-600 mt-2 pt-2">
                <p class="px-4 py-1 text-sm text-gray-300 uppercase tracking-wide">Settings</p>
                <a href="{{ route('user-profile') }}" class="block px-4 py-2 hover:bg-secondary hover:text-white transition duration-300">Profile Settings</a>
                <button id="mobile-theme-toggle" class="block px-4 py-2 w-full text-left hover:bg-secondary hover:text-white transition duration-300">
                    <span class="dark:hidden">🌙 Dark Mode</span>
                    <span class="hidden dark:block">☀️ Light Mode</span>
                </button>
                <a href="#" class="block px-4 py-2 hover:bg-secondary hover:text-white transition duration-300">🔔 Notifications</a>
                <a href="#" class="block px-4 py-2 hover:bg-secondary hover:text-white transition duration-300">🔒 Privacy</a>
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit" class="block px-4 py-2 w-full text-left text-red-400 hover:bg-red-700 hover:text-white transition duration-300">🚪 Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Interactive Dashboard Page -->
    <section class="flex-grow py-16 bg-gradient-to-b from-gray-100 to-gray-200 dark:from-gray-900 dark:to-gray-700">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl font-extrabold text-center mb-12 text-primary dark:text-white animate-fade-in">Dashboard</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-1 animate-slide-up">
                    <h3 class="text-xl font-semibold mb-4 text-primary dark:text-white">Manage Users</h3>
                    <ul class="space-y-4">
                        <li class="flex justify-between items-center">
                            <span class="text-gray-700 dark:text-gray-300">John Smith (Student)</span>
                            <div class="space-x-3">
                                <button class="text-primary hover:text-secondary font-medium transition dark:text-white dark:hover:text-yellow-400">Edit</button>
                                <button class="text-red-600 hover:text-red-800 font-medium transition dark:text-red-400 dark:hover:text-red-300">Delete</button>
                            </div>
                        </li>
                        <li class="flex justify-between items-center">
                            <span class="text-gray-700 dark:text-gray-300">Sarah Johnson (Student)</span>
                            <div class="space-x-3">
                                <button class="text-primary hover:text-secondary font-medium transition dark:text-white dark:hover:text-yellow-400">Edit</button>
                                <button class="text-red-600 hover:text-red-800 font-medium transition dark:text-red-400 dark:hover:text-red-300">Delete</button>
                            </div>
                        </li>
                        <li class="flex justify-between items-center">
                            <span class="text-gray-700 dark:text-gray-300">Mike Davis (Faculty)</span>
                            <div class="space-x-3">
                                <button class="text-primary hover:text-secondary font-medium transition dark:text-white dark:hover:text-yellow-400">Edit</button>
                                <button class="text-red-600 hover:text-red-800 font-medium transition dark:text-red-400 dark:hover:text-red-300">Delete</button>
                            </div>
                        </li>
                    </ul>
                    <button class="mt-4 text-accent hover:text-green-700 font-medium transition dark:text-green-400 dark:hover:text-green-300">View All Users</button>
                </div>
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-1 animate-slide-up">
                    <h3 class="text-xl font-semibold mb-4 text-primary dark:text-white">Moderate Resources</h3>
                    <ul class="space-y-4">
                        <li class="flex justify-between items-center">
                            <span class="text-gray-700 dark:text-gray-300">Lecture Notes - Week 5</span>
                            <div class="space-x-3">
                                <button class="text-primary hover:text-secondary font-medium transition dark:text-white dark:hover:text-yellow-400">Approve</button>
                                <button class="text-red-600 hover:text-red-800 font-medium transition dark:text-red-400 dark:hover:text-red-300">Delete</button>
                            </div>
                        </li>
                        <li class="flex justify-between items-center">
                            <span class="text-gray-700 dark:text-gray-300">Assignment Solutions</span>
                            <div class="space-x-3">
                                <button class="text-primary hover:text-secondary font-medium transition dark:text-white dark:hover:text-yellow-400">Approve</button>
                                <button class="text-red-600 hover:text-red-800 font-medium transition dark:text-red-400 dark:hover:text-red-300">Delete</button>
                            </div>
                        </li>
                        <li class="flex justify-between items-center">
                            <span class="text-gray-700 dark:text-gray-300">Study Guide - Final Exam</span>
                            <div class="space-x-3">
                                <button class="text-primary hover:text-secondary font-medium transition dark:text-white dark:hover:text-yellow-400">Approve</button>
                                <button class="text-red-600 hover:text-red-800 font-medium transition dark:text-red-400 dark:hover:text-red-300">Delete</button>
                            </div>
                        </li>
                    </ul>
                    <button class="mt-4 text-accent hover:text-green-700 font-medium transition dark:text-green-400 dark:hover:text-green-300">View All Resources</button>
                </div>
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-1 animate-slide-up">
                    <h3 class="text-xl font-semibold mb-4 text-primary dark:text-white">Analytics</h3>
                    <p class="text-gray-700 dark:text-gray-300">Active Users: <span class="font-semibold">1,234</span></p>
                    <p class="text-gray-700 dark:text-gray-300 mt-2">Resources Uploaded: <span class="font-semibold">567</span></p>
                    <p class="text-gray-700 dark:text-gray-300 mt-2">Reviews Posted: <span class="font-semibold">789</span></p>
                    <p class="text-gray-700 dark:text-gray-300 mt-2">Faculty Ratings: <span class="font-semibold">4.2/5</span></p>
                    <p class="text-gray-700 dark:text-gray-300 mt-2">CGPA Reports: <span class="font-semibold">342</span></p>
                    <button class="mt-4 text-accent hover:text-green-700 font-medium transition dark:text-green-400 dark:hover:text-green-300">View Detailed Stats</button>
                </div>
            </div>
            <div class="mt-12 text-center">
                <button class="bg-primary text-white px-8 py-4 rounded-full font-semibold text-lg hover:bg-secondary transition transform hover:scale-105 shadow-lg dark:bg-gray-700 dark:hover:bg-yellow-400">Generate Report</button>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-primary dark:bg-gray-800 text-white py-8">
        <div class="container mx-auto px-4">
            <div class="flex flex-col items-center">
                <h3 class="text-xl font-bold mb-2 tracking-tight">UniHub</h3>
                <p class="text-sm mb-4">Empowering your academic journey</p>
            </div>
            <div class="mt-6 text-center text-sm">
                <p>© 2025 UniHub. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Theme toggle functionality
        const toggleTheme = () => {
            document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light');
        };
        
        // Settings dropdown functionality
        document.getElementById('settings-toggle').addEventListener('click', function(e) {
            e.stopPropagation();
            const dropdown = document.getElementById('settings-dropdown');
            dropdown.classList.toggle('hidden');
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            const dropdown = document.getElementById('settings-dropdown');
            const settingsButton = document.getElementById('settings-toggle');
            if (!dropdown.contains(e.target) && !settingsButton.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
        
        // Theme toggle from dropdown
        document.getElementById('theme-toggle-dropdown').addEventListener('click', function(e) {
            e.preventDefault();
            toggleTheme();
        });
        
        // Mobile theme toggle
        document.getElementById('mobile-theme-toggle').addEventListener('click', function(e) {
            e.preventDefault();
            toggleTheme();
        });
        
        // Apply saved theme on page load
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
        
        // Initialize theme from system preference if no saved preference
        if (!localStorage.getItem('theme')) {
            if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }
        }
    </script>
</body>
</html>
