{{-- Ảnh đầu thẻ: item, tag. Chưa có ảnh thì hiện nền thay thế --}}
@if ($item->thumbnail)
<div class="food-img" style="background-image:url('{{ imageUrl($item->thumbnail, 900, 600) }}')">
@else
<div class="food-img no-img"><span aria-hidden="true">✦</span>
@endif
@if (!empty($tag))<span class="tag">{{ $tag }}</span>@endif
</div>
