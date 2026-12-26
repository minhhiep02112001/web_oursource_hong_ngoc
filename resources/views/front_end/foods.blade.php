@extends('front_end._index')
@section('title', 'Khám phá món ngon')
@section('content')
@include('front_end.block.page_hero', ['title' => 'Khám phá món ngon', 'eyebrow' => 'Taste of Hue', 'text' => site('food_text')])
<div class="wrap page">
 @include('front_end.block.list_filter', ['route' => 'foods', 'placeholder' => 'Bạn muốn ăn món gì?', 'keep' => ['loai']])
 <div class="filters">
  <a class="chip {{ request('loai') ? '' : 'active' }}" href="{{ route('foods', request()->only(['q', 'diem-den'])) }}">Tất cả</a>
  @foreach ($categories as $filter)
   <a class="chip {{ request('loai') == $filter->slug ? 'active' : '' }}" href="{{ route('foods', request()->only(['q', 'diem-den']) + ['loai' => $filter->slug]) }}">{{ $filter->title }}</a>
  @endforeach
 </div>
 <div class="cards">
  @forelse ($foods as $food)
   @include('front_end.block.food_card')
  @empty
   <div class="empty show">Chưa tìm thấy kết quả phù hợp. Bạn thử từ khóa khác nhé!</div>
  @endforelse
 </div>
 {{ $foods->links('front_end.block.pagination') }}
</div>
@endsection
