<x-layout title="Home | Student Portal">
    <div class="page-header">
        <h1>Welcome to the Student Portal</h1>
        <p class="subtitle">Your gateway to managing courses, information, and communication.</p>
    </div>

    <div class="content-section">
        <h2>Available Features</h2>
        <ul>
            <li>Browse the catalog of academic courses.</li>
            <li>Submit proposals for new courses.</li>
            <li>Contact student services or faculty members.</li>
        </ul>
        <div class="cta-container">
            <a href="{{ route('courses.index') }}" class="btn btn-primary">Browse Courses</a>
        </div>
    </div>
</x-layout>
