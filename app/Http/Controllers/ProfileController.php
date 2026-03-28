<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

// Redirect home page to books list
Route::get('/', function () {
    return redirect()->route('books.index');
});

// Books management routes (protected by auth)
Route::middleware(['auth'])->group(function () {
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');
});

// Authentication routes (login, register, logout)
require __DIR__.'/auth.php';
