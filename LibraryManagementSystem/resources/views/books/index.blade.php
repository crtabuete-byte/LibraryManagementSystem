@extends('layouts.app')

@section('title', 'Books')

@section('content')
    <div class="page-header">
        <h1>Books</h1>
        <p>Manage all books in the library.</p>
    </div>

    <div class="card mb-3">
        <form method="GET" action="{{ route('books.index') }}">
            <div class="form-row">
                <div class="form-group">
                    <label>Search</label>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Title or author">
                </div>
                <div class="form-group" style="align-self:flex-end;">
                    <button type="submit" class="btn btn-secondary">Search</button>
                    <a href="{{ route('books.create') }}" class="btn btn-primary">+ Add Book</a>
                </div>
            </div>
        </form>
    </div>

    <div class="card">
        <table>
            <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Author</th>
                <th>Copies</th>
                <th>Status</th>
                <th style="width:120px;">Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse($books as $book)
                <tr>
                    <td>{{ $book->id }}</td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->available_copies }} / {{ $book->total_copies }}</td>
                    <td>
                        @if($book->available_copies > 0)
                            <span class="badge badge-green">Available</span>
                        @else
                            <span class="badge badge-red">Out</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('books.edit', $book) }}" class="btn btn-secondary" style="padding:4px 8px;">Edit</a>
                        <form action="{{ route('books.destroy', $book) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-secondary" style="padding:4px 8px;"
                                    onclick="return confirm('Delete this book?')">
                                Del
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;color:#9ca3af;">No books found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
