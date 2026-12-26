<?php

namespace App\Models;

class Tour extends FoodMapModel
{
    protected $table = 'st_tours';
    protected $fillable = [
        'destination_id', 'title', 'slug', 'description', 'content', 'thumbnail', 'position', 'is_featured', 'is_status', 'meta_title', 'meta_description', 'duration'
    ];

    public function destination()
    {
        return $this->belongsTo(Destination::class, 'destination_id');
    }

    public function stops()
    {
        return $this->hasMany(TourStop::class, 'tour_id')->orderBy('position');
    }
}
