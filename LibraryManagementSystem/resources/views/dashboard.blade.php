@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="page-header">
        <h1>Dashboard</h1>
        <p>Quick overview of the library status.</p>
    </div>

    <div class="grid-4 mb-3">
        <div class="card">
            <p class="mb-2" style="font-size:12px;color:#6b7280;">Total Books</p>
            <h2 style="font-size:22px;font-weight:600;">{{ $totalBooks }}</h2>
        </div>
        <div class="card">
            <p class="mb-2" style="font-size:12px;color:#6b7280;">Available Books</p>
            <h2 style="font-size:22px;font-weight:600;">{{ $availableBooks }}</h2>
        </div>
        <div class="card">
            <p class="mb-2" style="font-size:12px;color:#6b7280;">Borrowed Books</p>
            <h2 style="font-size:22px;font-weight:600;">{{ $borrowedCount }}</h2>
        </div>
        <div class="card">
            <p class="mb-2" style="font-size:12px;color:#6b7280;">Total Students</p>
            <h2 style="font-size:22px;font-weight:600;">{{ $totalStudents }}</h2>
        </div>
    </div>

    <div class="card">
        <p style="font-size:13px;color:#6b7280;">
            Use the sidebar to manage books, students, and borrowing transactions.
        </p>
    </div>
@endsection
