@section('title', $item->meta_title ?: $item->title)
@section('description', $item->meta_description ?: $item->description)
@if ($item->thumbnail)
@section('image', imageUrl($item->thumbnail, 1200, 630))
@endif
