<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Attraction;
use App\Models\Destination;
use App\Models\Food;
use App\Models\FoodCategory;
use App\Models\PartnerRequest;
use App\Models\Place;
use App\Models\Review;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $foods = $this->dishes()->where('is_featured', 1)->ordered()->limit(9)->get();

        return view('front_end.home', [
            'foods' => $foods,
            'categories' => $foods->pluck('category')->filter(fn ($c) => $c && $c->is_status)->unique('id')->sortBy('position'),
            'places' => Place::active()->forCard()->orderByDesc('is_featured')->ordered()->limit(6)->get(),
            'specialties' => $this->specialtyQuery()->ordered()->limit(3)->get(),
            'areas' => Area::active()->ordered()->limit(5)->get(),
            'tour' => Tour::active()->with('stops')->where('is_featured', 1)->ordered()->first(),
            'destinations' => Destination::active()->withCount(['foods' => fn ($q) => $q->active()])->where('is_featured', 1)->ordered()->limit(6)->get(),
        ]);
    }

    public function foods(Request $request)
    {
        $slug = $this->text($request, 'loai');
        if ($slug === FoodCategory::SPECIALTY) return redirect()->route('specialties');

        $query = $this->dishes();
        $this->filter($request, $query);
        if ($slug) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $slug));
        }
        return view('front_end.foods', [
            'foods' => $query->ordered()->paginate(12)->withQueryString(),
            'categories' => FoodCategory::active()->where('slug', '<>', FoodCategory::SPECIALTY)->ordered()->get(),
            'destinations' => Destination::active()->ordered()->get(),
        ]);
    }

    public function specialties()
    {
        return view('front_end.specialties', ['foods' => $this->specialtyQuery()->ordered()->paginate(12)]);
    }

    public function about()
    {
        return view('front_end.about');
    }

    public function food($slug)
    {
        $food = $this->detail(Food::with(['category', 'destination']), $slug);
        $places = $food->places()->active()->forCard()->ordered()->get();
        return view('front_end.food', [
            'item' => $food,
            'places' => $places,
            'reviews' => $this->latestReviews($places->pluck('id')),
            'moreUrl' => route('reviews', ['mon' => $food->id]),
            'related' => ($food->category->slug === FoodCategory::SPECIALTY ? $this->specialtyQuery() : $this->dishes())->where('id', '<>', $food->id)
                ->orderByRaw('category_id = ? desc, destination_id = ? desc', [$food->category_id, $food->destination_id])->ordered()->limit(3)->get(),
        ]);
    }

    public function places(Request $request)
    {
        $query = Place::active()->forCard();
        // Tìm quán theo tên quán, địa chỉ hoặc tên món quán có bán
        $this->filter($request, $query, fn ($w, $like) => $w->orWhere('address', 'like', $like)
            ->orWhereHas('foods', fn ($f) => $f->active()->where('title', 'like', $like)));
        if ($area = (int) $this->text($request, 'khu-vuc')) $query->where('area_id', $area);

        // ?gan=vĩ độ,kinh độ: do nút "Tìm quán quanh bạn" gửi lên
        $near = $this->location($request);
        if ($near) $query->nearby(...$near);

        return view('front_end.places', [
            'near' => (bool) $near,
            'places' => $query->ordered()->paginate(12)->withQueryString(),
            'areas' => Area::active()->ordered()->get(),
            'destinations' => Destination::active()->ordered()->get(),
        ]);
    }

    public function place($slug)
    {
        $place = $this->detail(Place::with(['area', 'destination'])->withReviewCount(), $slug);
        $foods = $place->foods()->active()->forCard()->ordered()->get();

        return view('front_end.place', [
            'item' => $place,
            'foods' => $foods,
            // Món cùng điểm đến nhưng quán chưa ghi là có bán, thêm vào cho đủ 12 món gợi ý
            'more' => $this->dishes()->where('destination_id', $place->destination_id)->whereNotIn('id', $foods->pluck('id'))
                ->orderByDesc('is_featured')->ordered()->limit(max(3, 12 - $foods->count()))->get(),
            'reviews' => $this->latestReviews([$place->id]),
            'moreUrl' => route('reviews', ['quan' => $place->id]),
        ]);
    }

    // Nút "Xem thêm": 5 đánh giá tiếp theo, cũ hơn đánh giá cuối đang hiện (?truoc=id)
    public function reviews(Request $request)
    {
        $places = [(int) $this->text($request, 'quan')];
        if ($food = (int) $this->text($request, 'mon')) {
            $places = Food::active()->findOrFail($food)->places()->pluck('st_places.id');
        }
        $reviews = $this->latestReviews($places, (int) $this->text($request, 'truoc'));

        return response()->json([
            'html' => view('front_end.block.review_items', ['reviews' => $reviews->take(5), 'showPlace' => (bool) $food])->render(),
            'more' => $reviews->count() > 5,
        ]);
    }

    // Khách gửi đánh giá, hiện ngay. Quản trị ẩn hoặc xoá được ở mục Đánh giá
    public function reviewStore(Request $request)
    {
        $back = strtok(url()->previous(route('places')), '#') . '#danh-gia';

        $validator = validator($request->all(), [
            'place_id' => 'required|integer',
            'name' => 'required|string|max:100',
            'content' => 'required|string|max:1000',
        ], [], ['place_id' => 'cơ sở', 'name' => 'tên của bạn', 'content' => 'nội dung đánh giá']);
        if ($validator->fails()) return redirect($back)->withErrors($validator)->withInput();

        $input = $validator->validated();
        $place = Place::active()->findOrFail($input['place_id']);
        // Ô "website" bị ẩn với người dùng, chỉ máy gửi spam mới điền
        if (!$request->filled('website')) $place->reviews()->create(['name' => $input['name'], 'content' => $input['content'], 'is_status' => 1]);

        return redirect($back)->with('success', 'Cảm ơn bạn đã đánh giá!');
    }

    public function destinations()
    {
        // Chỉ có một điểm đến thì vào thẳng trang của nơi đó
        $only = Destination::active()->limit(2)->get(['id', 'slug']);
        if ($only->count() === 1) return redirect()->route('destination', $only[0]->slug);

        return view('front_end.destinations', [
            'destinations' => Destination::active()->withCount(['foods' => fn ($q) => $q->active()])->ordered()->paginate(12),
        ]);
    }

    public function destination($slug)
    {
        $item = $this->detail(Destination::query(), $slug);
        return view('front_end.destination', [
            'item' => $item,
            'attractions' => $item->attractions()->active()->ordered()->get(),
            'foods' => $item->foods()->active()->forCard()->ordered()->limit(6)->get(),
            'places' => $item->places()->active()->forCard()->ordered()->limit(6)->get(),
            'tours' => $item->tours()->active()->with('destination')->withCount('stops')->ordered()->limit(3)->get(),
        ]);
    }

    public function attraction($slug)
    {
        $item = $this->detail(Attraction::with('destination'), $slug);
        return view('front_end.attraction', [
            'item' => $item,
            'related' => Attraction::active()->where('destination_id', $item->destination_id)->where('id', '<>', $item->id)->ordered()->limit(3)->get(),
            'foods' => Food::active()->forCard()->where('destination_id', $item->destination_id)->ordered()->limit(3)->get(),
        ]);
    }

    public function tours()
    {
        return view('front_end.tours', [
            'tours' => Tour::active()->with('destination')->withCount('stops')->ordered()->paginate(12),
        ]);
    }

    public function tour($slug)
    {
        return view('front_end.tour', [
            // Quán đang ẩn thì không gắn link vào chặng
            'item' => $this->detail(Tour::with(['destination', 'stops.place' => fn ($q) => $q->active()]), $slug),
        ]);
    }

    public function map()
    {
        $points = collect();
        foreach ([['place', Place::class, 'Quán ăn'], ['attraction', Attraction::class, 'Điểm tham quan']] as [$route, $model, $label]) {
            foreach ($model::active()->when($route === 'place', fn ($q) => $q->withReviewCount())->whereNotNull('lat')->whereNotNull('lng')->ordered()->limit(500)->get() as $item) {
                $points->push([
                    'type' => $route, 'label' => $label, 'title' => $item->title, 'address' => $item->address,
                    'lat' => (float) $item->lat, 'lng' => (float) $item->lng,
                    'url' => route($route, $item->slug), 'map' => $item->direction_url ?? $item->map_url,
                    'info' => $route === 'place'
                        ? array_values(array_filter([$item->open_hours ? "Giờ mở cửa: $item->open_hours" : '', "Giá tham khảo: $item->price_text", $item->review_text]))
                        : [],
                ]);
            }
        }
        return view('front_end.map', ['points' => $points]);
    }

    public function partner()
    {
        return view('front_end.partner');
    }

    public function partnerStore(Request $request)
    {
        $input = $request->validate([
            'shop_name' => 'required|string|max:255',
            'contact_name' => 'required|string|max:255',
            'phone' => ['required', 'regex:/^\+?[0-9 .]{9,15}$/'],
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:255',
            'message' => 'nullable|string|max:2000',
        ], ['phone.regex' => 'Số điện thoại không hợp lệ.'], [
            'shop_name' => 'tên quán', 'contact_name' => 'người liên hệ', 'phone' => 'số điện thoại', 'address' => 'địa chỉ', 'message' => 'lời nhắn',
        ]);
        // Ô "website" bị ẩn với người dùng, chỉ máy gửi spam mới điền
        if (!$request->filled('website')) PartnerRequest::create($input);

        return redirect()->route('partner')->with('success', 'Cảm ơn bạn! Chúng tôi đã nhận được đăng ký và sẽ liên hệ sớm.');
    }

    public function sitemap()
    {
        $urls = collect(['home', 'map', 'places', 'foods', 'tours', 'specialties', 'about', 'partner'])->map(fn ($name) => ['loc' => route($name)]);
        foreach (['food' => Food::class, 'place' => Place::class, 'destination' => Destination::class, 'attraction' => Attraction::class, 'tour' => Tour::class] as $route => $model) {
            foreach ($model::active()->get(['id', 'slug', 'updated_at']) as $item) {
                $urls->push(['loc' => route($route, $item->slug), 'lastmod' => optional($item->updated_at)->toAtomString()]);
            }
        }
        return response()->view('front_end.sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }

    // Lấy bản ghi đang hiển thị theo đường dẫn và tăng lượt xem (không làm đổi ngày cập nhật)
    private function detail($query, $slug)
    {
        $item = $query->active()->where('slug', $slug)->firstOrFail();
        DB::table($item->getTable())->where('id', $item->id)->increment('viewed');
        return $item;
    }

    // Lấy dư một đánh giá để biết còn "Xem thêm" hay không
    private function latestReviews($placeIds, $before = 0)
    {
        return Review::active()->with('place:id,title,slug')->whereIn('place_id', $placeIds)
            ->when($before, fn ($q) => $q->where('id', '<', $before))->orderByDesc('id')->limit(6)->get();
    }

    // Món ăn tại quán, không gồm sản phẩm đặc sản (đã có trang riêng)
    private function dishes()
    {
        return Food::active()->forCard()->whereHas('category', fn ($q) => $q->where('slug', '<>', FoodCategory::SPECIALTY));
    }

    private function specialtyQuery()
    {
        return Food::active()->forCard()->whereHas('category', fn ($q) => $q->where('slug', FoodCategory::SPECIALTY));
    }

    // "16.46,107.59" => [16.46, 107.59]; sai định dạng thì bỏ qua
    private function location(Request $request)
    {
        if (!preg_match('/^(-?\d{1,2}(?:\.\d+)?),(-?\d{1,3}(?:\.\d+)?)$/', $this->text($request, 'gan'), $m)) return null;
        return abs($m[1]) <= 90 && abs($m[2]) <= 180 ? [(float) $m[1], (float) $m[2]] : null;
    }

    // Bộ lọc chung: từ khoá và điểm đến. $more: thêm chỗ tìm từ khoá
    private function filter(Request $request, $query, callable $more = null)
    {
        if ($q = $this->text($request, 'q')) {
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $query->where(function ($w) use ($like, $more) {
                $w->where('title', 'like', $like)->orWhere('description', 'like', $like);
                if ($more) $more($w, $like);
            });
        }
        if ($slug = $this->text($request, 'diem-den')) {
            $query->whereHas('destination', fn ($d) => $d->where('slug', $slug));
        }
    }

    private function text(Request $request, $key)
    {
        $value = $request->query($key);
        return is_string($value) ? trim($value) : '';
    }
}
