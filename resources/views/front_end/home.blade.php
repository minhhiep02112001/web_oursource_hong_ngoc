@extends('front_end._index')
@section('content')
<section class="hero" style="padding:0">
 <div class="wrap hero-inner">
  <div>
   <div class="eyebrow">{{ site('hero_eyebrow') }}</div>
   <h1>{{ site('hero_title') }} <em>{{ site('hero_title_em') }}</em> {{ site('hero_title_end') }}</h1>
   <p>{{ site('hero_text') }}</p>
   <form class="searchbar hero-search" action="{{ route('places') }}"><input name="q" type="search" aria-label="Tìm quán ăn" placeholder="Tên quán, món ăn hoặc tên đường"><button>Tìm quán</button></form>
   <div class="hero-actions">@include('front_end.block.nearby_button', ['class' => 'primary'])<a class="ghost" href="{{ route('tours') }}">Lịch trình Food Tour</a></div>
  </div>
  <div class="hero-photo" style="background-image:linear-gradient(180deg,#0000,#0005),url('{{ imageUrl(site('hero_image'), 1200, 900) }}')"><div class="photo-tag">{{ site('hero_tag') }} <span>{{ site('hero_tag_note') }}</span></div></div>
 </div>
</section>

<div class="wrap stats stats-5">
 <a class="stat" href="{{ route('places') }}"><strong>Tìm quán</strong><span>Tìm kiếm quán ăn ngon</span></a>
 <a class="stat" href="{{ route('foods') }}"><strong>Món ngon</strong><span>Khám phá món ăn đặc sản</span></a>
 <a class="stat" href="{{ route('places') }}"><strong>Giá cả</strong><span>Xem giá cả và địa chỉ</span></a>
 <a class="stat" href="{{ route('places') }}"><strong>Đánh giá</strong><span>Đọc đánh giá từ khách hàng</span></a>
 <a class="stat" href="{{ route('map') }}"><strong>Bản đồ</strong><span>Tìm đường đến quán nhanh chóng</span></a>
</div>

@if ($places->isNotEmpty())
<section id="quan-an" style="padding-bottom:0">
 <div class="wrap">
  <div class="section-head"><div><div class="kicker">Food near you</div><h2>Tìm quán ăn quanh bạn</h2></div><p>Mỗi quán có địa chỉ, giá tham khảo, giờ hoạt động, đánh giá của khách và hướng dẫn đường đi.</p></div>
  <div class="cards">
   @foreach ($places as $place)
    @include('front_end.block.place_card')
   @endforeach
  </div>
  <div class="section-more"><a class="outline" href="{{ route('places') }}">Xem tất cả quán ăn →</a></div>
 </div>
</section>
@endif

<section id="mon-ngon">
 <div class="wrap">
  <div class="section-head"><div><div class="kicker">Taste of Hue</div><h2>Món ngon phải thử</h2></div><p>{{ site('food_text') }}</p></div>
  <form class="searchbar" action="{{ route('foods') }}"><input id="search" name="q" type="search" aria-label="Tìm món ăn" placeholder="Bạn muốn ăn món gì? (ví dụ: bún bò, bánh bèo...)"><button>Tìm kiếm</button></form>
  <div class="filters">
   <button type="button" class="chip active" data-filter="all">Tất cả</button>
   @foreach ($categories as $category)
    <button type="button" class="chip" data-filter="{{ $category->id }}">{{ $category->title }}</button>
   @endforeach
  </div>
  <div class="cards" id="foodCards">
   @foreach ($foods as $food)
    @include('front_end.block.food_card')
   @endforeach
   <div class="empty {{ $foods->isEmpty() ? 'show' : '' }}" id="empty">Chưa tìm thấy món phù hợp. Bạn thử từ khóa khác nhé!</div>
  </div>
  <div class="section-more"><a class="outline" href="{{ route('foods') }}">Xem tất cả món ngon →</a></div>
 </div>
</section>

@if ($destinations->count() > 1)
<section id="diem-den" style="padding-top:10px">
 <div class="wrap">
  <div class="section-head"><div><div class="kicker">Places to go</div><h2>Điểm đến nổi bật</h2></div><p>Mỗi vùng đất có cảnh đẹp và hương vị riêng. Chọn nơi bạn muốn đến.</p></div>
  <div class="cards {{ $destinations->count() === 4 ? 'cards-4' : '' }}">
   @foreach ($destinations as $destination)
    @include('front_end.block.destination_card')
   @endforeach
  </div>
 </div>
</section>
@endif

<section id="ban-do" style="padding-top:10px">
 <div class="wrap">
  <div class="section-head"><div><div class="kicker">Find your flavor</div><h2>Đi đâu để ăn ngon?</h2></div><p>{{ site('map_text') }}</p></div>
  <div class="map-panel">
   <div class="map-copy"><div class="kicker">Food map</div><h3>Mỗi góc phố, một hương vị.</h3><p>Xem địa chỉ và vị trí quán ăn trên bản đồ, bấm vào từng điểm để đọc thông tin và mở chỉ đường.</p><a class="primary" href="{{ route('map') }}">Mở bản đồ →</a></div>
   <div class="map-visual"><div class="map-card"><strong>📍 Gợi ý khám phá ẩm thực</strong><div class="pinlist">
    @forelse ($areas as $area)
     <span><a href="{{ route('places', ['khu-vuc' => $area->id]) }}">{{ $area->title }}@if ($area->note) – {{ $area->note }}@endif</a></span>
    @empty
     <span>Đang cập nhật khu vực</span>
    @endforelse
   </div></div></div>
  </div>
 </div>
</section>

@if ($tour)
<section class="tour" id="foodtour">
 <div class="wrap">
  <div class="section-head"><div><div class="kicker">A little food journey</div><h2>{{ $tour->title }}</h2></div><p>{{ $tour->description ?: site('tour_text') }}</p></div>
  <div class="tour-grid">
   @foreach ($tour->stops->take(3) as $stop)
    <div class="tour-card"><div class="tour-num">{{ sprintf('%02d', $loop->iteration) }}</div><h3>{{ $stop->title }}</h3><p>{{ $stop->description }}</p><small>{{ $stop->time_text }}</small></div>
   @endforeach
  </div>
  <div class="section-more"><a class="outline" href="{{ route('tour', $tour->slug) }}">Xem chi tiết lịch trình →</a></div>
 </div>
</section>
@endif

@if ($specialties->isNotEmpty())
<section id="dac-san" style="padding-bottom:0">
 <div class="wrap">
  <div class="section-head"><div><div class="kicker">Gifts from Hue</div><h2>Đặc sản Huế</h2></div><p>{{ site('specialty_text') }}</p></div>
  <div class="cards">
   @foreach ($specialties as $food)
    @include('front_end.block.food_card')
   @endforeach
  </div>
  <div class="section-more"><a class="outline" href="{{ route('specialties') }}">Xem tất cả đặc sản →</a></div>
 </div>
</section>
@endif

<section id="doi-tac">
 <div class="wrap">
  <div class="partner">
   <div><div class="eyebrow">Grow together</div><h2>{{ site('partner_title') }}</h2><p>{{ site('partner_text') }}</p><a class="primary" href="{{ route('partner') }}">Đăng ký hợp tác ↗</a></div>
   @include('front_end.block.partner_box')
  </div>
 </div>
</section>
@endsection

@section('scripts')
<script>
// Lọc nhanh các món đang hiện; bấm Tìm kiếm thì tìm trong toàn bộ món
const cards = [...document.querySelectorAll('#foodCards .food-card')], chips = [...document.querySelectorAll('.chip')];
const search = document.getElementById('search'), empty = document.getElementById('empty');
let category = 'all';
function filterCards() {
    const q = search.value.trim().toLowerCase();
    let shown = 0;
    cards.forEach(card => {
        const ok = (category === 'all' || card.dataset.category === category) && (!q || card.textContent.toLowerCase().includes(q));
        card.style.display = ok ? '' : 'none';
        if (ok) shown++;
    });
    empty.classList.toggle('show', !shown);
}
chips.forEach(chip => chip.addEventListener('click', () => {
    chips.forEach(x => x.classList.remove('active'));
    chip.classList.add('active');
    category = chip.dataset.filter;
    filterCards();
}));
search.addEventListener('input', filterCards);
</script>
@endsection
