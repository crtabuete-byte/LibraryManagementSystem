@extends('layouts.app')

@section('title', 'Borrow / Return')

@section('content')
    <div class="page-header">
        <h1>Borrow / Return</h1>
        <p>Issue and return books for students.</p>
    </div>

    <div class="card mb-3">
        <h3 class="mb-2" style="font-size:16px;">Borrow Book</h3>
        <form method="POST" action="{{ route('borrow-return.borrow') }}">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label>Student</label>
                    <select name="student_id" required>
                        <option value="">Select student</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}">{{ $student->student_number }} - {{ $student->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Book</label>
                    <select name="book_id" required>
                        <option value="">Select available book</option>
                        @foreach($availableBooks as $book)
                            <option value="{{ $book->id }}">{{ $book->title }} ({{ $book->available_copies }} left)</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Borrow Date</label>
                    <input type="date" name="borrow_date" value="{{ now()->toDateString() }}" required>
                </div>
                <div class="form-group">
                    <label>Due Date</label>
                    <input type="date" name="due_date" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-2">Borrow</button>
        </form>
    </div>

    <div class="card">
        <h3 class="mb-2" style="font-size:16px;">Currently Borrowed</h3>
        <table>
            <thead>
            <tr>
                <th>#</th>
                <th>Student</th>
                <th>Book</th>
                <th>Borrow Date</th>
                <th>Due Date</th>
                <th>Status</th>
                <th style="width:110px;">Action</th>
            </tr>
            </thead>
            <tbody>
            @forelse($activeBorrows as $row)
                <tr>
                    <td>{{ $row->id }}</td>
                    <td>{{ $row->student->name }}</td>
                    <td>{{ $row->book->title }}</td>
                    <td>{{ \Carbon\Carbon::parse($row->borrow_date)->format('Y-m-d') }}</td>
                    <td>{{ \Carbon\Carbon::parse($row->due_date)->format('Y-m-d') }}</td>
                    <td>
                        @if($row->due_date < now())
                            <span class="badge badge-red">Overdue</span>
                        @else
                            <span class="badge badge-gray">On Time</span>
                        @endif
                    </td>
                    <td>
                        <form method="POST" action="{{ route('borrow-return.return') }}">
                            @csrf
                            <input type="hidden" name="borrow_return_id" value="{{ $row->id }}">
                            <button class="btn btn-secondary" style="padding:4px 8px;">Return</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;color:#9ca3af;">No active borrows.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
