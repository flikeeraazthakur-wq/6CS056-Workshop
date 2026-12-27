<x-layouts.app title="Edit Course">
    <h1>Edit Course</h1>

    @if ($errors->any())
        <div class="validation-summary" role="alert">
            <strong>Please correct the following errors:</strong>
        </div>
    @endif

    <form class="form" method="POST" action="{{ route('courses.update', $course) }}">
        @csrf
        @method('PUT')
        @include('course._form', ['course' => $course])
        <div class="form-actions">
            <button type="submit" class="button">Save Changes</button>
            <a class="button button-secondary" href="{{ route('courses.index') }}">Back to Courses</a>
        </div>
    </form>
</x-layouts.app>
