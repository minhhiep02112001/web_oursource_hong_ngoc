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
            'Mình gọi %s, món ra còn nóng. Khách sẽ kể về hương vị món ở đây.',
            'Phần %s vừa đủ một người. Khách sẽ nói về giá và phần ăn ở đây.',
            'Đi buổi sáng nên không phải đợi. Khách sẽ kể về giờ nên đến ở đây.',
            'Tìm theo chỉ đường là tới. Khách sẽ kể về đường đi và chỗ để xe ở đây.',
            'Đi cả nhà, gọi thêm %s để thử. Khách sẽ nói về không gian quán ở đây.',
            'Cuối tuần đông hơn ngày thường. Khách sẽ kể về thời gian chờ ở đây.',
            'Sẽ quay lại để ăn %s. Khách sẽ nêu cảm nhận chung ở đây.',
        ];
        foreach (Place::doesntHave('reviews')->with('foods')->orderBy('id')->get() as $i => $place) {
            $food = $place->foods->first()->title ?? 'món của quán';
            $count = 3 + $i % 5;
            for ($n = 1; $n <= $count; $n++) {
                $review = $place->reviews()->make(['name' => "Khách mẫu $n", 'content' => '[Đánh giá mẫu] ' . sprintf($samples[($i + $n) % count($samples)], $food), 'is_status' => 1]);
                $review->created_at = now()->subDays(($count - $n) * 2 + 1);
                $review->save();
            }
        }
        $this->command->info('Đánh giá mẫu hiện có: ' . Review::where('name', 'like', 'Khách mẫu%')->count());
    }
}
