<?php

namespace App\Http\Controllers;

use App\Models\BorrowReturn;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $totalBorrowed = BorrowReturn::count();
        $activeCount   = BorrowReturn::whereNull('return_date')->count();
        $overdueCount  = BorrowReturn::whereNull('return_date')
            ->where('due_date', '<', now())
            ->count();
        $returnedToday = BorrowReturn::whereNotNull('return_date')
            ->whereDate('return_date', now()->toDateString())
            ->count();

        $overdueBooks = BorrowReturn::with(['student', 'book'])
            ->whereNull('return_date')
            ->where('due_date', '<', now())
            ->orderBy('due_date')
            ->get();

        return view('reports.index', compact(
            'totalBorrowed',
            'activeCount',
            'overdueCount',
            'returnedToday',
            'overdueBooks'
        ));
    }
}
