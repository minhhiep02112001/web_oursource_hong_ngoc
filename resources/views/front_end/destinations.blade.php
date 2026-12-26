@extends('front_end._index')
@section('title', 'Điểm đến')
@section('content')
@include('front_end.block.page_hero', ['title' => 'Điểm đến', 'eyebrow' => 'Places to go', 'text' => 'Mỗi vùng đất có cảnh đẹp và hương vị riêng. Chọn nơi bạn muốn đến.'])
<div class="wrap page">
 <div class="cards">
  @forelse ($destinations as $destination)
   @include('front_end.block.destination_card')
  @empty
   <div class="empty show">Nội dung đang được cập nhật.</div>
  @endforelse
 </div>
 {{ $destinations->links('front_end.block.pagination') }}
</div>
@endsection
