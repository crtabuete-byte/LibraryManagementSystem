<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');

        $books = Book::when($q, function ($query) use ($q) {
                $query->where('title', 'like', "%{$q}%")
                      ->orWhere('author', 'like', "%{$q}%");
            })
            ->orderBy('title')
            ->get();

        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'author'         => 'required|string|max:255',
            'isbn'           => 'nullable|string|max:50',
            'category'       => 'nullable|string|max:100',
            'total_copies'   => 'required|integer|min:1',
        ]);

        $data['available_copies'] = $data['total_copies'];

        Book::create($data);

        return redirect()->route('books.index');
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'author'       => 'required|string|max:255',
            'isbn'         => 'nullable|string|max:50',
            'category'     => 'nullable|string|max:100',
            'total_copies' => 'required|integer|min:1',
        ]);

        // adjust available_copies when total_copies changes
        $difference = $data['total_copies'] - $book->total_copies;
        $book->available_copies += $difference;
        $book->fill($data);
        $book->save();

        return redirect()->route('books.index');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index');
    }
}
