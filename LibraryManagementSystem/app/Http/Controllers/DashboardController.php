<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Student;
use App\Models\BorrowReturn;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks     = Book::count();
        $availableBooks = Book::sum('available_copies');
        $borrowedCount  = BorrowReturn::whereNull('return_date')->count();
        $totalStudents  = Student::count();

        return view('dashboard', compact(
            'totalBooks',
            'availableBooks',
            'borrowedCount',
            'totalStudents'
        ));
    }
}
