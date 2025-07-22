<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - Student Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .floating-label {
            position: relative;
        }
        
        .floating-label input,
        .floating-label select,
        .floating-label textarea {
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            padding: 1rem;
            width: 100%;
            font-size: 1rem;
            background-color: transparent;
            outline: none;
            transition: all 0.3s ease;
        }
        
        .floating-label input:focus,
        .floating-label select:focus,
        .floating-label textarea:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        .floating-label label {
            position: absolute;
            top: 1rem;
            left: 1rem;
            font-size: 1rem;
            color: #6b7280;
            pointer-events: none;
            transition: all 0.3s ease;
            background-color: white;
            padding: 0 0.25rem;
        }
        
        .floating-label input:focus + label,
        .floating-label input:not(:placeholder-shown) + label,
        .floating-label select:focus + label,
        .floating-label select:not([value=""]) + label,
        .floating-label textarea:focus + label,
        .floating-label textarea:not(:placeholder-shown) + label {
            top: -0.5rem;
            left: 0.75rem;
            font-size: 0.875rem;
            color: #3b82f6;
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <h1 class="text-xl font-bold text-blue-600">Student Hub</h1>
                    </div>
                    <div class="hidden md:ml-6 md:flex md:space-x-8">
                        <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition duration-300">
                            <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                        </a>
                        <a href="{{ route('courses.my-courses') }}" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition duration-300">
                            <i class="fas fa-book mr-2"></i>Courses
                        </a>
                        <a href="{{ route('grades.index') }}" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition duration-300">
                            <i class="fas fa-chart-line mr-2"></i>Grades
                        </a>
                        <a href="{{ route('profile') }}" class="text-blue-600 border-b-2 border-blue-600 px-3 py-2 rounded-md text-sm font-medium">
                            <i class="fas fa-user mr-2"></i>Profile
                        </a>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-3">
                        <img src="{{ $user->profile_picture ? asset('storage/' . $user->profile_picture) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name ?? 'User') . '&background=3b82f6&color=fff' }}" 
                             alt="Profile" class="w-8 h-8 rounded-full">
                        <span class="text-gray-700 text-sm font-medium">{{ $user->name ?? 'User' }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-700 hover:text-red-600 px-3 py-2 rounded-md text-sm font-medium transition duration-300">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Edit Profile</h1>
                    <p class="text-gray-600 mt-1">Update your personal information and preferences</p>
                </div>
                <a href="{{ route('profile') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition duration-300">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Profile
                </a>
            </div>
        </div>

        <!-- Success Message -->
        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
        @endif

        <!-- Error Messages -->
        @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Profile Picture Upload -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-lg p-6 card-hover">
                    <h3 class="text-xl font-semibold text-gray-900 mb-6">Profile Picture</h3>
                    
                    <div class="text-center">
                        <div class="mb-4">
                            <img src="{{ $user->profile_picture ? asset('storage/' . $user->profile_picture) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name ?? 'User') . '&background=3b82f6&color=fff&size=150' }}" 
                                 alt="Current Profile Picture" 
                                 class="w-32 h-32 rounded-full mx-auto border-4 border-gray-200"
                                 id="preview-image">
                        </div>
                        
                        <form action="{{ route('profile.update-picture') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-4">
                                <input type="file" 
                                       name="profile_picture" 
                                       id="profile_picture" 
                                       accept="image/*"
                                       class="hidden"
                                       onchange="previewImage(event)">
                                <label for="profile_picture" 
                                       class="cursor-pointer bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition duration-300 inline-block">
                                    <i class="fas fa-camera mr-2"></i>Choose Photo
                                </label>
                            </div>
                            <button type="submit" 
                                    class="w-full bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition duration-300">
                                <i class="fas fa-upload mr-2"></i>Upload Picture
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Profile Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-lg p-6 card-hover">
                    <h3 class="text-xl font-semibold text-gray-900 mb-6">Personal Information</h3>
                    
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Name -->
                            <div class="floating-label">
                                <input type="text" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name', $user->name) }}" 
                                       placeholder=" " 
                                       required>
                                <label for="name">Full Name</label>
                            </div>

                            <!-- Email -->
                            <div class="floating-label">
                                <input type="email" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email', $user->email) }}" 
                                       placeholder=" " 
                                       required>
                                <label for="email">Email Address</label>
                            </div>

                            <!-- Phone -->
                            <div class="floating-label">
                                <input type="text" 
                                       id="phone" 
                                       name="phone" 
                                       value="{{ old('phone', $user->phone) }}" 
                                       placeholder=" ">
                                <label for="phone">Phone Number</label>
                            </div>

                            <!-- Student ID (if student) -->
                            @if($user->role === 'student')
                            <div class="floating-label">
                                <input type="text" 
                                       id="student_id" 
                                       name="student_id" 
                                       value="{{ old('student_id', $user->student_id) }}" 
                                       placeholder=" ">
                                <label for="student_id">Student ID</label>
                            </div>
                            @endif

                            <!-- Department -->
                            <div class="floating-label">
                                <select id="department_id" name="department_id">
                                    <option value="">Select Department</option>
                                    @foreach($departments as $department)
                                        <option value="{{ $department->id }}" 
                                                {{ old('department_id', $user->department_id) == $department->id ? 'selected' : '' }}>
                                            {{ $department->name }} ({{ $department->code }})
                                        </option>
                                    @endforeach
                                </select>
                                <label for="department_id">Department</label>
                            </div>

                            <!-- Admission Semester (if student) -->
                            @if($user->role === 'student')
                            <div class="floating-label">
                                <select id="admission_semester" name="admission_semester">
                                    <option value="">Select Semester</option>
                                    <option value="Spring" {{ old('admission_semester', $user->admission_semester) === 'Spring' ? 'selected' : '' }}>Spring</option>
                                    <option value="Summer" {{ old('admission_semester', $user->admission_semester) === 'Summer' ? 'selected' : '' }}>Summer</option>
                                    <option value="Fall" {{ old('admission_semester', $user->admission_semester) === 'Fall' ? 'selected' : '' }}>Fall</option>
                                </select>
                                <label for="admission_semester">Admission Semester</label>
                            </div>

                            <!-- Admission Year -->
                            <div class="floating-label">
                                <input type="number" 
                                       id="admission_year" 
                                       name="admission_year" 
                                       value="{{ old('admission_year', $user->admission_year) }}" 
                                       min="2000" 
                                       max="{{ date('Y') + 1 }}" 
                                       placeholder=" ">
                                <label for="admission_year">Admission Year</label>
                            </div>
                            @endif

                            <!-- Address -->
                            <div class="md:col-span-2 floating-label">
                                <textarea id="address" 
                                          name="address" 
                                          rows="3" 
                                          placeholder=" ">{{ old('address', $user->address) }}</textarea>
                                <label for="address">Address</label>
                            </div>
                        </div>

                        <div class="mt-8 flex justify-end space-x-4">
                            <a href="{{ route('profile') }}" 
                               class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition duration-300">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg transition duration-300">
                                <i class="fas fa-save mr-2"></i>Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('preview-image').src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>
</html>
