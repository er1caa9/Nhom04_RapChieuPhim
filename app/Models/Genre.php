<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Genre extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // Một thể loại có nhiều phim
    public function movies()
    {
        return $this->belongsToMany(
            Movie::class,
            'movie_genre',
            'genre_id',
            'movie_id'
        );
    }
}