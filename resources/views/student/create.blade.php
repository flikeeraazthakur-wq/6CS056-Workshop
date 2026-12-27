<x-layouts.app title="Create Student">
    <h1>Create Student</h1>

    @if ($errors->any())
        <div class="validation-summary" role="alert">
            <strong>Please correct the following errors:</strong>
        </div>
    @endif

    <form class="form" method="POST" action="{{ route('students.store') }}">
        @csrf
        <x-students.form />
        <div class="form-actions">
            <button type="submit" class="button">Create Student</button>
            <a class="button button-secondary" href="{{ route('students.index') }}">Back to Students</a>
        </div>
    </form>
</x-layouts.app>
