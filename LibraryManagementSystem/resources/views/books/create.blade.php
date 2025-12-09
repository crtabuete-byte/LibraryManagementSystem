@extends('layouts.app')

@section('title', 'Add Book')

@section('content')
    <div class="page-header">
        <h1>Add Book</h1>
        <p>Register a new book in the library.</p>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('books.store') }}">
            @csrf {{-- CSRF protection for POST form [web:127][web:136] --}}

            <div class="form-row">
                <div class="form-group">
                    <label>Title *</label>
                    <input type="text" name="title" value="{{ old('title') }}" required>
                </div>
                <div class="form-group">
                    <label>Author *</label>
                    <input type="text" name="author" value="{{ old('author') }}" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>ISBN</label>
                    <input type="text" name="isbn" value="{{ old('isbn') }}">
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <input type="text" name="category" value="{{ old('category') }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Total Copies *</label>
                    <input type="number" name="total_copies" min="1" value="{{ old('total_copies', 1) }}" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-2">Save Book</button>
            <a href="{{ route('books.index') }}" class="btn btn-secondary mt-2">Cancel</a>
        </form>
    </div>
@endsection
