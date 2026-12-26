@php
    $css = 'assets/css/foodmap.css';
    $metaTitle = trim($__env->yieldContent('title'));
    $metaDescription = trim($__env->yieldContent('description')) ?: e(site('meta_description'));
    $metaImage = trim($__env->yieldContent('image')) ?: e(imageUrl(site('hero_image'), 1200, 630));
    $metaTitle = $metaTitle ? $metaTitle . ' | ' . e(site('brand')) : e(site('meta_title'));
    $menu = ['home' => 'Trang chủ', 'map' => 'Bản đồ ẩm thực', 'foods' => 'Khám phá món ngon', 'tours' => 'Lịch trình Food Tour', 'specialties' => 'Đặc sản Huế', 'about' => 'Giới thiệu dự án', 'partner' => 'Hợp tác quảng bá'];
@endphp
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#173f35">
<title>{!! $metaTitle !!}</title>
<meta name="description" content="{!! $metaDescription !!}">
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:title" content="{!! $metaTitle !!}">
<meta property="og:description" content="{!! $metaDescription !!}">
<meta property="og:image" content="{!! $metaImage !!}">
<meta property="og:url" content="{{ url()->current() }}">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Gelasio:ital,wght@0,400..700;1,400..700&display=swap">
<link rel="stylesheet" href="{{ asset($css) }}?v={{ filemtime(public_path($css)) }}">
@yield('css')
</head>
<body>
<header>
 <div class="wrap nav">
  <a class="brand" href="{{ route('home') }}"><span class="brandmark">✦</span><span>{{ site('brand') }}<small>{{ site('slogan') }}</small></span></a>
  <nav class="links" id="menu">
   @foreach ($menu as $name => $label)
    <a href="{{ route($name) }}" class="{{ request()->routeIs($name, Str::singular($name)) ? 'active' : '' }}">{{ $label }}</a>
   @endforeach
  </nav>
  <a class="navbtn" href="{{ route('places') }}">Tìm quán ↗</a>
  <button class="menu" id="menuBtn" aria-label="Mở menu" aria-expanded="false" aria-controls="menu">☰</button>
 </div>
</header>

<main id="home">
@yield('content')
</main>

<footer><div class="wrap">
 <div class="foot">
  <div><a class="brand" href="{{ route('home') }}" style="color:white"><span class="brandmark" style="background:var(--lime);color:var(--green)">✦</span><span>{{ site('brand') }}<small style="color:#aabbb0">{{ site('slogan') }}</small></span></a><p>{{ site('footer_text') }}</p></div>
  <div><b>Khám phá</b><p>@foreach ($menu as $name => $label)<a href="{{ route($name) }}">{{ $label }}</a><br>@endforeach<a href="{{ route('places') }}">Tìm quán ăn</a><br><a href="{{ route('destinations') }}">Du lịch Huế</a></p></div>
  <div><b>Liên hệ</b><p>
   @if (site('email'))Email: <a href="mailto:{{ site('email') }}">{{ site('email') }}</a><br>@endif
   @if (site('phone'))Điện thoại: <a href="tel:{{ preg_replace('/[^0-9+]/', '', site('phone')) }}">{{ site('phone') }}</a><br>@endif
   {{ site('address') }}</p></div>
 </div>
 <div class="copyright">{{ site('copyright') }}</div>
</div></footer>

<script>
const menuBtn = document.getElementById('menuBtn');
menuBtn.addEventListener('click', () => {
    const open = document.getElementById('menu').classList.toggle('open');
    menuBtn.setAttribute('aria-expanded', open);
});

// Nút "Tìm quán quanh bạn": xin vị trí rồi mở danh sách quán, gần nhất lên trước
document.querySelectorAll('[data-nearby]').forEach(button => button.addEventListener('click', () => {
    const note = button.parentElement.querySelector('.nearby-note'), label = button.textContent;
    const fail = text => { note.textContent = text; button.disabled = false; button.textContent = label; };
    note.textContent = '';
    if (!navigator.geolocation || !window.isSecureContext) return fail('Trình duyệt không cho lấy vị trí. Bạn hãy tìm theo tên quán hoặc tên đường.');
    button.disabled = true;
    button.textContent = 'Đang lấy vị trí...';
    navigator.geolocation.getCurrentPosition(
        p => location.href = button.dataset.nearby + '?gan=' + p.coords.latitude.toFixed(4) + ',' + p.coords.longitude.toFixed(4),
        e => fail(e.code === 1 ? 'Bạn chưa cho phép lấy vị trí. Hãy bật quyền vị trí hoặc tìm theo tên đường.' : 'Chưa lấy được vị trí, bạn thử lại nhé.'),
        { timeout: 10000, maximumAge: 300000 }
    );
}));
// Nút "Xem thêm đánh giá": tải 5 đánh giá cũ hơn đánh giá cuối đang hiện
document.querySelectorAll('[data-more]').forEach(button => button.addEventListener('click', async () => {
    const list = button.parentElement.querySelector('.review-list'), url = new URL(button.dataset.more);
    url.searchParams.set('truoc', list.lastElementChild.dataset.id);
    button.disabled = true;
    try {
        const response = await fetch(url, { headers: { Accept: 'application/json' } });
        if (!response.ok) throw new Error(response.status);
        const data = await response.json();
        list.insertAdjacentHTML('beforeend', data.html);
        button.hidden = !data.more;
        button.textContent = 'Xem thêm đánh giá';
    } catch (e) {
        button.textContent = 'Chưa tải được, bấm để thử lại';
    }
    button.disabled = false;
}));
// Bấm Quay lại từ trang kết quả thì nút phải dùng lại được
window.addEventListener('pageshow', e => { if (e.persisted) location.reload(); });
</script>
@yield('scripts')
</body>
</html>
