<x-layouts.app title="Edit Student">
    <h1>Edit Student</h1>

    @if ($errors->any())
        <div class="validation-summary" role="alert">
            <strong>Please correct the following errors:</strong>
        </div>
    @endif

    <form class="form" method="POST" action="{{ route('students.update', $student) }}">
        @csrf
        @method('PUT')
        <x-students.form :student="$student" />
        <div class="form-actions">
            <button type="submit" class="button">Save Changes</button>
            <a class="button button-secondary" href="{{ route('students.index') }}">Back to Students</a>
        </div>
    </form>
</x-layouts.app>
