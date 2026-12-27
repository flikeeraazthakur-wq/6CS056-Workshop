<x-layouts.app title="Course Details">
    <h1>Course Details</h1>
    <dl class="details">
        <div><dt>ID</dt><dd>{{ $course->id }}</dd></div>
        <div><dt>Name</dt><dd>{{ $course->name }}</dd></div>
        <div><dt>Description</dt><dd>{{ $course->description ?? 'Not provided' }}</dd></div>
        <div><dt>Duration (weeks)</dt><dd>{{ $course->duration }}</dd></div>
        <div><dt>Fee</dt><dd>{{ $course->fee }}</dd></div>
        <div><dt>Difficulty</dt><dd>{{ $course->difficulty }}</dd></div>
        <div><dt>Active</dt><dd>{{ $course->is_active ? 'Yes' : 'No' }}</dd></div>
    </dl>
    <div class="form-actions">
        <a class="button" href="{{ route('courses.edit', $course) }}">Edit Course</a>
        <a class="button button-secondary" href="{{ route('courses.index') }}">Back to Courses</a>
    </div>
</x-layouts.app>
