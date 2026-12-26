@extends('front_end._index')
@include('front_end.block.seo')
@section('content')
@include('front_end.block.page_hero', ['title' => $item->title, 'eyebrow' => $item->destination->title, 'parents' => [['Lịch trình Food Tour', route('tours')]]])
<div class="wrap page">
<div class="detail">
 <article>
  @include('front_end.block.photos')
  @if ($item->description)<p class="lead">{{ $item->description }}</p>@endif
  @if ($item->content)<div class="content">{!! $item->content !!}</div>@endif
  <section><h2 class="sub-title">Lịch trình</h2>
  <div class="timeline">
   @forelse ($item->stops as $stop)
    <div class="tour-card"><div class="tour-num">{{ sprintf('%02d', $loop->iteration) }}</div><div><small>{{ $stop->time_text }}</small><h3>{{ $stop->title }}</h3><p style="white-space:pre-line">{{ $stop->description }}</p>
     @if ($stop->place)<a class="stop-link" href="{{ route('place', $stop->place->slug) }}">📍 {{ $stop->place->title }}</a>@endif
    </div></div>
   @empty
    <p>Lịch trình đang được cập nhật.</p>
   @endforelse
  </div></section>
 </article>
 <aside class="info">
  <dl>
   @if ($item->duration)<dt>Thời lượng</dt><dd>{{ $item->duration }}</dd>@endif
   <dt>Số chặng</dt><dd>{{ $item->stops->count() }}</dd>
   <dt>Điểm đến</dt><dd><a href="{{ route('destination', $item->destination->slug) }}">{{ $item->destination->title }}</a></dd>
  </dl>
  <a class="primary" href="{{ route('map') }}">Mở bản đồ →</a>
 </aside>
</div>
</div>
@endsection
