@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">📖 All Books</h2>
    <a href="{{ route('books.create') }}" class="btn btn-primary">
        + Add New Book
    </a>
</div>

@if($books->count() > 0)
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th style="width: 5%">#</th>
                            <th style="width: 35%">Title</th>
                            <th style="width: 30%">Author</th>
                            <th style="width: 15%">Year</th>
                            <th style="width: 15%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($books as $book)
                        <tr>
                            <td>{{ $book->id }}</td>
                            <td>
                                <strong>{{ $book->title }}</strong>
                            </td>
                            <td>{{ $book->author }}</td>
                            <td>
                                <span class="badge bg-secondary">{{ $book->year_published }}</span>
                            </td>
                            <td>
                                <a href="{{ route('books.edit', $book) }}"
                                   class="btn btn-warning btn-sm">
                                    ✏️ Edit
                                </a>
                                <form action="{{ route('books.destroy', $book) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Are you sure you want to delete this book?')">
                                        🗑️ Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@else
    <div class="card shadow-sm">
        <div class="card-body text-center py-5">
            <h4 class="text-muted mb-3">📭 No Books Found</h4>
            <p class="text-muted mb-4">Click the button below to add your first book</p>
            <a href="{{ route('books.create') }}" class="btn btn-primary">
                + Add Your First Book
            </a>
        </div>
    </div>
@endif
@endsection
