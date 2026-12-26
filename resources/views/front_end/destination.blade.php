@extends('front_end._index')
@include('front_end.block.seo')
@section('content')
@include('front_end.block.page_hero', ['title' => $item->title, 'eyebrow' => 'Điểm đến', 'text' => $item->description, 'parents' => [['Điểm đến', route('destinations')]]])
<div class="wrap page">
@include('front_end.block.photos')
@if ($item->content)<div class="content">{!! $item->content !!}</div>@endif
@if ($attractions->isNotEmpty())
<section><h2 class="sub-title">Điểm tham quan</h2><div class="cards">
 @foreach ($attractions as $attraction)
  @include('front_end.block.attraction_card')
 @endforeach
</div></section>
@endif
@if ($foods->isNotEmpty())
<section><h2 class="sub-title">Món ngon phải thử</h2><div class="cards">
 @foreach ($foods as $food)
  @include('front_end.block.food_card')
 @endforeach
</div></section>
@endif
@if ($places->isNotEmpty())
<section><h2 class="sub-title">Quán ăn gợi ý</h2><div class="cards">
 @foreach ($places as $place)
  @include('front_end.block.place_card')
 @endforeach
</div></section>
@endif
@if ($tours->isNotEmpty())
<section><h2 class="sub-title">Food tour</h2><div class="cards">
 @foreach ($tours as $tour)
  @include('front_end.block.tour_card')
 @endforeach
</div></section>
@endif
</div>
@endsection
