<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    const CATEGORIES = ['Computer Science', 'Engineering', 'Mathematics', 'Khmer Literature', 'English'];

    protected $fillable = ['isbn', 'title', 'author', 'category', 'year', 'copies', 'shelf'];

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }
}