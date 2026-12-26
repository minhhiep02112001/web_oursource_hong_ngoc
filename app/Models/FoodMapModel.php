<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

/**
 * Lớp cha cho các model nội dung của Food Map.
 */
abstract class FoodMapModel extends AbstractModel
{
    // Chỉ lấy bản ghi được hiển thị ngoài trang người dùng
    public function scopeActive(Builder $query)
    {
        $query->where($this->getTable() . '.is_status', 1);

        // Ẩn một điểm đến thì ẩn luôn mọi thứ thuộc về nó
        if (method_exists($this, 'destination')) {
            $query->whereHas('destination', fn ($q) => $q->where('is_status', 1));
        }
        return $query;
    }

    public function scopeOrdered(Builder $query)
    {
        return $query->orderBy($this->getTable() . '.position')->orderByDesc($this->getTable() . '.id');
    }

    // Link Google Maps: có toạ độ thì dùng toạ độ, không thì tìm theo tên và địa chỉ
    public function getMapUrlAttribute()
    {
        if ($this->lat !== null && $this->lng !== null) {
            $search = "{$this->lat},{$this->lng}";
        } else {
            $search = trim($this->title . ' ' . ($this->address ?? '') . ' ' . ($this->destination->title ?? ''));
        }
        return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($search);
    }

    // 30000, 60000 => "30–60k"
    public function getPriceTextAttribute()
    {
        $format = fn ($n) => $n % 1000 === 0 ? number_format($n / 1000, 0, ',', '.') : number_format($n, 0, ',', '.');
        $min = $this->price_min;
        $max = $this->price_max;

        if ($min === null && $max === null) return 'Đang cập nhật';
        if ($min === null || $max === null || $min == $max) {
            $price = $min ?? $max;
            return $format($price) . ($price % 1000 === 0 ? 'k' : 'đ');
        }
        if ($min % 1000 === 0 && $max % 1000 === 0) return $format($min) . '–' . $format($max) . 'k';
        return number_format($min, 0, ',', '.') . '–' . number_format($max, 0, ',', '.') . 'đ';
    }
}
