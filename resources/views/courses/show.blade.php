<x-layout title="{{ $course['code'] }} Details | Student Portal">
    <div class="page-header">
        <h1>Course Details: {{ $course['code'] }}</h1>
        <p class="subtitle">{{ $course['title'] }}</p>
    </div>

    <div class="course-details-container">
        <x-alert type="success">
            <strong>Active Course:</strong> This course is currently accepting enrollments for the upcoming semester.
        </x-alert>

        <div class="details-card">
            <h2>Course Specifications</h2>
            <div class="detail-row">
                <span class="detail-label">Course Code:</span>
                <span class="detail-value">{{ $course['code'] }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Credit Units:</span>
                <span class="detail-value">{{ $course['units'] }} Units</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Description:</span>
                <p class="detail-description">{{ $course['description'] }}</p>
            </div>
        </div>

        <div class="actions-container">
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">&larr; Back to Catalog</a>
        </div>
    </div>
</x-layout>
