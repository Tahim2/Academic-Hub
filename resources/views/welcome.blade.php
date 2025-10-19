<!DOCTYPE html>
<html lang="en" class="dark:bg-gray-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniHub - Student Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
<body class="bg-gray-100 dark:bg-gray-900 font-sans min-h-screen">
    <!-- Navbar -->
    <nav class="bg-primary dark:bg-gray-800 text-white shadow-lg">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="/" class="text-2xl font-bold">UniHub</a>
            <div class="flex space-x-4">
                @auth
                    <a href="{{ route('student.dashboard') }}" class="hover:text-secondary transition">Dashboard</a>
                    <a href="{{ route('student.faculty-reviews.index') }}" class="hover:text-secondary transition">Faculty Reviews</a>
                    <a href="{{ route('resources.index') }}" class="hover:text-secondary transition">Resources</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="hover:text-secondary transition">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-secondary transition">Login</a>
                    <a href="{{ route('register') }}" class="hover:text-secondary transition">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="container mx-auto px-4 py-16">
        <div class="text-center">
            <h1 class="text-5xl font-bold text-gray-800 dark:text-white mb-6">
                Welcome to UniHub
            </h1>
            <p class="text-xl text-gray-600 dark:text-gray-300 mb-8">
                Your comprehensive student management system
            </p>
            
            @auth
                <div class="grid md:grid-cols-3 gap-6 mt-12">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg">
                        <i class="fas fa-tachometer-alt text-4xl text-primary mb-4"></i>
                        <h3 class="text-xl font-semibold mb-2 text-gray-800 dark:text-white">Dashboard</h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-4">View your academic overview</p>
                        <a href="{{ route('student.dashboard') }}" class="bg-primary text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                            Go to Dashboard
                        </a>
                    </div>
                    
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg">
                        <i class="fas fa-star text-4xl text-yellow-500 mb-4"></i>
                        <h3 class="text-xl font-semibold mb-2 text-gray-800 dark:text-white">Faculty Reviews</h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-4">Rate and review your faculty</p>
                        <a href="{{ route('student.faculty-reviews.index') }}" class="bg-primary text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                            Rate Faculty
                        </a>
                    </div>
                    
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg">
                        <i class="fas fa-download text-4xl text-green-500 mb-4"></i>
                        <h3 class="text-xl font-semibold mb-2 text-gray-800 dark:text-white">Resources</h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-4">Access academic resources</p>
                        <a href="{{ route('resources.index') }}" class="bg-primary text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                            View Resources
                        </a>
                    </div>
                </div>
            @else
                <div class="mt-12">
                    <a href="{{ route('login') }}" class="bg-primary text-white px-8 py-3 rounded-lg text-lg hover:bg-blue-700 transition mr-4">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="bg-secondary text-white px-8 py-3 rounded-lg text-lg hover:bg-yellow-600 transition">
                        Register
                    </a>
                </div>
            @endauth
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 dark:bg-gray-900 text-white mt-auto">
        <div class="container mx-auto px-4 py-6 text-center">
            <p>&copy; 2025 UniHub. All rights reserved.</p>
        </div>
    </footer>

    <!-- Dark Mode Toggle Script -->
    <script>
        // Initialize dark mode
        if (localStorage.getItem('darkMode') === 'true' || (!localStorage.getItem('darkMode') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</body>
</html>
