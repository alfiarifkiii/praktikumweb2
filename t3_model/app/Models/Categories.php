<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{

    protected $fillable = [
        'category'
    ];

    public function book()
    {
        return $this->hasMany(Book::class);
    }
}
