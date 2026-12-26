<?php

namespace Database\Seeders;

use App\Models\Place;
use App\Models\Review;
use Illuminate\Database\Seeder;

/**
 * Đánh giá MẪU để xem thử giao diện trên máy: php artisan db:seed --class=SampleReviewSeeder
 * Quán trong web là quán thật, nên đánh giá mẫu luôn ghi rõ là mẫu và không nạp lên bản chính thức.
 * Xoá: vào Quản trị > Đánh giá, tìm người đánh giá "Khách mẫu".
 */
class SampleReviewSeeder extends Seeder
{
    public function run()
    {
        if (app()->environment('production')) {
            $this->command->warn('Bỏ qua: không nạp đánh giá mẫu lên bản chính thức.');
            return;
        }

        $samples = [
            [5, 'Món ra nhanh, còn nóng, nêm vừa miệng. Chỗ này là nơi khách kể về món đã gọi.'],
            [4, 'Vị ổn, phần ăn vừa đủ. Chỗ này là nơi khách góp ý về giá và phần ăn.'],
            [5, 'Dễ tìm, có chỗ để xe. Chỗ này là nơi khách kể về đường đi và chỗ ngồi.'],
            [3, 'Giờ cao điểm hơi đông nên phải đợi. Chỗ này là nơi khách kể về thời gian phục vụ.'],
            [4, 'Nước chấm hợp vị, rau tươi. Chỗ này là nơi khách nói về món ăn kèm.'],
        ];
        foreach (Place::doesntHave('reviews')->orderBy('id')->get() as $i => $place) {
            for ($n = 0; $n < 2 + $i % 3; $n++) {
                [$rating, $content] = $samples[($i + $n) % count($samples)];
                $review = $place->reviews()->make(['name' => 'Khách mẫu ' . ($n + 1), 'rating' => $rating, 'content' => "[Đánh giá mẫu] $content", 'is_status' => 1]);
                $review->created_at = now()->subDays($i + $n * 3);
                $review->save();
            }
        }
        $this->command->info('Đánh giá mẫu hiện có: ' . Review::where('name', 'like', 'Khách mẫu%')->count());
    }
}
