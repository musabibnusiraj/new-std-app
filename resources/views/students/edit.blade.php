@extends('layout')

@section('content')
    <h2>Edit Student</h2>

    <form action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Name</label>
        <input type="text" name="name" value="{{ old('name', $student->name) }}" class="form-control mb-3">

        <label>Email</label>
        <input type="text" name="email" value="{{ old('email', $student->email) }}" class="form-control mb-3">

        <label>Course</label>
        <input type="text" name="course" value="{{ old('course', $student->course) }}" class="form-control mb-3">

        <button class="btn btn-success">Update</button>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
    </form>
@endsection
