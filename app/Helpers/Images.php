<?php

use Intervention\Image\Facades\Image;

if (!function_exists('getImageThumb')) {
    // Thu nhỏ ảnh tải lên (dạng "storage/upload/..."), lưu bản nhỏ vào storage/thumbs để dùng lại.
    // Không có kích thước, không tìm thấy file hoặc lỗi xử lý thì trả về ảnh gốc.
    function getImageThumb($path, $width = '', $height = '')
    {
        $path = ltrim($path, '/');
        $width = (int) $width ?: null;
        $height = (int) $height ?: null;
        if (!$width && !$height) return $path;

        $source = str_starts_with($path, 'storage/')
            ? storage_path('app/public/' . substr($path, 8))
            : public_path($path);
        if (!is_file($source)) return $path;

        $relative = 'thumbs/' . ($width ?: 0) . 'x' . ($height ?: 0) . '/' . preg_replace('#^storage/#', '', $path);
        $target = storage_path('app/public/' . $relative);

        if (!is_file($target) || filemtime($target) < filemtime($source)) {
            try {
                if (!is_dir(dirname($target))) mkdir(dirname($target), 0755, true);
                $image = Image::make($source);
                if ($width && $height) {
                    $image->fit($width, $height, fn ($c) => $c->upsize());
                } else {
                    $image->resize($width, $height, function ($c) {
                        $c->aspectRatio();
                        $c->upsize();
                    });
                }
                $image->save($target, 82);
            } catch (\Throwable $e) {
                report($e);
                return $path;
            }
        }
        return 'storage/' . $relative;
    }
}
