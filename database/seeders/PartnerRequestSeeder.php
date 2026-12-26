<?php

namespace Database\Seeders;

use App\Models\PartnerRequest;
use Illuminate\Database\Seeder;

// Đăng ký hợp tác mẫu để xem thử trang quản trị. Tên, số điện thoại và email đều không có thật.
// Không nằm trong DatabaseSeeder để web chạy thật không lẫn dữ liệu giả. Chạy riêng:
// php artisan db:seed --class=PartnerRequestSeeder
class PartnerRequestSeeder extends Seeder
{
    public function run()
    {
        foreach ([
            // tên quán, người liên hệ, địa chỉ, lời nhắn, trạng thái, ghi chú, số giờ trước
            ['Bún bò Cô Mẫu', 'Nguyễn Văn Mẫu', 'Huế', 'Quán bán bún bò buổi sáng, muốn được giới thiệu trên trang món ngon.', 0, null, 2],
            ['Cơm tấm Sườn Mẫu', 'Trần Thị Thử', 'Hồ Chí Minh', 'Tôi muốn đưa quán lên bản đồ ẩm thực. Cần chuẩn bị ảnh và thông tin gì?', 0, null, 7],
            ['Chè Mẫu Xứ Huế', 'Lê Văn Thử', 'Huế', null, 0, null, 26],
            ['Phở Mẫu Gia Truyền', 'Phạm Thị Mẫu', 'Hà Nội', "Quán có hai cơ sở.\nMong được tư vấn cách hợp tác.", 1, 'Đã gọi, chờ quán gửi ảnh và thực đơn.', 50],
            ['Mì Quảng Bếp Mẫu', 'Hoàng Văn Ví Dụ', 'Đà Nẵng', 'Muốn tham gia vào food tour Đà Nẵng.', 1, 'Hẹn gọi lại tuần sau.', 75],
            ['Bánh khoái Góc Mẫu', 'Đỗ Thị Ví Dụ', 'Huế', 'Quán nhận khách đoàn theo food tour.', 2, 'Đã thống nhất, cần thêm quán vào mục Quán ăn.', 120],
            ['Bánh mì Lò Mẫu', 'Vũ Văn Mẫu', 'Hồ Chí Minh', 'Đăng ký giới thiệu tiệm bánh mì.', 2, 'Đang hợp tác.', 190],
            ['Shop Thời Trang Mẫu', 'Bùi Thị Thử', 'Hà Nội', 'Muốn đặt quảng cáo quần áo.', 3, 'Không đúng lĩnh vực ẩm thực, du lịch.', 240],
        ] as $i => [$shop, $contact, $address, $message, $status, $note, $hours]) {
            $phone = '0900 000 00' . ($i + 1);
            if (PartnerRequest::where('phone', $phone)->exists()) continue; // chạy lại không tạo trùng

            (new PartnerRequest)->forceFill(['shop_name' => $shop, 'contact_name' => $contact, 'phone' => $phone, 'email' => 'mau' . ($i + 1) . '@example.com',
                'address' => $address, 'message' => $message, 'is_status' => $status, 'note' => $note, 'created_at' => now()->subHours($hours)])->save();
        }
    }
}
