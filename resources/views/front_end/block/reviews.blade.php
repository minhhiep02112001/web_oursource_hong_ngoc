{{-- Đánh giá: reviews (lấy dư 1), moreUrl, places = các cơ sở khách chọn được. Nút Xem thêm xử lý ở _index --}}
<section id="danh-gia"><h2 class="sub-title">Đánh giá của khách hàng</h2>
<div class="reviews">
 <div>
  <div class="review-list">@include('front_end.block.review_items', ['reviews' => $reviews->take(5), 'showPlace' => $places->count() > 1])</div>
  @if ($reviews->isEmpty())<p class="lead" style="margin-top:0">Chưa có đánh giá. Bạn đã ăn ở đây? Hãy là người đầu tiên chia sẻ.</p>@endif
  @if ($reviews->count() > 5)<button type="button" class="outline" data-more="{{ $moreUrl }}">Xem thêm đánh giá</button>@endif
 </div>
 <div>
  @if (session('success'))<div class="notice" role="status">{{ session('success') }}</div>@endif
  <form class="form" method="post" action="{{ route('review.store') }}">
   @csrf
   @if ($places->count() > 1)
   <label class="full">Bạn đã ăn ở cơ sở nào? *<select name="place_id" required><option value="">Chọn cơ sở</option>@foreach ($places as $option)<option value="{{ $option->id }}" @selected(old('place_id') == $option->id)>{{ $option->title }}</option>@endforeach</select>@error('place_id')<span class="error">{{ $message }}</span>@enderror</label>
   @else
   <input type="hidden" name="place_id" value="{{ $places->first()->id }}">
   @endif
   <label class="full">Tên của bạn *<input name="name" value="{{ old('name') }}" maxlength="100" required>@error('name')<span class="error">{{ $message }}</span>@enderror</label>
   <label class="full">Đánh giá *<textarea name="content" rows="4" maxlength="1000" required placeholder="Món ăn, giá cả, cách phục vụ...">{{ old('content') }}</textarea>@error('content')<span class="error">{{ $message }}</span>@enderror</label>
   <input class="trap" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
   <div class="full"><button class="primary">Gửi đánh giá</button></div>
  </form>
 </div>
</div></section>
