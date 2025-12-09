@extends('layouts.app')

@section('title', 'Edit Book')

@section('content')
    <div class="page-header">
        <h1>Edit Book</h1>
        <p>Update book information.</p>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('books.update', $book) }}">
            @csrf
            @method('PUT') {{-- spoof PUT method for update [web:123][web:136] --}}

            <div class="form-row">
                <div class="form-group">
                    <label>Title *</label>
                    <input type="text" name="title" value="{{ old('title', $book->title) }}" required>
                </div>
                <div class="form-group">
                    <label>Author *</label>
                    <input type="text" name="author" value="{{ old('author', $book->author) }}" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>ISBN</label>
                    <input type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}">
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <input type="text" name="category" value="{{ old('category', $book->category) }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Total Copies *</label>
                    <input type="number" name="total_copies" min="1"
                           value="{{ old('total_copies', $book->total_copies) }}" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-2">Update Book</button>
            <a href="{{ route('books.index') }}" class="btn btn-secondary mt-2">Cancel</a>
        </form>
    </div>
@endsection
