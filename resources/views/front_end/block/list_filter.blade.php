{{-- Thanh tìm kiếm của trang danh sách: route, placeholder, destinations. Ô lọc thêm truyền qua keep --}}
<form class="toolbar" action="{{ route($route) }}">
 @foreach ($keep ?? [] as $name)
  @if (is_string(request($name)) && request($name) !== '')<input type="hidden" name="{{ $name }}" value="{{ request($name) }}">@endif
 @endforeach
 <div class="searchbar"><input name="q" type="search" value="{{ is_string(request('q')) ? request('q') : '' }}" aria-label="Từ khoá" placeholder="{{ $placeholder }}"><button>Tìm kiếm</button></div>
 @if ($destinations->count() > 1)
 <select name="diem-den" aria-label="Điểm đến" onchange="this.form.submit()">
  <option value="">Tất cả điểm đến</option>
  @foreach ($destinations as $destination)
   <option value="{{ $destination->slug }}" @selected(request('diem-den') === $destination->slug)>{{ $destination->title }}</option>
  @endforeach
 </select>
 @endif
</form>
