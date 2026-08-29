<x-layout title="Courses Catalog | Student Portal">
    <div class="page-header">
        <h1>Courses Catalog</h1>
        <p class="subtitle">Browse available undergraduate and graduate course offerings.</p>
    </div>

    <div class="search-bar">
        <form action="{{ route('courses.index') }}" method="GET" class="search-form">
            <input type="text" name="q" value="{{ $search }}" placeholder="Search by code or title..." class="form-input">
            <button type="submit" class="btn btn-secondary">Search</button>
            @if(!empty($search))
                <a href="{{ route('courses.index') }}" class="btn btn-link">Clear</a>
            @endif
        </form>
        @if(!empty($search))
            <p class="search-results-info">Showing results for: <strong>"{{ $search }}"</strong> ({{ count($courses) }} found)</p>
        @endif
    </div>

    <div class="courses-grid">
        @forelse ($courses as $course)
            <x-course-card
                :code="$course['code']"
                :title="$course['title']"
                :units="$course['units']"
            >
                <p>{{ $course['description'] }}</p>
            </x-course-card>
        @empty
            <p class="no-results">No courses found matching the search criteria.</p>
        @endforelse
    </div>
</x-layout>
