<?php

namespace App\Models;

class Place extends FoodMapModel
{
    protected $table = 'st_places';
    protected $fillable = [
        'destination_id', 'area_id', 'title', 'slug', 'description', 'content', 'thumbnail', 'position', 'is_featured', 'is_status', 'meta_title', 'meta_description',
        'address', 'phone', 'open_hours', 'price_min', 'price_max', 'lat', 'lng', 'images'
    ];
    protected $casts = ['images' => 'array'];

    public function destination()
    {
        return $this->belongsTo(Destination::class, 'destination_id');
    }

    public function area()
    {
        return $this->belongsTo(Area::class, 'area_id');
    }

    public function foods()
    {
        return $this->belongsToMany(Food::class, 'st_food_place', 'place_id', 'food_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'place_id');
    }

    public function scopeWithReviewCount($query)
    {
        return $query->withCount(['reviews' => fn ($q) => $q->where('is_status', 1)]);
    }

    // Mọi thứ thẻ quán ăn cần hiển thị
    public function scopeForCard($query)
    {
        return $query->withReviewCount()->with(['area', 'destination', 'foods' => fn ($q) => $q->active()->whereNotNull('thumbnail')->ordered()]);
    }

    // Xếp quán gần toạ độ này lên trước, "distance" tính bằng km theo đường chim bay
    public function scopeNearby($query, $lat, $lng)
    {
        $distance = '6371 * 2 * ASIN(SQRT(POWER(SIN(RADIANS(lat - ?) / 2), 2) + COS(RADIANS(?)) * COS(RADIANS(lat)) * POWER(SIN(RADIANS(lng - ?) / 2), 2)))';
        if (!$query->getQuery()->columns) $query->select($this->getTable() . '.*');
        return $query->selectRaw("$distance as distance", [$lat, $lat, $lng])->whereNotNull('lat')->whereNotNull('lng')->orderBy('distance');
    }

    // Chỉ đường theo tên và địa chỉ, vì toạ độ nhập tay có thể lệch số nhà
    public function getDirectionUrlAttribute()
    {
        return 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($this->title . ', ' . $this->address);
    }

    public function getReviewTextAttribute()
    {
        return $this->reviews_count ? "💬 {$this->reviews_count} đánh giá" : 'Chưa có đánh giá';
    }
}
