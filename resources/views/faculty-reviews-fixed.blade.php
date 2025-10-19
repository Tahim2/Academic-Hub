@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Rate Faculty</h1>
        <p class="text-gray-600 mt-2">Review and rate faculty members for your current semester courses</p>
    </div>

    <!-- Current Semester Info -->
    <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-info-circle text-blue-400"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-blue-800">
                    Your Current Semester
                </h3>
                <div class="mt-2 text-sm text-blue-700">
                    <p>{{ $currentSemesterDetails['display'] ?? 'Semester information not available' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Faculty and Courses Grid -->
    @if($facultyAssignments && $facultyAssignments->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($facultyAssignments as $assignment)
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-gray-900">
                                {{ $assignment->course->course_code }}
                            </h3>
                            <p class="text-sm text-gray-600 mb-2">{{ $assignment->course->course_name }}</p>
                            <div class="text-sm text-gray-500">
                                <i class="fas fa-user mr-1"></i>
                                {{ $assignment->faculty->name }}
                            </div>
                            <div class="text-sm text-gray-500 mt-1">
                                <i class="fas fa-graduation-cap mr-1"></i>
                                {{ $assignment->course->credits }} Credits
                            </div>
                        </div>
                        <div class="w-12 h-12 bg-blue-500 text-white rounded-lg flex items-center justify-center font-bold">
                            {{ substr($assignment->course->course_code, 0, 1) }}
                        </div>
                    </div>
                    
                    <button onclick="openReviewModal({{ json_encode($assignment) }})" 
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                        <i class="fas fa-star mr-2"></i>
                        Rate Faculty
                    </button>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <div class="w-24 h-24 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                <i class="fas fa-chalkboard-teacher text-4xl text-gray-400"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No Faculty Assignments</h3>
            <p class="text-gray-500 mb-4">There are no faculty assignments available for your current semester.</p>
            <div class="text-sm text-gray-400">
                <p>Current semester: {{ $currentSemesterDetails['display'] ?? 'Not available' }}</p>
                <p class="mt-1">Please check with your academic advisor if this seems incorrect.</p>
            </div>
        </div>
    @endif
</div>

<!-- Review Modal -->
<div id="reviewModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">Rate Faculty</h3>
                <button onclick="closeReviewModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        
        <form id="reviewForm" method="POST" action="{{ route('faculty-reviews.store') }}">
            @csrf
            <div class="px-6 py-4">
                <div id="modalContent">
                    <!-- Content will be populated by JavaScript -->
                </div>
                
                <!-- Rating Section -->
                <div class="mb-6">
                    <h4 class="text-sm font-medium text-gray-900 mb-4">Rate this Faculty</h4>
                    
                    <!-- Overall Rating -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Overall Rating</label>
                        <div class="flex items-center space-x-1">
                            @for($i = 1; $i <= 5; $i++)
                                <button type="button" onclick="setRating('overall_rating', {{ $i }})" 
                                        class="star-rating overall_rating text-2xl text-gray-300 hover:text-yellow-400 focus:outline-none transition-colors"
                                        data-rating="{{ $i }}">
                                    <i class="fas fa-star"></i>
                                </button>
                            @endfor
                        </div>
                        <input type="hidden" name="overall_rating" id="overall_rating" required>
                    </div>

                    <!-- Teaching Quality -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Teaching Quality</label>
                        <div class="flex items-center space-x-1">
                            @for($i = 1; $i <= 5; $i++)
                                <button type="button" onclick="setRating('teaching_quality', {{ $i }})" 
                                        class="star-rating teaching_quality text-xl text-gray-300 hover:text-yellow-400 focus:outline-none transition-colors"
                                        data-rating="{{ $i }}">
                                    <i class="fas fa-star"></i>
                                </button>
                            @endfor
                        </div>
                        <input type="hidden" name="teaching_quality" id="teaching_quality" required>
                    </div>

                    <!-- Communication -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Communication</label>
                        <div class="flex items-center space-x-1">
                            @for($i = 1; $i <= 5; $i++)
                                <button type="button" onclick="setRating('communication', {{ $i }})" 
                                        class="star-rating communication text-xl text-gray-300 hover:text-yellow-400 focus:outline-none transition-colors"
                                        data-rating="{{ $i }}">
                                    <i class="fas fa-star"></i>
                                </button>
                            @endfor
                        </div>
                        <input type="hidden" name="communication" id="communication" required>
                    </div>

                    <!-- Course Organization -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Course Organization</label>
                        <div class="flex items-center space-x-1">
                            @for($i = 1; $i <= 5; $i++)
                                <button type="button" onclick="setRating('course_organization', {{ $i }})" 
                                        class="star-rating course_organization text-xl text-gray-300 hover:text-yellow-400 focus:outline-none transition-colors"
                                        data-rating="{{ $i }}">
                                    <i class="fas fa-star"></i>
                                </button>
                            @endfor
                        </div>
                        <input type="hidden" name="course_organization" id="course_organization" required>
                    </div>

                    <!-- Helpfulness -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Helpfulness</label>
                        <div class="flex items-center space-x-1">
                            @for($i = 1; $i <= 5; $i++)
                                <button type="button" onclick="setRating('helpfulness', {{ $i }})" 
                                        class="star-rating helpfulness text-xl text-gray-300 hover:text-yellow-400 focus:outline-none transition-colors"
                                        data-rating="{{ $i }}">
                                    <i class="fas fa-star"></i>
                                </button>
                            @endfor
                        </div>
                        <input type="hidden" name="helpfulness" id="helpfulness" required>
                    </div>

                    <!-- Fairness -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Fairness</label>
                        <div class="flex items-center space-x-1">
                            @for($i = 1; $i <= 5; $i++)
                                <button type="button" onclick="setRating('fairness', {{ $i }})" 
                                        class="star-rating fairness text-xl text-gray-300 hover:text-yellow-400 focus:outline-none transition-colors"
                                        data-rating="{{ $i }}">
                                    <i class="fas fa-star"></i>
                                </button>
                            @endfor
                        </div>
                        <input type="hidden" name="fairness" id="fairness" required>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="review_text" class="block text-sm font-medium text-gray-700 mb-2">Review (Optional)</label>
                    <textarea name="review_text" id="review_text" rows="4" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
                              placeholder="Share your experience with this faculty member..."></textarea>
                </div>

                <div class="mb-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="anonymous" value="1" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        <span class="ml-2 text-sm text-gray-600">Submit anonymously</span>
                    </label>
                </div>
                
                <input type="hidden" name="faculty_id" id="facultyIdInput">
                <input type="hidden" name="course_id" id="courseIdInput">
            </div>
            
            <div class="px-6 py-4 bg-gray-50 flex justify-end space-x-3">
                <button type="button" onclick="closeReviewModal()" 
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                    Cancel
                </button>
                <button type="submit" 
                        class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700">
                    Submit Review
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let ratings = {
    overall_rating: 0,
    teaching_quality: 0,
    communication: 0,
    course_organization: 0,
    helpfulness: 0,
    fairness: 0
};

function openReviewModal(assignment) {
    const modal = document.getElementById('reviewModal');
    const modalContent = document.getElementById('modalContent');
    const facultyIdInput = document.getElementById('facultyIdInput');
    const courseIdInput = document.getElementById('courseIdInput');
    
    // Reset ratings
    ratings = {
        overall_rating: 0,
        teaching_quality: 0,
        communication: 0,
        course_organization: 0,
        helpfulness: 0,
        fairness: 0
    };
    resetAllStars();
    
    // Clear form
    document.getElementById('review_text').value = '';
    document.querySelector('input[name="anonymous"]').checked = false;
    
    // Set hidden inputs
    facultyIdInput.value = assignment.faculty_id;
    courseIdInput.value = assignment.course_id;
    
    // Set modal content
    modalContent.innerHTML = `
        <div class="mb-4 p-4 bg-blue-50 rounded-lg">
            <h4 class="font-medium text-blue-900">${assignment.course.course_code}</h4>
            <p class="text-sm text-blue-800">${assignment.course.course_name}</p>
            <p class="text-sm text-blue-700 mt-1">Faculty: ${assignment.faculty.name}</p>
        </div>
    `;
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeReviewModal() {
    const modal = document.getElementById('reviewModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function setRating(category, rating) {
    ratings[category] = rating;
    document.getElementById(category).value = rating;
    
    const stars = document.querySelectorAll(`.star-rating.${category}`);
    stars.forEach((star, index) => {
        if (index < rating) {
            star.classList.remove('text-gray-300');
            star.classList.add('text-yellow-400');
        } else {
            star.classList.remove('text-yellow-400');
            star.classList.add('text-gray-300');
        }
    });
}

function resetAllStars() {
    const allStars = document.querySelectorAll('.star-rating');
    allStars.forEach(star => {
        star.classList.remove('text-yellow-400');
        star.classList.add('text-gray-300');
    });
    
    // Clear hidden inputs
    Object.keys(ratings).forEach(category => {
        const input = document.getElementById(category);
        if (input) input.value = '';
    });
}

// Form submission
document.getElementById('reviewForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Check if all required ratings are provided
    const requiredRatings = ['overall_rating', 'teaching_quality', 'communication', 'course_organization', 'helpfulness', 'fairness'];
    const missingRatings = requiredRatings.filter(category => ratings[category] === 0);
    
    if (missingRatings.length > 0) {
        alert('Please provide ratings for all categories before submitting.');
        return false;
    }
    
    // Submit form
    const formData = new FormData(this);
    
    fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            closeReviewModal();
            window.location.reload();
        } else {
            alert(data.error || 'An error occurred while submitting your review.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while submitting your review.');
    });
});

// Close modal when clicking outside
document.getElementById('reviewModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeReviewModal();
    }
});
</script>
@endsection
