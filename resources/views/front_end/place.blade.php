@extends('front_end._index')
@include('front_end.block.seo')
@section('content')
@include('front_end.block.page_hero', ['title' => $item->title, 'eyebrow' => $item->area->title ?? $item->destination->title, 'parents' => [['Quán ăn', route('places')]]])
<div class="wrap page">
<div class="detail">
 <article>
  @include('front_end.block.photos')
  @if ($item->description)<p class="lead">{{ $item->description }}</p>@endif
  @if ($item->content)<div class="content">{!! $item->content !!}</div>@endif
 </article>
 <aside class="info">
  <dl>
   <dt>Địa chỉ</dt><dd>{{ $item->address }}</dd>
   @if ($item->phone)<dt>Điện thoại</dt><dd><a href="tel:{{ preg_replace('/[^0-9+]/', '', $item->phone) }}">{{ $item->phone }}</a></dd>@endif
   <dt>Giờ hoạt động</dt><dd>{{ $item->open_hours ?: 'Đang cập nhật' }}</dd>
   <dt>Giá tham khảo</dt><dd><span class="price">{{ $item->price_text }}</span></dd>
   <dt>Đánh giá khách hàng</dt><dd><a href="#danh-gia">{{ $item->review_text }}</a></dd>
   <dt>Điểm đến</dt><dd><a href="{{ route('destination', $item->destination->slug) }}">{{ $item->destination->title }}</a></dd>
  </dl>
  <a class="primary" href="{{ $item->direction_url }}" target="_blank" rel="noopener">Chỉ đường ↗</a>
 </aside>
</div>
@if ($foods->isNotEmpty())
<section><h2 class="sub-title">Món có tại quán</h2><div class="cards">
 @foreach ($foods as $food)
  @include('front_end.block.food_card')
 @endforeach
</div></section>
@endif
@include('front_end.block.reviews', ['places' => collect([$item])])
@if ($more->isNotEmpty())
<section><h2 class="sub-title">Món ngon khác nên thử ở {{ $item->destination->title }}</h2><div class="cards">
 @foreach ($more as $food)
  @include('front_end.block.food_card')
 @endforeach
</div></section>
@endif
</div>
@endsection
