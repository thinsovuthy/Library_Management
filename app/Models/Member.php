<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = ['code', 'name', 'email', 'phone', 'joined_at'];

    protected $casts = ['joined_at' => 'date'];

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }
}