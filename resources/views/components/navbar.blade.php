<nav class="navbar" aria-label="Primary navigation">
    <div class="container navbar-inner">
        <a class="brand" href="{{ route('students.index') }}">Training Institute</a>
        <div class="nav-links">
            <a class="{{ request()->routeIs('students.*') ? 'active' : '' }}" href="{{ route('students.index') }}">Students</a>
            <a class="{{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">Courses</a>
        </div>
    </div>
</nav>
