<x-layout title="Propose Course | Student Portal">
    <div class="page-header">
        <h1>Propose a New Course</h1>
        <p class="subtitle">Submit a proposal for a new undergraduate course to the academic board.</p>
    </div>

    <div class="form-container">
        <form action="{{ route('courses.store') }}" method="POST" class="course-form">
            @csrf
            
            <div class="form-group">
                <label for="code">Course Code</label>
                <input type="text" name="code" id="code" placeholder="e.g. CS101" required class="form-input">
            </div>

            <div class="form-group">
                <label for="title">Course Title</label>
                <input type="text" name="title" id="title" placeholder="e.g. Introduction to Programming" required class="form-input">
            </div>

            <div class="form-group">
                <label for="units">Credit Units</label>
                <input type="number" name="units" id="units" min="1" max="5" value="3" required class="form-input">
            </div>

            <div class="form-group">
                <label for="description">Course Description</label>
                <textarea name="description" id="description" rows="5" placeholder="Provide a brief course description..." required class="form-input"></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Submit Proposal</button>
                <a href="{{ route('courses.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</x-layout>
