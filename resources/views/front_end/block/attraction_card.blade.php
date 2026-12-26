<a class="food-card" href="{{ route('attraction', $attraction->slug) }}">
 @include('front_end.block.thumb', ['item' => $attraction, 'tag' => 'Điểm tham quan'])
 <div class="food-body"><h3>{{ $attraction->title }}</h3><p>{{ $attraction->description }}</p><div class="food-meta"><span>📍 {{ $attraction->address ?: 'Đang cập nhật' }}</span><span class="price">Xem →</span></div></div>
</a>
