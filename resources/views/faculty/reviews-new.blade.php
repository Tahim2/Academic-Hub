@extends('layouts.faculty')

@section('title', 'My Reviews - Faculty Portal')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Page Header -->
    <div class="bg-white shadow">
        <div class="container mx-auto px-4 lg:px-6 py-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">My Reviews</h1>
                    <p class="text-gray-600 mt-1">Reviews submitted by students for your courses</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 lg:px-6 py-8">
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
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($reviews->avg('overall_rating') ?: 0, 1) }}</p>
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
                        <p class="text-2xl font-bold text-gray-900">{{ $reviews->pluck('course_id')->unique()->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reviews Section -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900">Student Reviews</h2>
                <p class="text-gray-600 text-sm mt-1">Reviews submitted by students for your courses</p>
            </div>
            
            <div class="p-6">
                @if($reviews->count() > 0)
                    <div class="space-y-6">
                        @foreach($reviews as $review)
                        <div class="border border-gray-200 rounded-lg p-6">
                            <!-- Review Header -->
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex items-center space-x-4">
                                    <!-- Star Rating -->
                                    <div class="flex items-center">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star {{ $i <= $review->overall_rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                        @endfor
                                        <span class="ml-2 text-gray-600">{{ number_format($review->overall_rating, 1) }}</span>
                                    </div>
                                    
                                    <!-- Course Info -->
                                    <div class="text-sm">
                                        <span class="font-medium text-blue-600">{{ $review->course->course_code ?? 'N/A' }}</span>
                                        <span class="text-gray-600 ml-1">{{ $review->course->course_name ?? 'Unknown Course' }}</span>
                                    </div>
                                </div>
                                
                                <!-- Review Date and Student -->
                                <div class="text-right text-sm text-gray-500">
                                    <div>{{ $review->student->name ?? 'Anonymous Student' }}</div>
                                    <div>{{ $review->created_at->format('M d, Y') }}</div>
                                </div>
                            </div>

                            <!-- Review Text -->
                            @if($review->review_text)
                            <div class="mb-4">
                                <p class="text-gray-700 italic">"{{ $review->review_text }}"</p>
                            </div>
                            @endif

                            <!-- Detailed Ratings -->
                            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 text-center text-sm">
                                <div>
                                    <div class="font-medium text-gray-600 mb-1">Teaching</div>
                                    <div class="font-bold text-gray-900">{{ number_format($review->teaching_rating, 1) }}</div>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-600 mb-1">Communication</div>
                                    <div class="font-bold text-gray-900">{{ number_format($review->communication_rating, 1) }}</div>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-600 mb-1">Organization</div>
                                    <div class="font-bold text-gray-900">{{ number_format($review->organization_rating, 1) }}</div>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-600 mb-1">Helpfulness</div>
                                    <div class="font-bold text-gray-900">{{ number_format($review->helpfulness_rating, 1) }}</div>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-600 mb-1">Fairness</div>
                                    <div class="font-bold text-gray-900">{{ number_format($review->fairness_rating, 1) }}</div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $reviews->links() }}
                    </div>
                @else
                    <div class="text-center py-12">
                        <i class="fas fa-comments text-gray-300 text-6xl mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No Reviews Yet</h3>
                        <p class="text-gray-600">You haven't received any student reviews yet. Reviews will appear here once students submit them.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
