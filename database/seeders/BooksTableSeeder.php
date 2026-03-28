<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BooksTableSeeder extends Seeder
{
    public function run(): void
    {
        Book::create([
            'title' => 'The Great Gatsby',
            'author' => 'F. Scott Fitzgerald',
            'year_published' => 1925,
            'status' => 1
        ]);

        Book::create([
            'title' => 'To Kill a Mockingbird',
            'author' => 'Harper Lee',
            'year_published' => 1960,
            'status' => 1
        ]);

        Book::create([
            'title' => '1984',
            'author' => 'George Orwell',
            'year_published' => 1949,
            'status' => 0 // Soft deleted example
        ]);
    }
}
