<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anime extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
    ];

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
 
    public function averageRating()
    {
        return round($this->reviews()->avg('rating'), 1);
    }  

}
    