@extends('layout')

@section('content')
    <h2>Add Student</h2>

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <label>Name</label>
        <input type="text" name="name" value="{{ old('name') }}" class="form-control mb-3">

        <label>Email</label>
        <input type="text" name="email" value="{{ old('email') }}" class="form-control mb-3">

        <label>Course</label>
        <input type="text" name="course" value="{{ old('course') }}" class="form-control mb-3">

        <button class="btn btn-success">Save</button>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
    </form>
@endsection
