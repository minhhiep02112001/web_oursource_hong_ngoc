<?php

namespace App\Models;

class Review extends AbstractModel
{
    const STATUS = [1 => 'Đang hiện', 0 => 'Đang ẩn'];

    protected $table = 'st_reviews';
    protected $fillable = ['place_id', 'name', 'content', 'is_status'];

    // Đánh giá đang hiện, của quán đang hiện
    public function scopeActive($query)
    {
        return $query->where('is_status', 1)->whereHas('place', fn ($q) => $q->active());
    }

    public function place()
    {
        return $this->belongsTo(Place::class, 'place_id');
    }
}
