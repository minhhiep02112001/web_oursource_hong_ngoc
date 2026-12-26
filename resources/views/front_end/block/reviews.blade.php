<section id="danh-gia"><h2 class="sub-title">Đánh giá của khách hàng</h2>
<div class="reviews">
 <div>
  @if ($item->reviews_count)<p class="lead" style="margin-top:0"><b class="stars">{{ $item->rating_text }}</b></p>@endif
  @forelse ($reviews as $review)
   <article class="review"><b>{{ $review->name }}</b> <span class="stars" aria-label="{{ $review->rating }} trên 5 sao">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span><small>{{ format_date($review->created_at, 'd/m/Y') }}</small><p>{{ $review->content }}</p></article>
  @empty
   <p class="lead" style="margin-top:0">Chưa có đánh giá. Bạn đã ăn ở đây? Hãy là người đầu tiên chia sẻ.</p>
  @endforelse
  {{ $reviews->fragment('danh-gia')->links('front_end.block.pagination') }}
 </div>
 <div>
  @if (session('success'))<div class="notice" role="status">{{ session('success') }}</div>@endif
  <form class="form" method="post" action="{{ route('review.store', $item->slug) }}">
   @csrf
   <fieldset class="full rate"><legend>Bạn chấm mấy sao? *</legend>
    {{-- Xếp ngược để CSS tô được các sao phía trước --}}
    <div class="rate-stars">@for ($star = 5; $star >= 1; $star--)<input type="radio" name="rating" id="rate{{ $star }}" value="{{ $star }}" @checked(old('rating') == $star) required><label for="rate{{ $star }}" title="{{ $star }} sao"><span>★</span><i>{{ $star }} sao</i></label>@endfor</div>
    @error('rating')<span class="error">{{ $message }}</span>@enderror
   </fieldset>
   <label class="full">Tên của bạn *<input name="name" value="{{ old('name') }}" maxlength="100" required>@error('name')<span class="error">{{ $message }}</span>@enderror</label>
   <label class="full">Cảm nhận *<textarea name="content" rows="4" minlength="10" maxlength="1000" required placeholder="Món ăn, giá cả, cách phục vụ...">{{ old('content') }}</textarea>@error('content')<span class="error">{{ $message }}</span>@enderror</label>
   <input class="trap" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
   <div class="full"><button class="primary">Gửi đánh giá</button></div>
  </form>
 </div>
</div></section>
