<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bookshelves extends Model
{
    


     protected $fillable = [
        'code',
        'name'
    ];

    public function book()
    {
        return $this->hasMany(Book::class);
    }
}
