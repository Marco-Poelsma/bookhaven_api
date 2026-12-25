<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'content',
        'stars',
        'user_id',
        'book_id'
    ];

    public function book() : ?BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function user() : ?BelongsTo
    {
        return $this->belongsTo(User::class);
    }

}
