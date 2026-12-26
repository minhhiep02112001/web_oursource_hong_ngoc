<a class="food-card" href="{{ route('destination', $destination->slug) }}">
 @include('front_end.block.thumb', ['item' => $destination, 'tag' => null])
 <div class="food-body"><h3>{{ $destination->title }}</h3><p>{{ $destination->description }}</p><div class="food-meta"><span>🍜 {{ $destination->foods_count }} món ngon</span><span class="price">Khám phá →</span></div></div>
</a>
