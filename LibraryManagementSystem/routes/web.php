<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\BorrowReturnController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('books', BookController::class);
Route::resource('students', StudentController::class);

Route::get('/borrow-return', [BorrowReturnController::class, 'index'])->name('borrow-return.index');
Route::post('/borrow-return/borrow', [BorrowReturnController::class, 'borrow'])->name('borrow-return.borrow');
Route::post('/borrow-return/return', [BorrowReturnController::class, 'return'])->name('borrow-return.return');

Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
