@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <h1>Course Details</h1>
    <dl>
        <dt>ID</dt><dd>{{ $course->id }}</dd>
        <dt>Name</dt><dd>{{ $course->name }}</dd>
        <dt>Description</dt><dd>{{ $course->description ?? 'Not provided' }}</dd>
        <dt>Duration (weeks)</dt><dd>{{ $course->duration }}</dd>
        <dt>Fee</dt><dd>{{ $course->fee }}</dd>
        <dt>Difficulty</dt><dd>{{ $course->difficulty }}</dd>
        <dt>Active</dt><dd>{{ $course->is_active ? 'Yes' : 'No' }}</dd>
    </dl>
    <p><a href="{{ route('courses.edit', $course) }}">Edit Course</a></p>
    <p><a href="{{ route('courses.index') }}">Back to Courses</a></p>
@endsection
