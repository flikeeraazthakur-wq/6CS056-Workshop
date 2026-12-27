<x-layouts.app title="Student Details">
    <h1>Student Details</h1>
    <dl class="details">
        <div><dt>ID</dt><dd>{{ $student->id }}</dd></div>
        <div><dt>Name</dt><dd>{{ $student->name }}</dd></div>
        <div><dt>Email</dt><dd>{{ $student->email }}</dd></div>
        <div><dt>Phone</dt><dd>{{ $student->phone }}</dd></div>
        <div><dt>Address</dt><dd>{{ $student->address ?? 'Not provided' }}</dd></div>
        <div><dt>Date of birth</dt><dd>{{ $student->date_of_birth?->format('Y-m-d') ?? 'Not provided' }}</dd></div>
        <div><dt>Age</dt><dd>{{ $student->age ?? 'Not available' }}</dd></div>
    </dl>
    <div class="form-actions">
        <a class="button" href="{{ route('students.edit', $student) }}">Edit Student</a>
        <a class="button button-secondary" href="{{ route('students.index') }}">Back to Students</a>
    </div>
</x-layouts.app>
