<a class="food-card" href="{{ route('food', $food->slug) }}" data-category="{{ $food->category_id }}">
 @include('front_end.block.thumb', ['item' => $food, 'tag' => $food->tag ?: $food->category->title])
 <div class="food-body"><h3>{{ $food->title }}</h3><p>{{ $food->description }}</p><div class="food-meta"><span>{{ $food->highlight ?: '📍 ' . $food->destination->title }}</span><span class="price">{{ $food->price_text }}</span></div></div>
</a>
