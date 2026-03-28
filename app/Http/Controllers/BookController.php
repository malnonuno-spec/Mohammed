<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the books (only active books).
     */
    public function index()
    {
        // Fetch only books with status = 1 (active)
        $books = Book::where('status', 1)->get();

        // Return the view with books data
        return view('books.index', compact('books'));
    }

    /**
     * Show the form for creating a new book.
     */
    public function create()
    {
        return view('books.create');
    }

    /**
     * Store a newly created book in the database.
     */
    public function store(Request $request)
    {
        // Validate incoming request data
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'year_published' => 'required|integer|min:1000|max:' . date('Y'),
        ]);

        // Create new book with status default 1 (active)
        Book::create([
            'title' => $validated['title'],
            'author' => $validated['author'],
            'year_published' => $validated['year_published'],
            'status' => 1, // Explicitly set status to active
        ]);

        // Redirect to books list with success message
        return redirect()->route('books.index')->with('success', 'Book added successfully!');
    }

    /**
     * Show the form for editing the specified book.
     */
    public function edit(Book $book)
    {
        // Ensure we only edit active books (optional but safe)
        if ($book->status === 0) {
            return redirect()->route('books.index')->with('error', 'Book not found.');
        }

        return view('books.edit', compact('book'));
    }

    /**
     * Update the specified book in the database.
     */
    public function update(Request $request, Book $book)
    {
        // Validate incoming request data
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'year_published' => 'required|integer|min:1000|max:' . date('Y'),
        ]);

        // Update the book details
        $book->update($validated);

        // Redirect to books list with success message
        return redirect()->route('books.index')->with('success', 'Book updated successfully!');
    }

    /**
     * Soft delete the specified book by changing status to 0.
     */
    public function destroy(Book $book)
    {
        // Soft delete: change status to 0 instead of actual deletion
        $book->update(['status' => 0]);

        // Redirect back with success message
        return redirect()->route('books.index')->with('success', 'Book deleted successfully!');
    }
}
