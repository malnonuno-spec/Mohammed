@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">✏️ Edit Book</h2>
    <a href="{{ route('books.index') }}" class="btn btn-secondary">
        ← Back to List
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('books.update', $book) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="title" class="form-label fw-bold">Book Title</label>
                <input type="text"
                       class="form-control form-control-lg @error('title') is-invalid @enderror"
                       id="title"
                       name="title"
                       value="{{ old('title', $book->title) }}"
                       required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="author" class="form-label fw-bold">Author</label>
                <input type="text"
                       class="form-control form-control-lg @error('author') is-invalid @enderror"
                       id="author"
                       name="author"
                       value="{{ old('author', $book->author) }}"
                       required>
                @error('author')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="year_published" class="form-label fw-bold">Year Published</label>
                <input type="number"
                       class="form-control form-control-lg @error('year_published') is-invalid @enderror"
                       id="year_published"
                       name="year_published"
                       value="{{ old('year_published', $book->year_published) }}"
                       min="1000"
                       max="{{ date('Y') }}"
                       required>
                @error('year_published')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-lg px-4">
                    🔄 Update Book
                </button>
                <a href="{{ route('books.index') }}" class="btn btn-secondary btn-lg px-4">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
