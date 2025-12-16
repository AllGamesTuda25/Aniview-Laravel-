<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'anime_id',
        'name',
        'rating',
        'comment'
    ];

    public function anime()
    {
        return $this->belongsTo(Anime::class);
    }
}
