@extends('front_end._index')
@include('front_end.block.seo')
@section('content')
@include('front_end.block.page_hero', ['title' => $item->title, 'eyebrow' => 'Điểm tham quan', 'parents' => [['Điểm đến', route('destinations')], [$item->destination->title, route('destination', $item->destination->slug)]]])
<div class="wrap page">
<div class="detail">
 <article>
  @include('front_end.block.photos')
  @if ($item->description)<p class="lead">{{ $item->description }}</p>@endif
  @if ($item->content)<div class="content">{!! $item->content !!}</div>@endif
 </article>
 <aside class="info">
  <dl>
   @if ($item->address)<dt>Địa chỉ</dt><dd>{{ $item->address }}</dd>@endif
   @if ($item->open_hours)<dt>Giờ mở cửa</dt><dd>{{ $item->open_hours }}</dd>@endif
   @if ($item->ticket_price)<dt>Giá vé</dt><dd>{{ $item->ticket_price }}</dd>@endif
   <dt>Điểm đến</dt><dd><a href="{{ route('destination', $item->destination->slug) }}">{{ $item->destination->title }}</a></dd>
  </dl>
  <a class="primary" href="{{ $item->map_url }}" target="_blank" rel="noopener">Chỉ đường ↗</a>
 </aside>
</div>
@if ($related->isNotEmpty())
<section><h2 class="sub-title">Điểm tham quan khác</h2><div class="cards">
 @foreach ($related as $attraction)
  @include('front_end.block.attraction_card')
 @endforeach
</div></section>
@endif
@if ($foods->isNotEmpty())
<section><h2 class="sub-title">Đến đây ăn gì?</h2><div class="cards">
 @foreach ($foods as $food)
  @include('front_end.block.food_card')
 @endforeach
</div></section>
@endif
</div>
@endsection
