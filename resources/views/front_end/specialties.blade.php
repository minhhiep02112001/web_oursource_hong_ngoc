@extends('front_end._index')
@section('title', 'Đặc sản Huế')
@section('description', site('specialty_text'))
@section('content')
@include('front_end.block.page_hero', ['title' => 'Đặc sản Huế', 'eyebrow' => 'Gifts from Hue', 'text' => site('specialty_text')])
<div class="wrap page">
 <div class="cards">
  @forelse ($foods as $food)
   @include('front_end.block.food_card')
  @empty
   <div class="empty show">Nội dung đang được cập nhật.</div>
  @endforelse
 </div>
 {{ $foods->links('front_end.block.pagination') }}
</div>
@endsection
