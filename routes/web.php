<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

// ==========================================
// BOOKS ONLY ROUTES - NO DASHBOARD, NO PROFILE
// ==========================================

// Home page redirects directly to books list
Route::get('/', function () {
    return redirect()->route('books.index');
});

// All book routes protected by authentication
Route::middleware(['auth'])->group(function () {
    // Books listing page (main page)
    Route::get('/books', [BookController::class, 'index'])->name('books.index');

    // Create new book
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');

    // Edit book
    Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');

    // Delete book (soft delete)
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');
});

// Authentication routes (login, register, logout only)
require __DIR__.'/auth.php';
