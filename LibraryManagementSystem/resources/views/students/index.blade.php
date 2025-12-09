@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="page-header">
        <h1>Students</h1>
        <p>Manage registered students.</p>
    </div>

    <div class="card mb-3">
        <div class="form-row">
            <div class="form-group">
                <label>Search</label>
                <input type="text" name="q" form="student-search" placeholder="Name or student no." value="{{ request('q') }}">
            </div>
            <div class="form-group" style="align-self:flex-end;">
                <form id="student-search" method="GET" action="{{ route('students.index') }}">
                    <button type="submit" class="btn btn-secondary">Search</button>
                    <a href="{{ route('students.create') }}" class="btn btn-primary">+ Add Student</a>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <table>
            <thead>
            <tr>
                <th>#</th>
                <th>Student No.</th>
                <th>Name</th>
                <th>Course</th>
                <th>Year</th>
                <th style="width:120px;">Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->student_number }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->course }}</td>
                    <td>{{ $student->year_level }}</td>
                    <td>
                        <a href="{{ route('students.edit', $student) }}" class="btn btn-secondary" style="padding:4px 8px;">Edit</a>
                        <form action="{{ route('students.destroy', $student) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-secondary" style="padding:4px 8px;"
                                    onclick="return confirm('Delete this student?')">
                                Del
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;color:#9ca3af;">No students found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
