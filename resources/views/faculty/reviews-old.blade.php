<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>My Reviews - Academic Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('faculty.dashboard') }}" class="text-blue-600 hover:text-blue-700">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                    <h1 class="text-xl font-semibold text-gray-900">My Reviews</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-600">{{ $user->name }}</span>
                    <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                        <span class="text-white text-sm font-medium">{{ substr($user->name, 0, 1) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <i class="fas fa-comments text-blue-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Reviews</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $reviews->total() }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-yellow-100 rounded-lg">
                        <i class="fas fa-star text-yellow-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Average Rating</p>
                        <p class="text-2xl font-bold text-gray-900">
                            @php
                                $allReviews = $reviews->getCollection();
                                $avgRating = $allReviews->count() > 0 ? $allReviews->avg('overall_rating') : 0;
                            @endphp
                            {{ $avgRating > 0 ? number_format($avgRating, 1) : 'N/A' }}
                        </p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-green-100 rounded-lg">
                        <i class="fas fa-book text-green-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Courses Reviewed</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $reviews->getCollection()->unique('course_id')->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reviews List -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Student Reviews</h2>
                <p class="text-sm text-gray-600">Reviews submitted by students for your courses</p>
            </div>

            @if($reviews->count() > 0)
                <div class="divide-y divide-gray-200">
                    @foreach($reviews as $review)
                        <div class="px-6 py-6">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-4 mb-3">
                                        <div class="flex items-center">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $review->overall_rating)
                                                    <i class="fas fa-star text-yellow-400"></i>
                                                @else
                                                    <i class="far fa-star text-gray-300"></i>
                                                @endif
                                            @endfor
                                            <span class="ml-2 text-sm font-medium text-gray-900">{{ number_format($review->overall_rating, 1) }}</span>
                                        </div>
                                        <span class="text-sm text-gray-500">•</span>
                                        <span class="text-sm font-medium text-blue-600">{{ $review->course->course_code ?? 'Unknown Course' }}</span>
                                        <span class="text-sm text-gray-500">{{ $review->course->course_name ?? '' }}</span>
                                    </div>
                                    
                                    @if($review->review_text)
                                        <p class="text-gray-700 mb-4">{{ $review->review_text }}</p>
                                    @endif

                                    <!-- Detailed Ratings -->
                                    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 text-sm">
                                        <div class="text-center">
                                            <p class="font-medium text-gray-600">Teaching</p>
                                            <p class="text-lg font-bold text-gray-900">{{ number_format($review->teaching_quality, 1) }}</p>
                                        </div>
                                        <div class="text-center">
                                            <p class="font-medium text-gray-600">Communication</p>
                                            <p class="text-lg font-bold text-gray-900">{{ number_format($review->communication, 1) }}</p>
                                        </div>
                                        <div class="text-center">
                                            <p class="font-medium text-gray-600">Organization</p>
                                            <p class="text-lg font-bold text-gray-900">{{ number_format($review->course_organization, 1) }}</p>
                                        </div>
                                        <div class="text-center">
                                            <p class="font-medium text-gray-600">Helpfulness</p>
                                            <p class="text-lg font-bold text-gray-900">{{ number_format($review->helpfulness, 1) }}</p>
                                        </div>
                                        <div class="text-center">
                                            <p class="font-medium text-gray-600">Fairness</p>
                                            <p class="text-lg font-bold text-gray-900">{{ number_format($review->fairness, 1) }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="ml-6 text-right">
                                    <p class="text-sm text-gray-500">
                                        @if($review->is_anonymous)
                                            Anonymous Student
                                        @else
                                            {{ $review->user->name ?? 'Unknown Student' }}
                                        @endif
                                    </p>
                                    <p class="text-xs text-gray-400">{{ $review->created_at->format('M j, Y') }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $reviews->links() }}
                </div>
            @else
                <div class="px-6 py-12 text-center">
                    <div class="w-24 h-24 mx-auto mb-4 text-gray-300">
                        <i class="fas fa-comments text-6xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No Reviews Yet</h3>
                    <p class="text-gray-600">You haven't received any student reviews yet. Reviews will appear here once students submit feedback for your courses.</p>
                </div>
            @endif
        </div>
    </main>
</body>
</html>
