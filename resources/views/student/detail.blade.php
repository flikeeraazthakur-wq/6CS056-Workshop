@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <h1>Student Details</h1>
    <dl>
        <dt>ID</dt><dd>{{ $student->id }}</dd>
        <dt>Name</dt><dd>{{ $student->name }}</dd>
        <dt>Email</dt><dd>{{ $student->email }}</dd>
        <dt>Phone</dt><dd>{{ $student->phone }}</dd>
        <dt>Address</dt><dd>{{ $student->address ?? 'Not provided' }}</dd>
        <dt>Date of birth</dt><dd>{{ $student->date_of_birth?->format('Y-m-d') ?? 'Not provided' }}</dd>
    </dl>
    <p><a href="{{ route('students.edit', $student) }}">Edit Student</a></p>
    <p><a href="{{ route('students.index') }}">Back to Students</a></p>
@endsection
