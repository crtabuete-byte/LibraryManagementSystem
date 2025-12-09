@extends('layouts.app')

@section('title', 'Add Student')

@section('content')
    <div class="page-header">
        <h1>Add Student</h1>
        <p>Register a new student in the system.</p>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('students.store') }}">
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label>Student Number *</label>
                    <input type="text" name="student_number" value="{{ old('student_number') }}" required>
                </div>
                <div class="form-group">
                    <label>Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Course</label>
                    <input type="text" name="course" value="{{ old('course') }}">
                </div>
                <div class="form-group">
                    <label>Year Level</label>
                    <input type="text" name="year_level" value="{{ old('year_level') }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Email</label>
                    <input type="text" name="email" value="{{ old('email') }}">
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}">
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-2">Save Student</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary mt-2">Cancel</a>
        </form>
    </div>
@endsection
