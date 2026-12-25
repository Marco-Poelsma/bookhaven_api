<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'pages',
        'status',
        'description',
        'created_by',
        'borrowed_by'
    ];

    public function addedUser() : BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function borrowedUser() : ?BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviews() : ?HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function category() : ?BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'book_category');
    }
}
