@extends('front_end._index')
@section('title', 'Lịch trình Food Tour')
@section('content')
@include('front_end.block.page_hero', ['title' => 'Lịch trình Food Tour', 'eyebrow' => 'A little food journey', 'text' => site('tour_text')])
<div class="wrap page">
 <div class="cards">
  @forelse ($tours as $tour)
   @include('front_end.block.tour_card')
  @empty
   <div class="empty show">Nội dung đang được cập nhật.</div>
  @endforelse
 </div>
 {{ $tours->links('front_end.block.pagination') }}
</div>
@endsection
