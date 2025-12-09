<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Student;
use App\Models\BorrowReturn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowReturnController extends Controller
{
    public function index()
    {
        $students       = Student::orderBy('name')->get();
        $availableBooks = Book::where('available_copies', '>', 0)->orderBy('title')->get();

        $activeBorrows = BorrowReturn::with(['student', 'book'])
            ->whereNull('return_date')
            ->orderBy('borrow_date', 'desc')
            ->get();

        return view('borrow-return.index', compact('students', 'availableBooks', 'activeBorrows'));
    }

    public function borrow(Request $request)
    {
        $data = $request->validate([
            'student_id'  => 'required|exists:students,id',
            'book_id'     => 'required|exists:books,id',
            'borrow_date' => 'required|date',
            'due_date'    => 'required|date|after_or_equal:borrow_date',
        ]);

        DB::transaction(function () use ($data) {
            $book = Book::lockForUpdate()->findOrFail($data['book_id']);

            if ($book->available_copies <= 0) {
                abort(400, 'No available copies');
            }

            BorrowReturn::create([
                'student_id'  => $data['student_id'],
                'book_id'     => $data['book_id'],
                'borrow_date' => $data['borrow_date'],
                'due_date'    => $data['due_date'],
            ]);

            $book->available_copies -= 1;
            $book->save();
        });

        return redirect()->route('borrow-return.index');
    }

    public function return(Request $request)
    {
        $data = $request->validate([
            'borrow_return_id' => 'required|exists:borrow_returns,id',
        ]);

        DB::transaction(function () use ($data) {
            $record = BorrowReturn::lockForUpdate()->findOrFail($data['borrow_return_id']);

            if ($record->return_date) {
                return;
            }

            $record->return_date = now();
            $record->save();

            $book = Book::findOrFail($record->book_id);
            $book->available_copies += 1;
            $book->save();
        });

        return redirect()->route('borrow-return.index');
    }
}
