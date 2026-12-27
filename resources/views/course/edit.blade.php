@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <h1>Edit Course</h1>

    @if ($errors->any())
        <div role="alert">
            <p>Please correct the following errors:</p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('courses.update', $course) }}">
        @csrf
        @method('PUT')
        <p><label for="name">Name</label><br><input id="name" name="name" type="text" value="{{ old('name', $course->name) }}" maxlength="255" required></p>
        <p><label for="description">Description</label><br><textarea id="description" name="description" maxlength="1000">{{ old('description', $course->description) }}</textarea></p>
        <p><label for="duration">Duration (weeks)</label><br><input id="duration" name="duration" type="number" min="1" max="520" value="{{ old('duration', $course->duration) }}" required></p>
        <p><label for="fee">Fee</label><br><input id="fee" name="fee" type="number" min="0" step="0.01" value="{{ old('fee', $course->fee) }}" required></p>
        <p>
            <label for="difficulty">Difficulty</label><br>
            <select id="difficulty" name="difficulty" required>
                @foreach (['Easy', 'Medium', 'Hard'] as $difficulty)
                    <option value="{{ $difficulty }}" @selected(old('difficulty', $course->difficulty) === $difficulty)>{{ $difficulty }}</option>
                @endforeach
            </select>
        </p>
        <p>
            <input type="hidden" name="is_active" value="0">
            <label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $course->is_active))> Active</label>
        </p>
        <button type="submit">Save Changes</button>
    </form>

    <p><a href="{{ route('courses.index') }}">Back to Courses</a></p>
@endsection
