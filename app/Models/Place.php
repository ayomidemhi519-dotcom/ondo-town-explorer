<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Place extends Model
{
    protected $fillable = [
        'name',
        'description',
        'location',
    ];

    public function category()
    {
    return $this->belongsTo(Category::class);
    }

    public function images() 
    {
        return $this->hasMany(related: PlaceImage::class);
    }
}
