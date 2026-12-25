<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasManyFactory;

    protected $fillable = [
        'name',
        'description'
    ];

    public function book() : ?BelongsToMany
    {
        return $this->belonsToMany(Book::class, 'book_category');
    }
}
