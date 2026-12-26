<?php

namespace App\Models;

class Attraction extends FoodMapModel
{
    protected $table = 'st_attractions';
    protected $fillable = [
        'destination_id', 'title', 'slug', 'description', 'content', 'thumbnail', 'position', 'is_featured', 'is_status', 'meta_title', 'meta_description',
        'address', 'open_hours', 'ticket_price', 'lat', 'lng'
    ];

    public function destination()
    {
        return $this->belongsTo(Destination::class, 'destination_id');
    }
}
