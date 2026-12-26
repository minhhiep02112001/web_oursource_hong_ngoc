{{-- Đầu trang con: title, text, eyebrow, parents = [[tên, link], ...] --}}
<div class="page-hero"><div class="wrap">
 <nav class="breadcrumb" aria-label="Đường dẫn"><a href="{{ route('home') }}">Trang chủ</a>@foreach ($parents ?? [] as [$name, $url]) / <a href="{{ $url }}">{{ $name }}</a>@endforeach / {{ $title }}</nav>
 @if (!empty($eyebrow))<div class="eyebrow">{{ $eyebrow }}</div>@endif
 <h1>{{ $title }}</h1>
 @if (!empty($text))<p>{{ $text }}</p>@endif
</div></div>
