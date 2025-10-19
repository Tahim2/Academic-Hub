

<?php $__env->startSection('title', 'Students - Academic Hub Admin'); ?>

<?php $__env->startSection('admin-content'); ?>
<!-- Header -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-2">Students</h1>
    <p class="text-gray-600">Search and view student information by department</p>
</div>

<!-- Search Form -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
    <h2 class="text-lg font-semibold text-gray-800 mb-4">Search Student</h2>
    <form id="studentSearchForm" class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label for="department_id" class="block text-sm font-medium text-gray-700 mb-2">Department</label>
            <select name="department_id" id="department_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                <option value="">Select Department</option>
                <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($department->id); ?>"><?php echo e($department->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div>
            <label for="student_id" class="block text-sm font-medium text-gray-700 mb-2">Student ID / Name / Email</label>
            <input type="text" name="student_id" id="student_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter student ID, name, or email" required>
        </div>
        <div class="flex items-end">
            <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <i class="fas fa-search mr-2"></i>Search
            </button>
        </div>
    </form>
</div>

<!-- Student Information -->
<div id="studentResult" class="hidden bg-white rounded-lg shadow-sm border border-gray-200 p-6">
    <h2 class="text-lg font-semibold text-gray-800 mb-4">Student Information</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <h3 class="font-medium text-gray-700 mb-2">Personal Details</h3>
            <div class="space-y-2">
                <div>
                    <span class="text-sm text-gray-600">Name:</span>
                    <span id="studentName" class="text-sm text-gray-800 font-medium ml-2"></span>
                </div>
                <div>
                    <span class="text-sm text-gray-600">Student ID:</span>
                    <span id="studentId" class="text-sm text-gray-800 font-medium ml-2"></span>
                </div>
                <div>
                    <span class="text-sm text-gray-600">Email:</span>
                    <span id="studentEmail" class="text-sm text-gray-800 font-medium ml-2"></span>
                </div>
                <div>
                    <span class="text-sm text-gray-600">Department:</span>
                    <span id="studentDepartment" class="text-sm text-gray-800 font-medium ml-2"></span>
                </div>
            </div>
        </div>
        <div>
            <h3 class="font-medium text-gray-700 mb-2">Academic Information</h3>
            <div class="space-y-2">
                <div>
                    <span class="text-sm text-gray-600">Current Semester:</span>
                    <span id="currentSemester" class="text-sm text-gray-800 font-medium ml-2"></span>
                </div>
                <div>
                    <span class="text-sm text-gray-600">Current CGPA:</span>
                    <span id="cgpa" class="text-sm text-gray-800 font-medium ml-2"></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Error Message -->
<div id="errorMessage" class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
    <span id="errorText"></span>
</div>

<!-- Page-specific JavaScript -->
<script>
    // Student search functionality
    document.getElementById('studentSearchForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const errorMessage = document.getElementById('errorMessage');
        const studentResult = document.getElementById('studentResult');
        
        // Hide previous results
        errorMessage.classList.add('hidden');
        studentResult.classList.add('hidden');
        
        try {
            const response = await fetch('<?php echo e(route("admin.students.search")); ?>', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });
            
            const params = new URLSearchParams(formData);
            const searchResponse = await fetch(`<?php echo e(route("admin.students.search")); ?>?${params}`);
            const data = await searchResponse.json();
            
            if (data.success) {
                // Display student information
                document.getElementById('studentName').textContent = data.student.name;
                document.getElementById('studentId').textContent = data.student.id;
                document.getElementById('studentEmail').textContent = data.student.email;
                document.getElementById('studentDepartment').textContent = data.student.department;
                document.getElementById('currentSemester').textContent = data.student.current_semester;
                document.getElementById('cgpa').textContent = data.student.cgpa;
                
                studentResult.classList.remove('hidden');
            } else {
                // Display error message
                document.getElementById('errorText').textContent = data.message;
                errorMessage.classList.remove('hidden');
            }
        } catch (error) {
            console.error('Search error:', error);
            document.getElementById('errorText').textContent = 'An error occurred while searching. Please try again.';
            errorMessage.classList.remove('hidden');
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\student-hub\resources\views/admin/students/index.blade.php ENDPATH**/ ?>