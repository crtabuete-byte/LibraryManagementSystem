@extends('layouts.app')

@section('title', 'Reports')

@section('content')
    <div class="page-header">
        <h1>Reports</h1>
        <p>Summary of borrowed, returned, and overdue books.</p>
    </div>

    <div class="grid-4 mb-3">
        <div class="card">
            <p class="mb-2" style="font-size:12px;color:#6b7280;">Total Borrowed</p>
            <h2 style="font-size:22px;font-weight:600;">{{ $totalBorrowed }}</h2>
        </div>
        <div class="card">
            <p class="mb-2" style="font-size:12px;color:#6b7280;">Returned Today</p>
            <h2 style="font-size:22px;font-weight:600;">{{ $returnedToday }}</h2>
        </div>
        <div class="card">
            <p class="mb-2" style="font-size:12px;color:#6b7280;">Overdue</p>
            <h2 style="font-size:22px;font-weight:600;">{{ $overdueCount }}</h2>
        </div>
        <div class="card">
            <p class="mb-2" style="font-size:12px;color:#6b7280;">Active Borrows</p>
            <h2 style="font-size:22px;font-weight:600;">{{ $activeCount }}</h2>
        </div>
    </div>

    <div class="card mb-3">
        <h3 class="mb-2" style="font-size:16px;">Overdue Books</h3>
        <table>
            <thead>
            <tr>
                <th>#</th>
                <th>Student</th>
                <th>Book</th>
                <th>Due Date</th>
                <th>Days Late</th>
            </tr>
            </thead>
            <tbody>
            @forelse($overdueBooks as $row)
                <tr>
                    <td>{{ $row->id }}</td>
                    <td>{{ $row->student->name }}</td>
                    <td>{{ $row->book->title }}</td>
                    <td>{{ \Carbon\Carbon::parse($row->due_date)->format('Y-m-d') }}</td>
                    <td>{{ \Carbon\Carbon::parse($row->due_date)->diffInDays(now()) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;color:#9ca3af;">No overdue books.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
