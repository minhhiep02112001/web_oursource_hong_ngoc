<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Attraction;
use App\Models\Destination;
use App\Models\Food;
use App\Models\FoodCategory;
use App\Models\Place;
use App\Models\Tour;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Điểm đến Hồ Chí Minh. Chạy lại không tạo trùng.
// Món chưa có ảnh đúng thì để trống, thêm ảnh thật trong quản trị.
class HoChiMinhSeeder extends Seeder
{
    public function run()
    {
        if (Destination::where('slug', 'ho-chi-minh')->exists()) return;
        DB::transaction(fn () => $this->create());
    }

    private function create()
    {
        $img = fn ($id) => "https://images.unsplash.com/photo-$id?auto=format&fit=crop&w=900&q=80";
        $slug = fn ($title) => \Str::slug($title);

        $city = Destination::create(['title' => 'Hồ Chí Minh', 'slug' => 'ho-chi-minh', 'is_featured' => 1, 'position' => 4, 'thumbnail' => $img('1583417319070-4a69db38a482'),
            'description' => 'Thành phố sôi động bên sông Sài Gòn, nơi hội tụ món ngon khắp các vùng miền.',
            'content' => '<p>Thành phố Hồ Chí Minh, còn được gọi quen thuộc là Sài Gòn, là đô thị lớn ở phía Nam với nhiều công trình kiến trúc thời Pháp nằm giữa những toà nhà hiện đại.</p><p>Ẩm thực nơi đây kết hợp hương vị Nam Bộ, món của người Hoa ở Chợ Lớn và đặc sản từ nhiều vùng miền. Cơm tấm, bánh mì và hủ tiếu là những món dễ gặp từ sáng đến khuya.</p>']);

        $foodIds = [];
        foreach ([
            ['Đặc sản', 'Cơm tấm Sài Gòn', 'Món cơm', '🍚 Món đặc trưng', null, 'Cơm nấu từ gạo tấm, ăn cùng sườn nướng, bì, chả trứng, mỡ hành và nước mắm chua ngọt.'],
            ['Các loại bánh', 'Bánh mì Sài Gòn', null, '🥖 Món đường phố', '1509722747041-616f39b57569', 'Vỏ bánh giòn, kẹp thịt nguội, pa-tê, đồ chua, dưa leo và rau thơm.'],
            ['Món nước', 'Hủ tiếu Nam Vang', null, '🍜 Món nên thử', '1555126634-323283e090fa', 'Sợi hủ tiếu dai, nước dùng ngọt xương, ăn cùng tôm, thịt bằm và gan heo.'],
            ['Ăn vặt', 'Gỏi cuốn', null, '🥢 Ăn nhẹ', null, 'Bánh tráng cuốn tôm, thịt, bún và rau sống, chấm tương đậu phộng.'],
        ] as $i => [$cat, $title, $tag, $highlight, $photo, $text]) {
            $category = FoodCategory::where('title', $cat)->first()
                ?? FoodCategory::create(['title' => $cat, 'slug' => $slug($cat), 'position' => 9]);
            $foodIds[$title] = Food::create(['destination_id' => $city->id, 'category_id' => $category->id, 'title' => $title, 'slug' => $slug($title), 'tag' => $tag,
                'highlight' => $highlight, 'thumbnail' => $photo ? $img($photo) : null, 'description' => $text, 'position' => 11 + $i])->id;
        }

        $areas = [];
        foreach ([['Khu Chợ Bến Thành', 'ăn vặt và đặc sản Sài Gòn'], ['Chợ Lớn', 'món ngon của người Hoa']] as $i => [$title, $note]) {
            $areas[$title] = Area::create(['destination_id' => $city->id, 'title' => $title, 'note' => $note, 'position' => 11 + $i])->id;
        }

        foreach ([
            ['Dinh Độc Lập', '135 Nam Kỳ Khởi Nghĩa, TP. Hồ Chí Minh', 10.7770, 106.6953, 'Di tích quốc gia đặc biệt, gắn với sự kiện ngày 30/4/1975, do kiến trúc sư Ngô Viết Thụ thiết kế.'],
            ['Bưu điện Trung tâm Sài Gòn', '2 Công xã Paris, TP. Hồ Chí Minh', 10.7799, 106.7000, 'Công trình kiến trúc thời Pháp xây cuối thế kỷ 19, nổi bật với mái vòm và khung cửa lớn.'],
            ['Bảo tàng Chứng tích Chiến tranh', '28 Võ Văn Tần, TP. Hồ Chí Minh', 10.7795, 106.6921, 'Nơi lưu giữ hình ảnh và hiện vật về chiến tranh Việt Nam.'],
        ] as $i => [$title, $address, $lat, $lng, $text]) {
            Attraction::create(['destination_id' => $city->id, 'title' => $title, 'slug' => $slug($title), 'address' => $address, 'lat' => $lat, 'lng' => $lng, 'description' => $text, 'position' => 11 + $i]);
        }

        $market = Place::create(['destination_id' => $city->id, 'area_id' => $areas['Khu Chợ Bến Thành'], 'title' => 'Chợ Bến Thành', 'slug' => 'cho-ben-thanh', 'address' => 'Đường Lê Lợi, TP. Hồ Chí Minh',
            'lat' => 10.7725, 'lng' => 106.6980, 'description' => 'Khu chợ biểu tượng của Sài Gòn, có khu ăn uống và nhiều gian hàng đặc sản, quà lưu niệm.', 'position' => 11]);
        $market->foods()->sync([$foodIds['Bánh mì Sài Gòn'], $foodIds['Gỏi cuốn'], $foodIds['Hủ tiếu Nam Vang']]);

        // Không đánh dấu nổi bật: trang chủ chỉ hiện một tour, đang là tour Huế
        $tour = Tour::create(['destination_id' => $city->id, 'title' => 'Gợi ý food tour Hồ Chí Minh', 'slug' => 'food-tour-ho-chi-minh-1-ngay', 'duration' => '1 ngày', 'position' => 11,
            'thumbnail' => $img('1583417319070-4a69db38a482'), 'description' => 'Lịch trình tham khảo để nếm thử những món quen thuộc của Sài Gòn trong một ngày.']);
        foreach ([
            ['Buổi sáng', '07:00', '10:00', null, 'Ăn sáng với cơm tấm hoặc hủ tiếu, sau đó ghé Bưu điện Trung tâm Sài Gòn.'],
            ['Buổi trưa', '11:00', '14:00', $market->id, 'Dạo chợ Bến Thành, thử gỏi cuốn và các món ăn vặt, rồi thăm Dinh Độc Lập.'],
            ['Buổi chiều', '16:00', '20:00', null, 'Khám phá món ngon của người Hoa ở Chợ Lớn và kết thúc ngày với một ổ bánh mì.'],
        ] as $i => [$title, $start, $end, $place, $text]) {
            $tour->stops()->create(['title' => $title, 'time_start' => $start, 'time_end' => $end, 'place_id' => $place, 'description' => $text, 'position' => $i]);
        }
    }
}
