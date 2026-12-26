<?php

namespace App\Models;

class FoodCategory extends FoodMapModel
{
    // Loại món dành riêng cho trang "Đặc sản Huế"
    const SPECIALTY = 'dac-san';

    protected $table = 'st_food_categories';
    protected $fillable = [
        'title', 'slug', 'position', 'is_status'
    ];

    public function foods()
    {
        return $this->hasMany(Food::class, 'category_id');
    }
}
