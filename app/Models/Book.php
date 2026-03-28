<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    // Define which fields are mass assignable
    protected $fillable = [
        'title',
        'author',
        'year_published',
        'status' // Status field for soft delete logic
    ];

    // Optionally, you can add a scope to automatically exclude soft-deleted books
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
}
