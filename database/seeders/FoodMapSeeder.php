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

/**
 * Nội dung ban đầu của FOOD MAP HUẾ.
 * Chạy lại không tạo trùng và không ghi đè chữ đã sửa trong quản trị; mục đã xoá thì được tạo lại.
 * Ảnh nằm trong public/assets/sample, nguồn và giấy phép từng ảnh ở photos.json, được ghi dưới nội dung chi tiết.
 * Địa chỉ, giờ, giá của quán lấy từ bài viết du lịch trên mạng. Ô nào các bài ghi khác nhau thì để trống.
 */
class FoodMapSeeder extends Seeder
{
    private $photos = [];

    public function run()
    {
        $this->photos = json_decode(file_get_contents(__DIR__ . '/photos.json'), true) ?: [];
        DB::transaction(function () {
            $hue = $this->save(Destination::class, 'hue', ['title' => 'Huế', 'is_featured' => 1, 'position' => 1,
                'description' => 'Cố đô bên dòng sông Hương, nổi tiếng với di tích triều Nguyễn và ẩm thực tinh tế.',
                'content' => '<p>Huế từng là kinh đô của triều Nguyễn. Quần thể di tích Cố đô Huế được UNESCO ghi danh là Di sản Văn hoá Thế giới năm 1993.</p><p>Ẩm thực Huế đậm đà, cay nhẹ và được trình bày cầu kỳ, từ món cung đình đến món dân dã.</p>'], 'cau-truong-tien');
            $link = ['destination_id' => $hue->id];

            $categories = [];
            foreach (['Món nước', 'Các loại bánh', 'Ăn vặt', 'Đặc sản', 'Cơm và món mặn', 'Món chay'] as $i => $title) {
                $categories[$title] = FoodCategory::firstOrCreate(['slug' => \Str::slug($title)], ['title' => $title, 'position' => $i + 1])->id;
            }

            $notes = $this->notes();
            foreach ($this->foods() as $i => [$slug, $category, $title, $highlight, $min, $max, $featured, $description, $content]) {
                $this->save(Food::class, $slug, $link + ['category_id' => $categories[$category], 'title' => $title, 'highlight' => $highlight, 'price_min' => $min, 'price_max' => $max,
                    'is_featured' => $featured, 'description' => $description, 'content' => "<p>$content</p><h3>Nhận xét món</h3><ul><li><b>Vị:</b> {$notes[$slug][0]}</li><li><b>Độ cay:</b> {$notes[$slug][1]}</li><li><b>Hợp với:</b> {$notes[$slug][2]}</li></ul>",
                    'position' => $i + 1]);
            }

            $areas = [];
            foreach ([['Khu vực Đại Nội', 'món ăn truyền thống'], ['Chợ Đông Ba', 'đặc sản và ăn vặt'], ['Cồn Hến', 'cơm hến, bún hến'], ['Phố đi bộ', 'quán ăn và đồ uống'], ['Trung tâm bờ nam', 'bánh canh, chè, món chay']] as $i => [$title, $note]) {
                $areas[$title] = Area::firstOrCreate($link + ['title' => $title], ['note' => $note, 'position' => $i + 1])->id;
            }

            foreach ($this->attractions() as $i => [$slug, $title, $address, $lat, $lng, $description, $content]) {
                $this->save(Attraction::class, $slug, $link + ['title' => $title, 'address' => $address, 'lat' => $lat, 'lng' => $lng, 'description' => $description, 'content' => "<p>$content</p>", 'position' => $i + 1]);
            }

            foreach ($this->places() as $i => [$slug, $title, $area, $address, $lat, $lng, $hours, $min, $max, $featured, $foods, $description]) {
                $place = $this->save(Place::class, $slug, $link + ['area_id' => $area ? $areas[$area] : null, 'title' => $title, 'address' => $address, 'lat' => $lat, 'lng' => $lng,
                    'open_hours' => $hours, 'price_min' => $min, 'price_max' => $max, 'is_featured' => $featured, 'description' => $description, 'position' => $i + 1]);
                if ($place->wasRecentlyCreated) $place->foods()->sync(Food::whereIn('slug', $foods)->pluck('id'));
            }

            foreach ($this->tours() as $i => [$slug, $title, $duration, $photo, $description, $stops]) {
                $tour = $this->save(Tour::class, $slug, $link + ['title' => $title, 'duration' => $duration, 'is_featured' => $i ? 0 : 1, 'description' => $description, 'position' => $i + 1], $photo);
                if (!$tour->wasRecentlyCreated) continue;
                foreach ($stops as $j => [$name, $start, $end, $placeSlug, $text]) {
                    $tour->stops()->create(['title' => $name, 'time_start' => $start, 'time_end' => $end, 'description' => $text, 'position' => $j,
                        'place_id' => $placeSlug ? Place::where('slug', $placeSlug)->value('id') : null]);
                }
            }
        });
    }

    // Chưa có thì tạo. Có rồi thì chỉ thay ảnh khi còn trống hoặc vẫn là ảnh minh hoạ của bản cũ
    private function save($model, $slug, array $values, $photo = null)
    {
        $photo = $photo ?: $slug;
        $image = isset($this->photos[$photo]) ? ['thumbnail' => "assets/sample/$photo.jpg"] : [];
        $credit = $image ? $this->credit($this->photos[$photo]) : '';

        $item = $model::where('slug', $slug)->first();
        if (!$item) return $model::create(['slug' => $slug, 'content' => ($values['content'] ?? '') . $credit] + $image + $values);
        if ($image && (!$item->thumbnail || str_starts_with($item->thumbnail, 'https://images.unsplash.com/'))) {
            $item->update($image + ['content' => ($item->content ?: ($values['content'] ?? '')) . $credit]);
        }
        return $item;
    }

    // Giấy phép Creative Commons yêu cầu ghi tên tác giả. Thay ảnh khác thì xoá dòng này trong nội dung.
    private function credit(array $photo)
    {
        return '<p><small>Ảnh: ' . e($photo['by'] ?: 'Wikimedia Commons') . ', <a href="' . e($photo['page']) . '" target="_blank" rel="noopener">' . e($photo['license']) . ', Wikimedia Commons</a></small></p>';
    }

    // đường dẫn, loại món, tên, dòng nổi bật, giá từ, giá đến, nổi bật trang chủ, mô tả ngắn, nội dung. Giá là mức tham khảo.
    private function foods()
    {
        return [
            ['bun-bo-hue', 'Món nước', 'Bún bò Huế', '🍜 Món đặc trưng', 30000, 60000, 1, 'Hương vị đậm đà với nước dùng thơm sả, vị cay nồng đặc trưng.', 'Nước dùng ninh từ xương, dậy mùi sả và mắm ruốc. Tô bún thường có thịt bò, giò heo, chả, ăn cùng rau sống và ớt sa tế.'],
            ['com-hen', 'Cơm và món mặn', 'Cơm hến', '🍚 Món dân dã', 10000, 35000, 1, 'Vị cay, bùi, giòn hòa quyện cùng rau thơm và tóp mỡ.', 'Cơm nguội trộn hến xào, rau sống, đậu phộng, tóp mỡ và mắm ruốc, ăn kèm bát nước hến nóng. Món gắn liền với Cồn Hến trên sông Hương.'],
            ['banh-beo-nam-loc', 'Các loại bánh', 'Bánh bèo – nậm – lọc', '🥢 Đặc sản cố đô', 20000, 50000, 1, 'Bộ ba món bánh dân dã, nhỏ xinh, ăn cùng nước mắm đặc trưng.', 'Bánh bèo đổ trong chén nhỏ rắc tôm chấy. Bánh nậm mỏng mềm gói lá. Bánh lọc trong và dai, nhân tôm thịt. Mỗi loại hợp với một chén nước mắm pha riêng.'],
            ['nem-lui', 'Cơm và món mặn', 'Nem lụi', '🔥 Món nướng', 30000, 100000, 1, 'Thịt xay quết dẻo, quấn quanh que rồi nướng than, chấm nước lèo.', 'Nem được cuốn với bánh tráng, rau sống, dưa leo và vả. Phần quyết định hương vị là chén nước lèo sánh, bùi vị đậu phộng.'],
            ['che-hue', 'Ăn vặt', 'Chè Huế', '🍧 Tráng miệng', 10000, 30000, 1, 'Thế giới chè phong phú, từ thanh mát đến ngọt bùi, hấp dẫn.', 'Chè hạt sen, chè bắp, chè đậu ngự, chè bột lọc thịt quay là những loại hay được nhắc tới. Người Huế thường ăn chè vào buổi chiều và tối.'],
            ['bun-thit-nuong', 'Món nước', 'Bún thịt nướng', '🔥 Thơm mùi sả', 20000, 40000, 1, 'Bún trộn thịt nướng thơm, rau sống, đồ chua và nước lèo.', 'Thịt ướp sả nướng than, ăn với bún, rau sống và đậu phộng. Kiểu Huế thường chan nước lèo thay cho nước mắm.'],
            ['banh-khoai', 'Các loại bánh', 'Bánh khoái', '🥞 Món nên thử', 25000, 50000, 1, 'Lớp vỏ vàng giòn, nhân tôm thịt và nước lèo đậm vị.', 'Bánh đổ trong khuôn gang nhỏ cho vỏ giòn rụm, nhân tôm, thịt, giá. Ăn kèm rau sống, vả và chén nước lèo sánh.'],
            ['com-am-phu', 'Cơm và món mặn', 'Cơm âm phủ', '🍚 Nhiều màu sắc', 25000, 35000, 1, 'Cơm trắng xếp cùng nhiều loại nhân thái sợi, chan nước mắm chua ngọt.', 'Đĩa cơm có thịt, chả, trứng tráng, dưa leo và rau thái sợi xếp quanh phần cơm ở giữa. Khi ăn trộn đều với nước mắm pha.'],
            ['banh-canh-nam-pho', 'Món nước', 'Bánh canh Nam Phổ', '🦀 Món làng nghề', 15000, 20000, 1, 'Sợi bánh mềm trong nước dùng sánh, sắc cam của tôm và cua.', 'Món mang tên làng Nam Phổ. Nước dùng sánh nhẹ, có chả tôm cua viên nhỏ, ăn nóng cùng ớt và nước mắm.'],
            ['bun-hen', 'Món nước', 'Bún hến', '🍜 Món dân dã', 10000, 35000, 0, 'Bún ăn cùng hến xào, rau sống, tóp mỡ và mắm ruốc.', 'Bún hến là món anh em với cơm hến, dùng cùng loại rau và gia vị. Nước hến nóng được chan vào bún hoặc để riêng trong bát nhỏ.'],
            ['banh-uot-thit-nuong', 'Các loại bánh', 'Bánh ướt thịt nướng', '🥢 Món Kim Long', null, null, 0, 'Lớp bánh ướt mỏng cuốn thịt nướng và rau thơm.', 'Bánh ướt cuốn thịt nướng cùng rau thơm, chấm nước lèo hoặc nước mắm pha. Khu Kim Long có nhiều quán bán món này.'],
            ['banh-ram-it', 'Các loại bánh', 'Bánh ram ít', '🥢 Đặc sản cố đô', 20000, 50000, 0, 'Bánh ít dẻo nhân tôm thịt đặt trên miếng bánh ram giòn.', 'Món bánh hai lớp: phần ít mềm dẻo làm từ bột nếp, phần ram chiên giòn bên dưới. Khi ăn rắc tôm chấy, mỡ hành và chấm nước mắm ngọt.'],
            ['banh-canh-ca-loc', 'Món nước', 'Bánh canh cá lóc', '🐟 Món đậm vị', null, null, 0, 'Sợi bánh canh dai, cá lóc ướp nghệ, nước dùng cay nhẹ.', 'Cá lóc lọc thịt, ướp đậm rồi rim. Nước dùng nấu từ xương cá, ăn kèm hành lá, tiêu và ớt.'],
            ['bun-mam-nem', 'Món nước', 'Bún mắm nêm', '🌶 Đậm đà', null, null, 0, 'Bún trộn thịt, rau sống và mắm nêm cay mặn ngọt.', 'Bún trộn cùng thịt heo, chả, rau sống, đậu phộng. Mắm nêm pha dứa, tỏi, ớt là phần làm nên vị của món.'],
            ['banh-ep', 'Ăn vặt', 'Bánh ép', '🥞 Ăn vặt', null, null, 0, 'Bột lọc ép mỏng trên khuôn gang nóng với trứng, thịt và hành.', 'Bánh ép có loại dẻo và loại khô giòn, cuốn cùng dưa leo, đu đủ, rau thơm và chấm nước mắm cay.'],
            ['com-chay', 'Món chay', 'Cơm chay Huế', '🌿 Thanh đạm', 15000, 55000, 0, 'Mâm cơm chay nhiều món từ rau, nấm và đậu, trình bày đẹp mắt.', 'Huế có nhiều chùa và nếp ăn chay lâu đời. Các quán thường đông vào ngày rằm và mồng một.'],
            ['cafe-muoi', 'Ăn vặt', 'Cà phê muối', '☕ Thức uống', null, null, 0, 'Cà phê phin phủ lớp kem sữa mằn mặn, béo nhẹ.', 'Vị mặn nhẹ làm dịu vị đắng của cà phê và khiến lớp kem bớt ngọt. Đây là thức uống gắn với Huế và nay có ở nhiều nơi.'],
            ['banh-canh-cua', 'Món nước', 'Bánh canh cua', '🦀 Món nóng', null, null, 0, 'Sợi bánh dai trong nước dùng sánh, ngọt vị cua.', 'Nước dùng nấu với cua, thêm chả cua, trứng cút hoặc giò heo tuỳ quán. Ăn nóng cùng ớt và chanh.'],
            ['bun-nghe', 'Món nước', 'Bún nghệ', '🌿 Món dân dã', null, null, 0, 'Bún xào nghệ tươi với lòng heo, thơm và vàng óng.', 'Bún xào khô cùng nghệ giã, lòng, huyết và rau răm. Món bình dân, thường bán ở chợ và quán vỉa hè.'],
            ['va-tron', 'Cơm và món mặn', 'Vả trộn', '🥗 Món gỏi', null, null, 0, 'Vả luộc thái mỏng trộn tôm thịt, mè và rau thơm, xúc bánh tráng.', 'Trái vả có vị chát nhẹ, bùi. Trộn cùng tôm, thịt, mè rang và nước mắm, ăn với bánh tráng nướng.'],
            ['oc-hue', 'Ăn vặt', 'Ốc Huế', '🐚 Ăn chiều tối', null, null, 0, 'Ốc hút, ốc xào sả ớt, chấm nước mắm gừng cay.', 'Các quán ốc đông từ chiều tới tối. Ốc hút xào sả ớt và ốc luộc chấm mắm gừng là hai kiểu dễ gọi nhất.'],
            ['che-bot-loc-heo-quay', 'Ăn vặt', 'Chè bột lọc heo quay', '🍧 Món lạ', null, null, 0, 'Viên bột lọc dai bọc thịt heo quay trong nước đường gừng.', 'Vị mặn của thịt quay gặp vị ngọt của nước đường, lạ miệng với người mới ăn. Nên thử một chén nhỏ trước.'],
            ['me-xung', 'Đặc sản', 'Mè xửng', '🎁 Quà cố đô', null, null, 0, 'Kẹo dẻo thơm mạch nha, đậu phộng, phủ mè rang.', 'Mè xửng có loại dẻo và loại giòn, thường dùng cùng trà nóng. Chọn hộp còn nguyên tem và xem hạn dùng khi mua làm quà.'],
            ['banh-in', 'Đặc sản', 'Bánh in', '🎁 Bánh cúng Tết', null, null, 0, 'Bánh bột nếp hoặc bột đậu xanh ép khuôn, gói giấy nhiều màu.', 'Bánh in thường bày trên bàn thờ ngày Tết. Bánh mịn, ngọt, tan nhanh trong miệng, hợp dùng với trà.'],
            ['tom-chua', 'Đặc sản', 'Tôm chua', '🦐 Món lên men', null, null, 0, 'Tôm lên men cùng riềng, tỏi, ớt, vị chua ngọt cay.', 'Tôm chua ăn với thịt ba chỉ luộc, vả và rau sống. Nên chọn hũ kín, xem ngày sản xuất và gói kỹ khi đi máy bay.'],
            ['mam-ruoc', 'Đặc sản', 'Mắm ruốc Huế', '🫙 Gia vị Huế', null, null, 0, 'Gia vị làm từ con ruốc, góp mặt trong bún bò và cơm hến.', 'Mắm ruốc mùi nồng, vị mặn đậm. Người Huế dùng để nêm nước dùng, trộn cơm hến hoặc xào với thịt và sả.'],
            ['tre-hue', 'Đặc sản', 'Tré Huế', '🎁 Quà cố đô', null, null, 0, 'Món thịt lên men gói lá, thơm riềng và mè.', 'Tré thường làm từ thịt và bì heo trộn riềng, tỏi, mè rồi gói lại cho lên men. Ăn kèm rau sống và nước mắm tỏi ớt.'],
            ['tra-cung-dinh', 'Đặc sản', 'Trà cung đình', '🍵 Thức uống thảo mộc', null, null, 0, 'Trà phối nhiều thảo mộc như tim sen, kỷ tử, cam thảo, táo đỏ.', 'Trà có vị ngọt nhẹ, pha nóng hoặc uống lạnh đều được. Gói khô dễ mang theo nên hay được chọn làm quà.'],
            ['hat-sen-hue', 'Đặc sản', 'Hạt sen Huế', '🪷 Món tiến vua', null, null, 0, 'Hạt sen nhỏ, bùi và thơm, dùng nấu chè hoặc hầm.', 'Sen trồng nhiều ở các hồ quanh Kinh thành. Hạt khô để được lâu, hợp nấu chè sen, hầm gà hoặc pha trà.'],
            ['mut-gung-kim-long', 'Đặc sản', 'Mứt gừng Kim Long', '🫚 Quà ngày Tết', null, null, 0, 'Gừng thái lát rim đường, cay ấm và thơm.', 'Kim Long là vùng làm mứt gừng lâu năm của Huế, bận nhất vào tháng Chạp. Dùng cùng trà nóng khi trời lạnh.'],
            ['keo-cau', 'Đặc sản', 'Kẹo cau', '🍬 Quà tuổi thơ', null, null, 0, 'Kẹo đường trắng ngà hình múi cau, giòn và ngọt thanh.', 'Viên kẹo có lớp vỏ trắng và lõi vàng giống miếng cau bổ. Dễ mang theo, để được lâu nếu giữ khô.'],
        ];
    }

    // Nhận xét món của ban biên tập: vị, độ cay, hợp với
    private function notes()
    {
        return [
            'bun-bo-hue' => ['Đậm, thơm sả và mắm ruốc', 'Vừa đến cay, xin bớt sa tế nếu cần', 'bữa sáng, người thích món nước đậm đà'],
            'com-hen' => ['Mặn, bùi, cay, nhiều lớp giòn mềm', 'Cay rõ', 'người thích món trộn và muốn ăn nhẹ'],
            'banh-beo-nam-loc' => ['Ngọt tôm, nhẹ bụng', 'Nhẹ, cay ở nước chấm', 'đi nhóm, gọi nhiều loại để nếm'],
            'banh-khoai' => ['Giòn, béo, nước lèo bùi', 'Nhẹ', 'bữa chiều, trẻ em cũng dễ ăn'],
            'nem-lui' => ['Thơm mùi nướng, nước lèo sánh', 'Nhẹ', 'đi nhóm, thích món cuốn'],
            'che-hue' => ['Ngọt thanh, tuỳ loại', 'Không cay', 'tráng miệng, buổi chiều nóng'],
            'bun-hen' => ['Ngọt hến, đậm mắm ruốc', 'Cay rõ', 'bữa sáng, ăn nhẹ'],
            'banh-canh-nam-pho' => ['Ngọt tôm cua, nước sánh', 'Nhẹ', 'bữa xế, người lớn tuổi và trẻ em'],
            'com-am-phu' => ['Chua ngọt, nhiều vị trong một đĩa', 'Không cay', 'bữa trưa, người ăn cay kém'],
            'bun-thit-nuong' => ['Thơm sả, bùi đậu phộng', 'Nhẹ', 'bữa trưa nhanh gọn'],
            'banh-uot-thit-nuong' => ['Mềm, thơm thịt nướng', 'Nhẹ', 'ăn xế trên đường đi chùa Thiên Mụ'],
            'banh-ram-it' => ['Dẻo và giòn cùng lúc', 'Nhẹ', 'người thích bánh nếp'],
            'banh-canh-ca-loc' => ['Đậm, thơm nghệ và tiêu', 'Vừa', 'bữa sáng hoặc ăn khuya'],
            'bun-mam-nem' => ['Mặn ngọt, dậy mùi mắm', 'Cay rõ', 'người ăn được mắm'],
            'banh-ep' => ['Dẻo hoặc giòn, béo trứng', 'Vừa, cay ở nước chấm', 'ăn vặt cùng bạn bè'],
            'com-chay' => ['Thanh, ít dầu', 'Không cay', 'người ăn chay, ngày rằm'],
            'cafe-muoi' => ['Đắng dịu, béo, mằn mặn', 'Không cay', 'buổi sáng hoặc đầu giờ chiều'],
            'banh-canh-cua' => ['Ngọt cua, sánh', 'Nhẹ', 'ngày mưa, trời lạnh'],
            'bun-nghe' => ['Thơm nghệ, bùi', 'Vừa', 'người ăn được lòng heo'],
            'va-tron' => ['Chát nhẹ, bùi mè', 'Nhẹ', 'khai vị, món nhâm nhi'],
            'oc-hue' => ['Cay, thơm sả gừng', 'Cay rõ', 'buổi tối đi cùng bạn bè'],
            'che-bot-loc-heo-quay' => ['Ngọt mặn đan xen', 'Không cay', 'người thích thử món lạ'],
            'me-xung' => ['Ngọt, bùi, thơm mè', 'Không cay', 'quà cho gia đình, dùng với trà'],
            'tom-chua' => ['Chua, ngọt, cay', 'Vừa', 'ăn với thịt luộc, làm quà'],
            'mam-ruoc' => ['Mặn đậm, mùi mạnh', 'Không cay', 'người hay nấu món Huế'],
            'tre-hue' => ['Chua nhẹ, thơm riềng', 'Vừa', 'món nhâm nhi, làm quà'],
            'tra-cung-dinh' => ['Ngọt nhẹ, thơm thảo mộc', 'Không cay', 'quà cho người lớn tuổi'],
            'hat-sen-hue' => ['Bùi, thơm nhẹ', 'Không cay', 'nấu chè, món hầm'],
            'mut-gung-kim-long' => ['Cay ấm, ngọt', 'Ấm vị gừng', 'dùng với trà ngày lạnh'],
            'keo-cau' => ['Ngọt thanh, giòn', 'Không cay', 'trẻ em, quà nhỏ'],
            'banh-in' => ['Ngọt, mịn', 'Không cay', 'dùng với trà, ngày Tết'],
        ];
    }

    // đường dẫn, tên, địa chỉ, vĩ độ, kinh độ, mô tả ngắn, nội dung
    private function attractions()
    {
        return [
            ['dai-noi-hue', 'Đại Nội Huế', 'Trung tâm Kinh thành Huế', 16.4698, 107.5786, 'Khu hoàng thành của triều Nguyễn, gồm cổng Ngọ Môn, điện Thái Hoà và Tử Cấm Thành.', 'Đại Nội là nơi ở và làm việc của vua triều Nguyễn. Nên dành ít nhất nửa buổi để đi hết các khu chính.'],
            ['chua-thien-mu', 'Chùa Thiên Mụ', 'Đồi Hà Khê, bờ bắc sông Hương', 16.4536, 107.5448, 'Ngôi chùa cổ bên sông Hương, nổi bật với tháp Phước Duyên bảy tầng.', 'Chùa được lập năm 1601, thời chúa Nguyễn Hoàng. Có thể tới bằng xe hoặc đi thuyền trên sông Hương.'],
            ['lang-khai-dinh', 'Lăng Khải Định', 'Núi Châu Chữ, thành phố Huế', 16.3990, 107.5903, 'Lăng vua Khải Định, kết hợp kiến trúc Á – Âu và nghệ thuật khảm sành sứ.', 'Lăng xây từ năm 1920 đến 1931. Phần nội thất cung Thiên Định được khảm sành sứ và thuỷ tinh rất công phu.'],
            ['lang-tu-duc', 'Lăng Tự Đức', 'Phường Thuỷ Xuân, Huế', 16.4326, 107.5655, 'Khu lăng giữa rừng thông và hồ nước, được xem là một trong những lăng thơ mộng nhất Huế.', 'Lăng được xây từ năm 1864, khi vua Tự Đức còn sống. Nơi đây từng là chỗ vua nghỉ ngơi, đọc sách và làm thơ.'],
            ['lang-minh-mang', 'Lăng Minh Mạng', 'Quốc lộ 49, Huế', 16.3876, 107.5706, 'Lăng có bố cục đối xứng, nằm giữa núi, hồ và rừng cây.', 'Lăng Minh Mạng hoàn thành năm 1843, các công trình nằm dọc theo một trục thẳng xuyên qua hồ nước.'],
            ['cau-truong-tien', 'Cầu Trường Tiền', 'Sông Hương, Huế', 16.4688, 107.5890, 'Cây cầu thép sáu nhịp bắc qua sông Hương, biểu tượng của Huế.', 'Cầu được khánh thành năm 1899. Buổi tối cầu lên đèn, là nơi dạo bộ và ngắm sông Hương quen thuộc.'],
        ];
    }

    // đường dẫn, tên, khu vực, địa chỉ, vĩ độ, kinh độ, giờ, giá từ, giá đến, nổi bật trang chủ, các món có bán, mô tả ngắn
    // Toạ độ tra trên OpenStreetMap, phần lớn chỉ đúng tới tên đường
    private function places()
    {
        return [
            ['bun-bo-me-keo', 'Bún bò Mệ Kéo', null, '20 Bạch Đằng, Huế', 16.48192, 107.58336, '06:00 – 10:00', 20000, 30000, 1, ['bun-bo-hue'], 'Quán bún bò nhỏ, chỉ bán buổi sáng và thường đông khách.'],
            ['com-hen-hoa-dong', 'Cơm hến Hoa Đông', 'Cồn Hến', '64 Kiệt 7 Ưng Bình, Huế', 16.48198, 107.59323, '07:00 – 22:00', 10000, 15000, 1, ['com-hen', 'bun-hen'], 'Quán chuyên các món hến ở khu Vỹ Dạ, gần Cồn Hến.'],
            ['banh-beo-ba-do', 'Bánh bèo – nậm – lọc Bà Đỏ', null, '8 Nguyễn Bỉnh Khiêm, Huế', 16.48245, 107.58827, '08:00 – 20:00', null, null, 1, ['banh-beo-nam-loc'], 'Quán bánh Huế với đủ bánh bèo, nậm, lọc.'],
            ['nem-lui-tai-phu', 'Nem lụi Tài Phú', null, '2 Điện Biên Phủ, Huế', 16.45793, 107.58062, '09:00 – 22:00', 30000, 40000, 1, ['nem-lui', 'banh-khoai', 'bun-thit-nuong'], 'Quán đặc sản gần ga Huế, nổi tiếng với nem lụi và bánh khoái.'],
            ['banh-khoai-hanh', 'Bánh khoái Hạnh', 'Phố đi bộ', '11 Phó Đức Chính, Huế', 16.46626, 107.59510, '09:00 – 21:00', null, null, 1, ['banh-khoai', 'nem-lui', 'banh-beo-nam-loc', 'bun-thit-nuong', 'banh-uot-thit-nuong'], 'Quán bán bánh khoái, nem lụi và nhiều loại bánh Huế.'],
            ['che-hem', 'Chè Hẻm', 'Trung tâm bờ nam', '1 Kiệt 29 Hùng Vương, Huế', 16.46122, 107.59736, null, null, null, 1, ['che-hue'], 'Quán chè trong hẻm đường Hùng Vương với nhiều loại chè.'],
            ['banh-khoai-lac-thien', 'Bánh khoái Lạc Thiện', 'Khu vực Đại Nội', '6 Đinh Tiên Hoàng, Huế', 16.46873, 107.58512, null, null, null, 0, ['banh-khoai'], 'Quán bánh khoái lâu năm gần cửa Thượng Tứ.'],
            ['com-am-phu-nguyen-thai-hoc', 'Cơm Âm Phủ', 'Phố đi bộ', '51 Nguyễn Thái Học, Huế', 16.46826, 107.59669, null, 25000, 35000, 0, ['com-am-phu'], 'Quán bán cơm âm phủ trên đường Nguyễn Thái Học.'],
            ['banh-canh-nam-pho-thuy', 'Bánh canh Nam Phổ Thúy', 'Trung tâm bờ nam', '16 Phạm Hồng Thái, Huế', 16.46486, 107.58927, null, 15000, 20000, 0, ['banh-canh-nam-pho'], 'Quán bánh canh Nam Phổ bán buổi chiều.'],
            ['banh-canh-cua-huong', 'Bánh canh cua rời Hương', 'Trung tâm bờ nam', '30 Phạm Hồng Thái, Huế', 16.46389, 107.58996, '06:00 – 22:00', null, null, 0, ['banh-canh-cua'], 'Quán bánh canh cua, mở từ sáng đến tối.'],
            ['banh-uot-huyen-anh', 'Bánh ướt thịt nướng Huyền Anh', null, '50 Kim Long, Huế', 16.45889, 107.56295, '08:00 – 19:00', null, null, 0, ['banh-uot-thit-nuong', 'bun-thit-nuong'], 'Quán bánh ướt thịt nướng trên đường ra chùa Thiên Mụ.'],
            ['com-chay-lien-hoa', 'Cơm chay Liên Hoa', 'Trung tâm bờ nam', '3 Lê Quý Đôn, Huế', 16.46504, 107.59725, '09:00 – 21:00', 15000, 55000, 0, ['com-chay'], 'Quán cơm chay với thực đơn nhiều món.'],
            ['quan-chay-thanh-lieu', 'Quán chay Thanh Liễu', 'Phố đi bộ', '50 Nguyễn Công Trứ, Huế', 16.47139, 107.59716, '07:00 – 20:00', null, null, 0, ['com-chay'], 'Quán chay trên đường Nguyễn Công Trứ.'],
            ['bun-hen-quan-nho', 'Bún hến Quán Nhỏ', 'Trung tâm bờ nam', '9 Ngô Quyền, Huế', 16.46346, 107.59047, '06:00 – 12:00', null, null, 0, ['bun-hen', 'com-hen'], 'Quán bún hến bán buổi sáng.'],
            ['bun-mam-nem-me-theo', 'Bún mắm nêm Mệ Thẻo', null, '64 Bà Triệu, Huế', 16.46631, 107.59967, '08:00 – 21:00', null, null, 0, ['bun-mam-nem'], 'Quán bún mắm nêm trên đường Bà Triệu.'],
            ['banh-canh-ca-loc-binh', 'Bánh canh cá lóc Bình', null, '140 Trường Chinh, Huế', 16.46091, 107.60382, '05:00 – 23:00', null, null, 0, ['banh-canh-ca-loc'], 'Quán bánh canh cá lóc mở từ sáng sớm đến khuya.'],
            ['bun-thit-nuong-dao-duy-tu', 'Bún thịt nướng Bà Tý', null, '81 Đào Duy Từ, Huế', 16.47965, 107.58368, '16:00 – 19:00', null, null, 0, ['bun-thit-nuong', 'nem-lui', 'banh-uot-thit-nuong'], 'Quán bún thịt nướng và nem lụi, bán buổi chiều.'],
            ['banh-canh-ba-doi', 'Bánh canh Bà Đợi', 'Khu vực Đại Nội', '75 Nguyễn Trãi, Huế', 16.46316, 107.57591, '07:00 – 22:00', 20000, 33000, 0, [], 'Quán bánh canh trong khu Thành Nội.'],
            ['oc-minh-nghia', 'Ốc Minh Nghĩa', null, '253 Phan Bội Châu, Huế', 16.44511, 107.58303, '09:00 – 21:00', null, null, 0, ['oc-hue'], 'Quán ốc trên đường Phan Bội Châu.'],
            ['nha-hang-cung-dinh', 'Nhà hàng Cung Đình', null, '3 Nguyễn Sinh Sắc, Huế', 16.47575, 107.60118, '11:30 – 21:00', null, null, 0, [], 'Nhà hàng phục vụ các món cung đình Huế.'],
            ['hue-1986-bistro-cafe', "Huế 1986's Bistro & Cafe", 'Phố đi bộ', '2 Kiệt 67 Võ Thị Sáu, Huế', 16.47071, 107.59565, '08:00 – 21:00', 17000, 70000, 0, [], 'Quán ăn và cà phê trong khu phố đi bộ.'],
            ['bun-bo-o-cuong-chu-diep', 'Bún bò O Cương – Chú Điệp', null, '6 Trần Thúc Nhẫn, Huế', 16.45753, 107.58267, '06:30 – 11:00', 15000, 30000, 0, ['bun-bo-hue'], 'Quán bún bò bán buổi sáng, gần ga Huế.'],
            ['bun-bo-o-phuong', 'Bún bò O Phượng', null, '24 Nguyễn Khuyến, Huế', 16.4574, 107.59516, null, null, null, 0, ['bun-bo-hue'], 'Quán bún bò Huế trên đường Nguyễn Khuyến.'],
            ['bun-bo-o-hoa', 'Bún bò O Hòa', null, '162 Mai Thúc Loan, Huế', 16.47627, 107.58199, null, null, null, 0, ['bun-bo-hue'], 'Quán bún bò Huế trong Thành Nội.'],
            ['com-hen-ba-cam', 'Cơm hến Bà Cam', null, '49 Tùng Thiện Vương, Huế', 16.48283, 107.60282, '06:00 – 20:00', 10000, 50000, 0, ['com-hen', 'bun-hen'], 'Quán cơm hến, bún hến ở phường Vỹ Dạ.'],
            ['com-hen-dap-da', 'Cơm hến Đập Đá', null, '1 Hàn Mặc Tử, Huế', 16.47273, 107.59923, '06:00 – 21:00', 10000, 20000, 0, ['com-hen', 'bun-hen'], 'Quán cơm hến gần Đập Đá.'],
            ['com-hen-o-no', 'Cơm hến O Nở', null, '22 Trần Phú, Huế', 16.45557, 107.5922, null, null, null, 0, ['com-hen'], 'Quán cơm hến trên đường Trần Phú.'],
            ['bun-hen-hong-thuy', 'Bún hến Hồng Thủy', null, '90 Hàn Thuyên, Huế', 16.47358, 107.58278, null, null, null, 0, ['bun-hen'], 'Quán bún hến trong Thành Nội.'],
            ['nem-lui-ong-me-gia', 'Nem lụi Ông Mệ Già', null, '25 Đào Duy Từ, Huế', 16.47965, 107.58368, null, null, null, 0, ['nem-lui'], 'Quán nem lụi trên đường Đào Duy Từ.'],
            ['banh-khoai-thu-suong', 'Bánh khoái Thu Sương', null, '86 Kim Long, Huế', null, null, null, null, null, 0, ['banh-khoai'], 'Quán bánh khoái trên đường Kim Long.'],
            ['banh-khoai-lac-thanh', 'Bánh khoái Lạc Thạnh', null, '10 Đinh Tiên Hoàng, Huế', 16.46873, 107.58512, null, null, null, 0, ['banh-khoai'], 'Quán bánh khoái gần cửa Thượng Tứ.'],
            ['com-am-phu-54', 'Cơm âm phủ Huế 54', null, '54 Phan Châu Trinh, Huế', null, null, null, null, null, 0, ['com-am-phu'], 'Quán cơm âm phủ trên đường Phan Châu Trinh.'],
            ['com-am-phu-abc', 'Cơm âm phủ ABC', null, '48 Ngô Quyền, Huế', 16.46117, 107.58841, null, null, null, 0, ['com-am-phu'], 'Quán cơm âm phủ trên đường Ngô Quyền.'],
            ['banh-canh-o-thu', 'Bánh canh Nam Phổ O Thu', null, '374 Chi Lăng, Huế', 16.48346, 107.5903, null, null, null, 0, ['banh-canh-nam-pho'], 'Quán bánh canh Nam Phổ ở khu Gia Hội.'],
            ['banh-canh-o-hang', 'Bánh canh Nam Phổ O Hằng', null, '16 Hà Huy Tập, Huế', 16.46537, 107.6014, null, null, null, 0, ['banh-canh-nam-pho'], 'Quán bánh canh Nam Phổ trên đường Hà Huy Tập.'],
            ['banh-hue-di-xinh', 'Bánh Huế Dì Xinh', null, '82 Lê Thánh Tôn, Huế', 16.47548, 107.58193, null, null, null, 0, ['banh-beo-nam-loc'], 'Quán bánh nậm và bánh Huế trong Thành Nội.'],
            ['banh-hue-o-thuy', 'Bánh Huế O Thủy', null, '27 Nguyễn Khuyến, Huế', 16.4574, 107.59516, null, null, null, 0, ['banh-beo-nam-loc'], 'Quán bánh nậm và bánh Huế ở bờ nam.'],
            ['banh-beo-ba-cu', 'Bánh bèo Bà Cư', null, '107 Nguyễn Huệ, Huế', 16.45785, 107.58845, null, null, null, 0, ['banh-beo-nam-loc'], 'Quán bánh bèo, nậm, lọc trên đường Nguyễn Huệ.'],
            ['banh-loc-o-giau', 'Bánh lọc O Giàu', null, '109 Lê Huân, Huế', 16.46743, 107.57493, null, null, null, 0, ['banh-beo-nam-loc'], 'Quán bánh bột lọc gần Đại Nội.'],
            ['banh-chi', 'Bánh ram ít Bánh Chi', null, '65 Nguyễn Trãi, Huế', 16.46793, 107.57238, null, null, null, 0, ['banh-ram-it'], 'Quán bánh ram ít trên đường Nguyễn Trãi.'],
            ['hue-xua', 'Quán Huế Xưa', null, '1 Nguyễn Bỉnh Khiêm, Huế', 16.48245, 107.58827, null, null, null, 0, ['banh-ram-it'], 'Quán bán bánh ram ít ở khu Gia Hội.'],
            ['banh-canh-mui', 'Bánh canh Mùi', null, '111A Trường Chinh, Huế', 16.46091, 107.60382, '14:00 – 22:00', 12000, 25000, 0, ['banh-canh-ca-loc'], 'Quán bánh canh cá lóc bán chiều tối.'],
            ['banh-canh-di-huong', 'Bánh canh cá lóc Dì Hương', null, '14 Lê Thánh Tôn, Huế', 16.47548, 107.58193, null, 20000, 25000, 0, ['banh-canh-ca-loc'], 'Quán bánh canh cá lóc trong Thành Nội.'],
            ['banh-canh-o-cuc', 'Bánh canh cá lóc O Cúc', null, '57 Đinh Công Tráng, Huế', 16.47331, 107.58411, null, 20000, 25000, 0, ['banh-canh-ca-loc'], 'Quán bánh canh cá lóc trên đường Đinh Công Tráng.'],
            ['bun-mam-nem-o-be', 'Bún mắm nêm O Bê', null, '1 Phan Đăng Lưu, Huế', 16.47366, 107.58822, null, null, null, 0, ['bun-mam-nem'], 'Quán bún mắm nêm ở khu chợ Đông Ba.'],
            ['banh-ep-chi-hue', 'Bánh ép Chị Huệ', null, '116 Lê Ngô Cát, Huế', 16.43881, 107.58148, null, null, null, 0, ['banh-ep'], 'Quán bánh ép trên đường Lê Ngô Cát.'],
            ['banh-ep-nguyen-du', 'Bánh ép Nguyễn Du', null, '20 Nguyễn Du, Huế', 16.47931, 107.58832, null, null, null, 0, ['banh-ep'], 'Quán bánh ép ăn vặt trên đường Nguyễn Du.'],
            ['banh-ep-gia-di', 'Bánh ép Gia Di', null, '4 Phùng Chí Kiên, Huế', 16.46289, 107.60452, null, null, null, 0, ['banh-ep'], 'Quán bánh ép trên đường Phùng Chí Kiên.'],
            ['che-trang-trang', 'Chè Trang Trang', null, '99 Phan Đình Phùng, Huế', 16.4565, 107.59059, null, null, null, 0, ['che-hue'], 'Quán chè bên sông An Cựu.'],
            ['che-mo-ton-dich', 'Chè Mợ Tôn Đích', null, '20 Đinh Tiên Hoàng, Huế', 16.47096, 107.58326, null, null, null, 0, ['che-hue', 'che-bot-loc-heo-quay'], 'Quán chè lâu năm, có chè bột lọc heo quay.'],
            ['che-cam', 'Chè Cầm', null, '10 Nguyễn Sinh Cung, Huế', 16.48395, 107.59588, null, null, null, 0, ['che-bot-loc-heo-quay', 'che-hue'], 'Quán chè bột lọc heo quay ở Vỹ Dạ.'],
            ['che-dong-suong-sau', 'Đông Sương Sầu', null, '89 Nguyễn Huệ, Huế', 16.45875, 107.59821, null, null, null, 0, ['che-hue'], 'Quán chè và đồ mát trên đường Nguyễn Huệ.'],
            ['ca-phe-muoi-nguyen-luong-bang', 'Cà Phê Muối – Nguyễn Lương Bằng', null, '10 Nguyễn Lương Bằng, Huế', 16.46275, 107.59889, '06:30 – 11:15, 14:00 – 22:00', 20000, 30000, 0, ['cafe-muoi'], 'Quán cà phê muối, nghỉ buổi trưa.'],
            ['ca-phe-muoi-dang-thai-than', 'Cà Phê Muối – Đặng Thái Thân', null, '142 Đặng Thái Thân, Huế', 16.47112, 107.5729, '06:30 – 12:00, 13:30 – 22:00', 20000, 30000, 0, ['cafe-muoi'], 'Cơ sở cà phê muối gần Đại Nội.'],
            ['cho-an-cuu', 'Chợ An Cựu', null, '89 Hùng Vương, Huế', 16.4575, 107.60067, null, null, null, 0, ['bun-nghe', 'va-tron'], 'Chợ ở bờ nam, có khu hàng ăn với bún nghệ và món Huế dân dã.'],
            ['me-xung-thien-huong', 'Mè xửng Thiên Hương', null, '20 Chi Lăng, Huế', 16.48346, 107.5903, null, null, null, 0, ['me-xung'], 'Cửa hàng mè xửng ở khu Gia Hội.'],
            ['me-xung-nam-thuan', 'Mè xửng Nam Thuận', null, '201 Huỳnh Thúc Kháng, Huế', 16.47368, 107.58896, null, null, null, 0, ['me-xung'], 'Cửa hàng mè xửng gần chợ Đông Ba.'],
            ['tom-chua-trong-tin', 'Tôm chua Trọng Tín', null, '21 Đặng Trần Côn, Huế', 16.46465, 107.57484, null, null, null, 0, ['tom-chua'], 'Cửa hàng mắm tôm chua gần Đại Nội.'],
            ['tom-chua-co-ri', 'Tôm chua Cô Ri', null, '184 Tăng Bạt Hổ, Huế', 16.48484, 107.5659, null, null, null, 0, ['tom-chua'], 'Cửa hàng mắm tôm chua trên đường Tăng Bạt Hổ.'],
            ['tre-ba-ngon', 'Nem tré Bà Ngôn', null, '220/4 Nguyễn Sinh Cung, Huế', 16.48395, 107.59588, null, null, null, 0, ['tre-hue'], 'Cơ sở nem tré ở Vỹ Dạ.'],
            ['tra-cung-dinh-duc-phuong', 'Trà cung đình Đức Phượng', null, '24 Nguyễn Huệ, Huế', 16.45785, 107.58845, null, null, null, 0, ['tra-cung-dinh'], 'Cửa hàng trà cung đình trên đường Nguyễn Huệ.'],
            ['sen-hue-food', 'Sen Huế Food', null, '168 Tăng Bạt Hổ, Huế', 16.48484, 107.5659, null, null, null, 0, ['hat-sen-hue'], 'Cửa hàng hạt sen và sản phẩm từ sen.'],
            ['cho-dong-ba', 'Chợ Đông Ba', 'Chợ Đông Ba', 'Đường Trần Hưng Đạo, Huế', 16.47244, 107.58864, null, null, null, 0, ['che-hue', 'banh-beo-nam-loc', 'banh-canh-nam-pho', 'va-tron', 'me-xung', 'tom-chua', 'mam-ruoc', 'tre-hue', 'tra-cung-dinh', 'hat-sen-hue', 'mut-gung-kim-long', 'keo-cau', 'banh-in'], 'Khu chợ lâu đời bên sông Hương, có khu ăn uống và nhiều gian hàng đặc sản.'],
        ];
    }

    // đường dẫn, tên, thời lượng, ảnh, mô tả, các chặng (tên, từ, đến, đường dẫn quán, nội dung)
    private function tours()
    {
        return [
            ['food-tour-hue-1-ngay', 'Gợi ý food tour Huế', '1 ngày', 'cho-dong-ba', 'Lịch trình tham khảo để bạn thưởng thức nhiều hương vị trong một ngày.', [
                ['Buổi sáng', '07:00', '10:00', 'cho-dong-ba', 'Bắt đầu ngày mới với bún bò Huế hoặc bún hến. Sau đó ghé chợ Đông Ba khám phá đặc sản địa phương.'],
                ['Buổi trưa', '11:00', '14:00', 'com-hen-hoa-dong', 'Thưởng thức cơm hến, bánh bèo, bánh nậm và bánh lọc. Dành thời gian khám phá những con phố cổ.'],
                ['Buổi chiều', '15:00', '18:00', 'che-hem', 'Thưởng thức chè Huế, mua mè xửng hoặc tôm chua làm quà và kết thúc hành trình bằng một buổi dạo phố.'],
            ]],
            ['food-tour-hue-buoi-sang', 'Một buổi sáng ăn kiểu Huế', 'Nửa ngày', 'dai-noi-hue', 'Ăn sáng đúng vị, đi Đại Nội rồi dùng bữa trưa nhẹ với bánh Huế.', [
                ['Ăn sáng', '06:30', '07:30', 'bun-bo-me-keo', 'Ăn bún bò từ sớm, vì quán chỉ bán buổi sáng.'],
                ['Tham quan Đại Nội', '08:00', '10:30', null, 'Vào cổng Ngọ Môn, đi qua điện Thái Hoà và các khu trong hoàng thành.'],
                ['Ăn trưa', '11:00', '12:30', 'banh-beo-ba-do', 'Gọi mỗi loại bánh bèo, nậm, lọc một ít để nếm đủ vị.'],
            ]],
            ['food-tour-hue-chieu-toi', 'Chiều và tối bên sông Hương', 'Nửa ngày', 'cau-truong-tien', 'Đi chùa Thiên Mụ lúc chiều mát, ăn tối món nướng và dạo cầu Trường Tiền.', [
                ['Bánh ướt Kim Long', '15:30', '16:30', 'banh-uot-huyen-anh', 'Ăn nhẹ bánh ướt thịt nướng trước khi tới chùa.'],
                ['Chùa Thiên Mụ', '16:45', '17:45', null, 'Ngắm sông Hương lúc chiều xuống từ sân chùa.'],
                ['Ăn tối', '18:15', '19:30', 'nem-lui-tai-phu', 'Nem lụi cuốn bánh tráng, thêm một đĩa bánh khoái nóng.'],
                ['Dạo cầu Trường Tiền', '20:00', '21:30', null, 'Xem cầu lên đèn và đi bộ quanh khu phố đi bộ.'],
            ]],
        ];
    }
}
