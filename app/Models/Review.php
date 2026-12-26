<?php

namespace App\Models;

class Review extends AbstractModel
{
    const STATUS = [0 => 'Chờ duyệt', 1 => 'Đang hiện', 2 => 'Đã ẩn'];

    protected $table = 'st_reviews';
    protected $fillable = ['place_id', 'name', 'rating', 'content', 'is_status'];

    public function place()
    {
        return $this->belongsTo(Place::class, 'place_id');
    }
}
