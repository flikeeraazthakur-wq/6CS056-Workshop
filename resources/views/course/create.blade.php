<x-layouts.app title="Create Course">
    <h1>Create Course</h1>

    @if ($errors->any())
        <div class="validation-summary" role="alert">
            <strong>Please correct the following errors:</strong>
        </div>
    @endif

    <form class="form" method="POST" action="{{ route('courses.store') }}">
        @csrf
        @include('course._form')
        <div class="form-actions">
            <button type="submit" class="button">Create Course</button>
            <a class="button button-secondary" href="{{ route('courses.index') }}">Back to Courses</a>
        </div>
    </form>
</x-layouts.app>
