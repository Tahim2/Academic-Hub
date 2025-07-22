<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Academic Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
        }
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .animate-fade-in {
            animation: fadeIn 0.8s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-slide-up {
            animation: slideUp 0.8s ease-in-out;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="gradient-bg min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white/10 backdrop-blur-md border-b border-white/20">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="bg-white/20 p-2 rounded-lg">
                        <i class="fas fa-graduation-cap text-white text-xl"></i>
                    </div>
                    <h1 class="text-white text-xl font-bold">Academic Hub</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('login') }}" class="text-white/80 hover:text-white transition-colors">Login</a>
                    <a href="{{ route('register') }}" class="text-white/80 hover:text-yellow-300 transition-colors">Register</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="container mx-auto px-6 py-20">
        <div class="text-center animate-fade-in">
            <h1 class="text-5xl md:text-6xl font-bold text-white mb-6 leading-tight">
                Your Complete
                <span class="text-yellow-300">Academic</span>
                Experience
            </h1>
            <p class="text-xl text-white/90 mb-8 max-w-2xl mx-auto">
                Faculty reviews, centralized resources, and academic tracking - all in one powerful platform designed for university students.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}" class="bg-yellow-300 hover:bg-yellow-400 text-gray-900 px-8 py-4 rounded-lg font-semibold text-lg transition-colors inline-flex items-center justify-center">
                    <i class="fas fa-user-plus mr-2"></i>
                    Register
                </a>
                    <i class="fas fa-rocket mr-2"></i>
                    Start Your Journey
                </a>
                <a href="{{ route('login') }}" class="bg-white/20 hover:bg-white/30 text-white px-8 py-4 rounded-lg font-semibold text-lg transition-colors inline-flex items-center justify-center">
                    <i class="fas fa-sign-in-alt mr-2"></i>
                    Sign In
                </a>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="container mx-auto px-6 py-20">
        <div class="text-center mb-16 animate-slide-up">
            <h2 class="text-4xl font-bold text-white mb-4">Everything You Need</h2>
            <p class="text-white/80 text-lg">Comprehensive tools to enhance your academic experience</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Faculty Reviews -->
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-8 border border-white/20 card-hover animate-slide-up">
                <div class="bg-blue-500/20 w-16 h-16 rounded-lg flex items-center justify-center mb-6">
                    <i class="fas fa-star text-2xl text-blue-300"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">Faculty Reviews</h3>
                <p class="text-white/80 mb-6">Rate and review faculty members based on specific courses. Help fellow students make informed decisions.</p>
                <ul class="text-white/70 space-y-2">
                    <li class="flex items-center"><i class="fas fa-check text-green-400 mr-2"></i>Course-specific ratings</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-400 mr-2"></i>Detailed reviews</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-400 mr-2"></i>Aggregated ratings</li>
                </ul>
            </div>

            <!-- Centralized Resources -->
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-8 border border-white/20 card-hover animate-slide-up" style="animation-delay: 0.2s;">
                <div class="bg-purple-500/20 w-16 h-16 rounded-lg flex items-center justify-center mb-6">
                    <i class="fas fa-cloud text-2xl text-purple-300"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">Resource Hub</h3>
                <p class="text-white/80 mb-6">Access and share academic resources organized by course. Powered by Google Drive integration.</p>
                <ul class="text-white/70 space-y-2">
                    <li class="flex items-center"><i class="fas fa-check text-green-400 mr-2"></i>Course-organized files</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-400 mr-2"></i>Google Drive integration</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-400 mr-2"></i>Smart search & tagging</li>
                </ul>
            </div>

            <!-- CGPA Tracker -->
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-8 border border-white/20 card-hover animate-slide-up" style="animation-delay: 0.4s;">
                <div class="bg-green-500/20 w-16 h-16 rounded-lg flex items-center justify-center mb-6">
                    <i class="fas fa-chart-line text-2xl text-green-300"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">CGPA Tracker</h3>
                <p class="text-white/80 mb-6">Track your academic progress with automated CGPA calculations and semester-wise analysis.</p>
                <ul class="text-white/70 space-y-2">
                    <li class="flex items-center"><i class="fas fa-check text-green-400 mr-2"></i>Automated calculations</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-400 mr-2"></i>Semester tracking</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-400 mr-2"></i>Progress visualization</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- User Roles Section -->
    <div class="container mx-auto px-6 py-20">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-white mb-4">Designed for Everyone</h2>
            <p class="text-white/80 text-lg">Multiple user roles for a comprehensive academic ecosystem</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="bg-white/10 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-user-graduate text-3xl text-blue-300"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-3">Students</h3>
                <p class="text-white/80">Review faculty, access resources, and track your academic progress</p>
            </div>

            <div class="text-center">
                <div class="bg-white/10 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-chalkboard-teacher text-3xl text-purple-300"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-3">Faculty</h3>
                <p class="text-white/80">View your reviews, verify your profile, and engage with students</p>
            </div>

            <div class="text-center">
                <div class="bg-white/10 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-user-shield text-3xl text-green-300"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-3">Admins</h3>
                <p class="text-white/80">Manage content, users, and maintain the platform's integrity</p>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="container mx-auto px-6 py-20">
        <div class="bg-white/10 backdrop-blur-md rounded-2xl p-12 border border-white/20 text-center">
            <h2 class="text-4xl font-bold text-white mb-4">Ready to Transform Your Academic Experience?</h2>
            <p class="text-white/80 text-lg mb-8 max-w-2xl mx-auto">
                Join thousands of students who are already using Academic Hub to excel in their studies and make informed academic decisions.
            </p>
            <!-- Register link removed -->
                <i class="fas fa-user-plus mr-2"></i>
                Create Your Account
            </a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-black/20 backdrop-blur-md border-t border-white/20">
        <div class="container mx-auto px-6 py-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="flex items-center space-x-3 mb-4 md:mb-0">
                    <div class="bg-white/20 p-2 rounded-lg">
                        <i class="fas fa-graduation-cap text-white"></i>
                    </div>
                    <span class="text-white font-semibold">Academic Hub</span>
                </div>
                <div class="text-white/60 text-sm">
                    © 2025 Academic Hub. Made by blackSquad. Enhancing university education through technology.
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
