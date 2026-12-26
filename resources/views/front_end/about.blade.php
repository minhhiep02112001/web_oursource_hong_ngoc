@extends('front_end._index')
@section('title', 'Giới thiệu dự án')
@section('description', \Str::limit(site('about_intro'), 200))
@section('content')
@include('front_end.block.page_hero', ['title' => 'Giới thiệu dự án', 'eyebrow' => 'About ' . site('brand')])
<div class="wrap page">
 <img class="detail-photo about-photo" src="{{ imageUrl(site('hero_image'), 1200, 500) }}" alt="{{ site('hero_tag') }}">
 <p class="lead" style="white-space:pre-line">{{ site('about_intro') }}</p>
 <div class="tour-grid about-grid">
  @foreach (['about_goal' => 'Mục tiêu của dự án', 'about_visitor' => 'Dành cho thực khách', 'about_partner' => 'Dành cho quán ăn'] as $field => $title)
   <div class="tour-card"><div class="tour-num">{{ sprintf('%02d', $loop->iteration) }}</div><h3>{{ $title }}</h3><p style="white-space:pre-line">{{ site($field) }}</p></div>
  @endforeach
 </div>
 <div class="section-more"><a class="outline" href="{{ route('places') }}">Tìm quán ăn →</a> <a class="outline" href="{{ route('partner') }}">Hợp tác quảng bá →</a></div>
</div>
@endsection
