<nav class="nav-container">
    <div class="nav-logo">
        <a href="{{ route('home') }}">StudentPortal</a>
    </div>
    <div class="nav-links">
        <a href="{{ route('home') }}" @class(['nav-link', 'active' => request()->routeIs('home')])>Home</a>
        <a href="{{ route('about') }}" @class(['nav-link', 'active' => request()->routeIs('about')])>About</a>
        <a href="{{ route('courses.index') }}" @class(['nav-link', 'active' => request()->routeIs('courses.*') && !request()->routeIs('courses.create')])>Courses</a>
        <a href="{{ route('courses.create') }}" @class(['nav-link', 'active' => request()->routeIs('courses.create')])>Propose Course</a>
        <a href="{{ route('contact') }}" @class(['nav-link', 'active' => request()->routeIs('contact')])>Contact</a>
    </div>
</nav>
