<?php

namespace App\Models;

class Food extends FoodMapModel
{
    protected $table = 'st_foods';
    protected $fillable = [
        'destination_id', 'category_id', 'title', 'slug', 'description', 'content', 'thumbnail', 'position', 'is_featured', 'is_status', 'meta_title', 'meta_description',
        'tag', 'highlight', 'price_min', 'price_max', 'images'
    ];
    protected $casts = ['images' => 'array'];

    public function destination()
    {
        return $this->belongsTo(Destination::class, 'destination_id');
    }

    public function category()
    {
        return $this->belongsTo(FoodCategory::class, 'category_id');
    }

    // Mọi thứ thẻ món ăn cần hiển thị, gồm số cơ sở đang bán
    public function scopeForCard($query)
    {
        return $query->with(['category', 'destination'])->withCount(['places' => fn ($q) => $q->active()]);
    }

    public function places()
    {
        return $this->belongsToMany(Place::class, 'st_food_place', 'food_id', 'place_id');
    }
}
