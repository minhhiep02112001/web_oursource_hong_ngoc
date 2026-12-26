<a class="food-card" href="{{ route('tour', $tour->slug) }}">
 @include('front_end.block.thumb', ['item' => $tour, 'tag' => $tour->duration])
 <div class="food-body"><h3>{{ $tour->title }}</h3><p>{{ $tour->description }}</p><div class="food-meta"><span>📍 {{ $tour->destination->title }}</span><span class="price">{{ $tour->stops_count }} chặng</span></div></div>
</a>
