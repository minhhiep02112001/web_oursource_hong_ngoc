@extends('front_end._index')
@section('title', 'Bản đồ ẩm thực')
@section('css')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endsection
@section('content')
@include('front_end.block.page_hero', ['title' => 'Bản đồ ẩm thực', 'eyebrow' => 'Find your flavor', 'text' => site('map_text')])
<div class="wrap page">
 <div class="filters" style="margin-top:0">
  <button type="button" class="chip active" data-type="place">Quán ăn</button>
  <button type="button" class="chip" data-type="attraction">Điểm tham quan</button>
  <button type="button" class="chip" data-type="all">Tất cả</button>
 </div>
 <div class="nearby" style="margin-top:0">@include('front_end.block.nearby_button', ['class' => 'outline'])</div>
 <div id="map"></div>
 <p class="map-hint">Điểm trên bản đồ có thể lệch vài số nhà. Bấm "Chỉ đường" để mở đúng địa chỉ trên Google Maps.</p>
 <div class="map-list" id="mapList"></div>
 <div class="empty" id="empty">Chưa có địa điểm nào trên bản đồ.</div>
</div>
@endsection
@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const points = @json($points), list = document.getElementById('mapList');
const hasMap = typeof L !== 'undefined'; // không tải được thư viện bản đồ thì vẫn còn danh sách
let map, group;
if (hasMap) {
    map = L.map('map', { scrollWheelZoom: false }).setView([16.4637, 107.5909], 13);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(map);
    group = L.featureGroup().addTo(map);
} else {
    document.getElementById('map').hidden = true;
}
function el(tag, text, attrs = {}) { const e = document.createElement(tag); e.textContent = text || ''; return Object.assign(e, attrs); }

function render(type) {
    const shown = points.filter(p => type === 'all' || p.type === type);
    list.replaceChildren();
    if (hasMap) group.clearLayers();
    shown.forEach(p => {
        const item = el('button', '', { type: 'button', className: 'map-item' });
        item.append(el('strong', p.title), el('span', p.label + (p.address ? ' · ' + p.address : '')), ...p.info.map(text => el('span', text)));
        list.append(item);
        if (!hasMap) { item.onclick = () => location.href = p.url; return; }

        const popup = el('div');
        popup.append(el('strong', p.title), el('div', p.address), ...p.info.map(text => el('div', text)), el('a', 'Xem chi tiết', { href: p.url }), ' · ', el('a', 'Chỉ đường ↗', { href: p.map, target: '_blank', rel: 'noopener' }));
        const marker = L.circleMarker([p.lat, p.lng], { radius: 10, color: '#fff', weight: 3, fillOpacity: 1, fillColor: p.type === 'place' ? '#d97745' : '#173f35' }).bindPopup(popup).addTo(group);
        item.onclick = () => { map.setView([p.lat, p.lng], 16); marker.openPopup(); document.getElementById('map').scrollIntoView({ behavior: 'smooth', block: 'center' }); };
    });
    if (hasMap && shown.length) map.fitBounds(group.getBounds(), { padding: [50, 50], maxZoom: 15 });
    document.getElementById('empty').classList.toggle('show', !shown.length);
}
document.querySelectorAll('.chip').forEach(chip => chip.addEventListener('click', () => {
    document.querySelectorAll('.chip').forEach(x => x.classList.remove('active'));
    chip.classList.add('active');
    render(chip.dataset.type);
}));
render('place');
</script>
@endsection
