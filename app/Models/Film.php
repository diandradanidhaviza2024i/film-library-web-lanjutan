<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'slug', 'description', 'cast', 'release_year', 'rating', 'poster_path', 'genre_id'];

    // Relasi Belongs To (Film dimiliki oleh 1 Genre)
    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }
}
