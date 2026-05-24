<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'slug'];

    // Relasi One to Many (1 Genre punya Banyak Film)
    public function films()
    {
        return $this->hasMany(Film::class);
    }
}