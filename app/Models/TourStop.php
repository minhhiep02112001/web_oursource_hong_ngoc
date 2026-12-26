<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourStop extends Model
{
    protected $table = 'st_tour_stops';
    protected $fillable = ['tour_id', 'place_id', 'title', 'description', 'time_start', 'time_end', 'position'];

    public function place()
    {
        return $this->belongsTo(Place::class, 'place_id');
    }

    public function getTimeTextAttribute()
    {
        return implode(' – ', array_filter([$this->time_start, $this->time_end]));
    }
}
