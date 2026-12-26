<?php

use Illuminate\Support\Facades\Cache;

if (!function_exists('getValueSetting')) {
    function getValueSetting($key)
    {
        // SettingController xoá cache này mỗi khi lưu cấu hình
        return Cache::rememberForever("setting_$key", function () use ($key) {
            $value = \App\Models\Setting::where('key', $key)->value('value');
            return json_decode($value ?? '[]', true) ?: [];
        });
    }
}
if (!function_exists('site')) {
    // Lấy một ô cấu hình website, chưa nhập thì dùng giá trị mặc định trong config/foodmap.php
    function site($field)
    {
        $value = getValueSetting('config_website')[$field] ?? null;
        return ($value === null || $value === '') ? config("foodmap.$field") : $value;
    }
}
if (!function_exists('imageUrl')) {
    // Ảnh ngoài (http) giữ nguyên, ảnh tải lên thì thu nhỏ theo kích thước cần
    function imageUrl($path, $width = '', $height = '')
    {
        if (empty($path)) return '';
        if (preg_match('#^https?://#i', $path)) return $path;
        $url = getImageThumb($path, $width, $height);
        return preg_match('#^https?://#i', $url) ? $url : asset($url);
    }
}
function format_date($date, $format = 'H:i, d-m-Y')
{
    $_date = \Carbon\Carbon::parse($date);
    return $_date->format($format);
}
