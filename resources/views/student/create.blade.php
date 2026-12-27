@extends('layouts.app')

@section('title', 'Create Student')

@section('content')
    <h1>Create Student</h1>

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

    <form method="POST" action="{{ route('students.store') }}">
        @csrf
        <p><label for="name">Name</label><br><input id="name" name="name" type="text" value="{{ old('name') }}" maxlength="255" required></p>
        <p><label for="email">Email</label><br><input id="email" name="email" type="email" value="{{ old('email') }}" maxlength="255" required></p>
        <p><label for="phone">Phone</label><br><input id="phone" name="phone" type="text" value="{{ old('phone') }}" maxlength="20" required></p>
        <p><label for="address">Address</label><br><textarea id="address" name="address" maxlength="500">{{ old('address') }}</textarea></p>
        <p><label for="date_of_birth">Date of birth</label><br><input id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth') }}"></p>
        <button type="submit">Create Student</button>
    </form>

    <p><a href="{{ route('students.index') }}">Back to Students</a></p>
@endsection
