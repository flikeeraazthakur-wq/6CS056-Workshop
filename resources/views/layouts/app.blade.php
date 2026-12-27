<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Training Institute')</title>
</head>
<body>
    <nav>
        <a href="{{ route('students.index') }}">Students</a>
        |
        <a href="{{ route('courses.index') }}">Courses</a>
    </nav>

    @if (session('success'))
        <p role="status">{{ session('success') }}</p>
    @endif

    <main>
        @yield('content')
    </main>
</body>
</html>
