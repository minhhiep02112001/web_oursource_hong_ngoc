{{-- Thẻ quán ăn. Lấy quán bằng Place::forCard(). Quán chưa có ảnh thì mượn ảnh món quán bán và ghi rõ --}}
@php $photo = $place->thumbnail ? $place : ($place->foods->first() ?? $place); @endphp
<div class="food-card place-card">
 @include('front_end.block.thumb', ['item' => $photo, 'tag' => $photo === $place ? ($place->area->title ?? null) : 'Ảnh món: ' . $photo->title])
 <div class="food-body">
  <h3><a class="card-link" href="{{ route('place', $place->slug) }}">{{ $place->title }}</a></h3>
  <ul class="place-info">
   <li>📍 {{ $place->address }}@if (isset($place->distance)) <b>· cách khoảng {{ $place->distance < 1 ? max(50, round($place->distance * 1000, -1)) . ' m' : number_format($place->distance, 1, ',', '.') . ' km' }}</b>@endif</li>
   <li>🕒 {{ $place->open_hours ?: 'Giờ mở cửa đang cập nhật' }}</li>
   <li>💰 {{ $place->price_text }}</li>
  </ul>
  <div class="food-meta"><a class="direction" style="color:inherit" href="{{ route('place', $place->slug) }}#danh-gia">{{ $place->review_text }}</a><a class="direction" href="{{ $place->direction_url }}" target="_blank" rel="noopener">Chỉ đường ↗</a></div>
 </div>
</div>
