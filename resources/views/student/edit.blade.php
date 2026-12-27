@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <h1>Edit Student</h1>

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

    <form method="POST" action="{{ route('students.update', $student) }}">
        @csrf
        @method('PUT')
        <p><label for="name">Name</label><br><input id="name" name="name" type="text" value="{{ old('name', $student->name) }}" maxlength="255" required></p>
        <p><label for="email">Email</label><br><input id="email" name="email" type="email" value="{{ old('email', $student->email) }}" maxlength="255" required></p>
        <p><label for="phone">Phone</label><br><input id="phone" name="phone" type="text" value="{{ old('phone', $student->phone) }}" maxlength="20" required></p>
        <p><label for="address">Address</label><br><textarea id="address" name="address" maxlength="500">{{ old('address', $student->address) }}</textarea></p>
        <p><label for="date_of_birth">Date of birth</label><br><input id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}"></p>
        <button type="submit">Save Changes</button>
    </form>

    <p><a href="{{ route('students.index') }}">Back to Students</a></p>
@endsection
