<?php

namespace App\Models;

class Area extends FoodMapModel
{
    protected $table = 'st_areas';
    protected $fillable = [
        'destination_id', 'title', 'note', 'position', 'is_status'
    ];

    public function destination()
    {
        return $this->belongsTo(Destination::class, 'destination_id');
    }

    public function places()
    {
        return $this->hasMany(Place::class, 'area_id');
    }
}
