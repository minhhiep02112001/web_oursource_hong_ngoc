@if ($item->thumbnail)<img class="detail-photo" src="{{ imageUrl($item->thumbnail, 1200, 675) }}" alt="{{ $item->title }}">@endif
@if (!empty($item->images))
<div class="gallery">
 @foreach ($item->images as $image)
  <a href="{{ imageUrl($image) }}" target="_blank" rel="noopener"><img src="{{ imageUrl($image, 400, 300) }}" alt="{{ $item->title }} – ảnh {{ $loop->iteration }}" loading="lazy"></a>
 @endforeach
</div>
@endif
