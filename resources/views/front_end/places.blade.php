@extends('front_end._index')
@section('title', 'Tìm quán ăn')
@section('content')
@include('front_end.block.page_hero', ['title' => $near ? 'Quán ăn quanh bạn' : 'Tìm quán ăn', 'eyebrow' => 'Find your flavor', 'text' => site('map_text')])
<div class="wrap page">
 @include('front_end.block.list_filter', ['route' => 'places', 'placeholder' => 'Tên quán, món ăn hoặc tên đường', 'keep' => ['khu-vuc', 'gan']])
 <div class="nearby">@include('front_end.block.nearby_button', ['class' => 'outline'])@if ($near)<a class="stop-link" href="{{ route('places', request()->except(['gan', 'page'])) }}">Bỏ xếp theo khoảng cách</a>@endif</div>
 <div class="filters">
  <a class="chip {{ request('khu-vuc') ? '' : 'active' }}" href="{{ route('places', request()->only(['q', 'diem-den', 'gan'])) }}">Tất cả</a>
  @foreach ($areas as $filter)
   <a class="chip {{ request('khu-vuc') == $filter->id ? 'active' : '' }}" href="{{ route('places', request()->only(['q', 'diem-den', 'gan']) + ['khu-vuc' => $filter->id]) }}">{{ $filter->title }}</a>
  @endforeach
 </div>
 <div class="cards">
  @forelse ($places as $place)
   @include('front_end.block.place_card')
  @empty
   <div class="empty show">Chưa tìm thấy kết quả phù hợp. Bạn thử từ khóa khác nhé!</div>
  @endforelse
 </div>
 {{ $places->links('front_end.block.pagination') }}
</div>
@endsection
