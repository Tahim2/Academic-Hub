

<?php $__env->startSection('title', 'Faculty Reviews - Academic Hub Admin'); ?>

<?php $__env->startSection('admin-content'); ?>
<!-- Header -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-2">Faculty Reviews</h1>
    <p class="text-gray-600">View faculty reviews and ratings by department</p>
</div>

<!-- Department Selection -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
    <h2 class="text-lg font-semibold text-gray-800 mb-4">Select Department</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="department_select" class="block text-sm font-medium text-gray-700 mb-2">Department</label>
            <select id="department_select" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Select Department</option>
                <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($department->id); ?>"><?php echo e($department->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="flex items-end">
            <button onclick="loadFacultyReviews()" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <i class="fas fa-search mr-2"></i>Load Reviews
            </button>
        </div>
    </div>
</div>

<!-- Loading State -->
<div id="loading" class="hidden text-center py-8">
    <i class="fas fa-spinner fa-spin text-3xl text-gray-400"></i>
    <p class="text-gray-600 mt-2">Loading faculty reviews...</p>
</div>

<!-- Faculty Reviews List -->
<div id="facultyReviewsContainer" class="hidden">
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">Faculty Reviews</h2>
        </div>
        <div id="facultyReviewsList"></div>
    </div>
</div>

<!-- No Results Message -->
<div id="noResults" class="hidden text-center py-8">
    <i class="fas fa-search text-3xl text-gray-400 mb-2"></i>
    <p class="text-gray-600">No faculty reviews found for the selected department.</p>
</div>

<!-- Error Message -->
<div id="errorMessage" class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
    <span id="errorText"></span>
</div>

<!-- Page-specific JavaScript -->
<script>
    // Load faculty reviews functionality
    async function loadFacultyReviews() {
        const departmentId = document.getElementById('department_select').value;
        
        if (!departmentId) {
            alert('Please select a department first.');
            return;
        }

        // Show loading state
        hideAllStates();
        document.getElementById('loading').classList.remove('hidden');

        try {
            const response = await fetch(`<?php echo e(route('admin.faculty-reviews.by-department')); ?>?department_id=${departmentId}`);
            const data = await response.json();

            if (data.success) {
                if (data.faculties.length === 0) {
                    hideAllStates();
                    document.getElementById('noResults').classList.remove('hidden');
                } else {
                    displayFacultyReviews(data.faculties);
                }
            } else {
                showError('Failed to load faculty reviews.');
            }
        } catch (error) {
            console.error('Load error:', error);
            showError('An error occurred while loading reviews. Please try again.');
        }
    }

    function displayFacultyReviews(faculties) {
        hideAllStates();
        
        const container = document.getElementById('facultyReviewsList');
        container.innerHTML = '';

        faculties.forEach(faculty => {
            const facultyCard = createFacultyCard(faculty);
            container.appendChild(facultyCard);
        });

        document.getElementById('facultyReviewsContainer').classList.remove('hidden');
    }

    function createFacultyCard(faculty) {
        const card = document.createElement('div');
        card.className = 'border-b border-gray-200 p-6';
        
        const starsHtml = generateStarsHtml(faculty.average_rating);
        
        const recentReviewsHtml = faculty.recent_reviews.map(review => `
            <div class="bg-gray-50 p-3 rounded-lg">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-gray-600">${review.student_name}</span>
                    <div class="flex items-center">
                        ${generateStarsHtml(review.rating)}
                        <span class="ml-2 text-sm text-gray-500">${review.created_at}</span>
                    </div>
                </div>
                <p class="text-sm text-gray-700">${review.comment || 'No comment provided'}</p>
            </div>
        `).join('');

        card.innerHTML = `
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <div class="flex items-center mb-2">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                            <span class="text-lg font-bold text-blue-800">${faculty.name.substring(0, 2).toUpperCase()}</span>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">${faculty.name}</h3>
                            <p class="text-sm text-gray-600">${faculty.email}</p>
                            <p class="text-sm text-gray-500">${faculty.department}</p>
                        </div>
                    </div>
                </div>
                <div class="text-right">
                    <div class="flex items-center mb-1">
                        ${starsHtml}
                        <span class="ml-2 text-sm font-medium text-gray-700">${faculty.average_rating}</span>
                    </div>
                    <p class="text-sm text-gray-500">${faculty.total_reviews} review(s)</p>
                </div>
            </div>
            ${faculty.recent_reviews.length > 0 ? `
                <div class="mt-4">
                    <h4 class="text-sm font-medium text-gray-700 mb-3">Recent Reviews:</h4>
                    <div class="space-y-3">
                        ${recentReviewsHtml}
                    </div>
                </div>
            ` : `
                <div class="mt-4 text-center py-4 bg-gray-50 rounded-lg">
                    <p class="text-sm text-gray-500">No reviews available</p>
                </div>
            `}
        `;

        return card;
    }

    function generateStarsHtml(rating) {
        const fullStars = Math.floor(rating);
        const hasHalfStar = rating % 1 !== 0;
        const emptyStars = 5 - fullStars - (hasHalfStar ? 1 : 0);

        let starsHtml = '';
        
        // Full stars
        for (let i = 0; i < fullStars; i++) {
            starsHtml += '<i class="fas fa-star star-rating"></i>';
        }
        
        // Half star
        if (hasHalfStar) {
            starsHtml += '<i class="fas fa-star-half-alt star-rating"></i>';
        }
        
        // Empty stars
        for (let i = 0; i < emptyStars; i++) {
            starsHtml += '<i class="far fa-star star-rating"></i>';
        }

        return starsHtml;
    }

    function hideAllStates() {
        document.getElementById('loading').classList.add('hidden');
        document.getElementById('facultyReviewsContainer').classList.add('hidden');
        document.getElementById('noResults').classList.add('hidden');
        document.getElementById('errorMessage').classList.add('hidden');
    }

    function showError(message) {
        hideAllStates();
        document.getElementById('errorText').textContent = message;
        document.getElementById('errorMessage').classList.remove('hidden');
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\student-hub\resources\views/admin/faculty-reviews/index.blade.php ENDPATH**/ ?>