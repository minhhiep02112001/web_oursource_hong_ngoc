<?php

namespace App\Models;

class Destination extends FoodMapModel
{
    protected $table = 'st_destinations';
    protected $fillable = [
        'title', 'slug', 'description', 'content', 'thumbnail', 'position', 'is_featured', 'is_status', 'meta_title', 'meta_description'
    ];

    public function areas()
    {
        return $this->hasMany(Area::class, 'destination_id');
    }

    public function attractions()
    {
        return $this->hasMany(Attraction::class, 'destination_id');
    }

    public function foods()
    {
        return $this->hasMany(Food::class, 'destination_id');
    }

    public function places()
    {
        return $this->hasMany(Place::class, 'destination_id');
    }

    public function tours()
    {
        return $this->hasMany(Tour::class, 'destination_id');
    }
}
