@extends('front_end._index')
@section('title', 'Không tìm thấy trang')
@section('content')
@include('front_end.block.page_hero', ['title' => 'Không tìm thấy trang', 'text' => 'Trang này không tồn tại hoặc đã được gỡ.'])
<div class="wrap page"><a class="outline" href="{{ route('home') }}">← Về trang chủ</a></div>
@endsection
