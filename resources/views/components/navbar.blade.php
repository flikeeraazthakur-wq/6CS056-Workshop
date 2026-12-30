<nav class="navbar" aria-label="Primary navigation">
    <div class="container navbar-inner">
        <a class="brand" href="{{ route('students.index') }}">Training Institute</a>
        <div class="nav-links">
            @auth
                <a class="{{ request()->routeIs('students.*') ? 'active' : '' }}" href="{{ route('students.index') }}">Students</a>
                <a class="{{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">Courses</a>
                <form method="POST" action="{{ route('logout') }}" class="inline-form">
                    @csrf
                    <button type="submit" class="nav-button">Log Out</button>
                </form>
            @endauth
            @guest
                <a href="{{ route('register') }}">Register</a>
                <a href="{{ route('login') }}">Login</a>
            @endguest
        </div>
    </div>
</nav>
