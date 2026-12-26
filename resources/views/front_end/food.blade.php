@extends('front_end._index')
@include('front_end.block.seo')
@section('content')
@include('front_end.block.page_hero', ['title' => $item->title, 'eyebrow' => $item->tag ?: $item->category->title, 'parents' => [$item->category->slug === \App\Models\FoodCategory::SPECIALTY ? ['Đặc sản Huế', route('specialties')] : ['Khám phá món ngon', route('foods')]]])
<div class="wrap page">
<div class="detail">
 <article>
  @include('front_end.block.photos')
  @if ($item->description)<p class="lead">{{ $item->description }}</p>@endif
  @if ($item->content)<div class="content">{!! $item->content !!}</div>@endif
 </article>
 <aside class="info">
  <dl>
   <dt>Giá tham khảo</dt><dd><span class="price">{{ $item->price_text }}</span></dd>
   <dt>Loại món</dt><dd><a href="{{ route('foods', ['loai' => $item->category->slug]) }}">{{ $item->category->title }}</a></dd>
   @if ($item->highlight)<dt>Đặc điểm</dt><dd>{{ $item->highlight }}</dd>@endif
   <dt>Điểm đến</dt><dd><a href="{{ route('destination', $item->destination->slug) }}">{{ $item->destination->title }}</a></dd>
  </dl>
  @if ($places->isNotEmpty())<a class="primary" href="#co-so">Xem {{ $places->count() }} cơ sở bán ↓</a>@else<a class="primary" href="{{ $item->map_url }}" target="_blank" rel="noopener">Tìm trên bản đồ ↗</a>@endif
  <a class="outline" href="{{ route('tours') }}">Xem food tour</a>
 </aside>
</div>
@if ($places->isNotEmpty())
<section id="co-so"><h2 class="sub-title">{{ $item->category->slug === \App\Models\FoodCategory::SPECIALTY ? 'Mua' : 'Ăn' }} {{ $item->title }} ở đâu?</h2><p class="lead" style="margin-top:0">{{ $places->count() }} cơ sở có bán, kèm địa chỉ, giá tham khảo và chỉ đường.</p><div class="cards">
 @foreach ($places as $place)
  @include('front_end.block.place_card')
 @endforeach
</div></section>
@include('front_end.block.reviews')
@endif
@if ($related->isNotEmpty())
<section><h2 class="sub-title">Món khác nên thử</h2><div class="cards">
 @foreach ($related as $food)
  @include('front_end.block.food_card')
 @endforeach
</div></section>
@endif
</div>
@endsection
