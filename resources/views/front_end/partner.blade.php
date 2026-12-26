@extends('front_end._index')
@section('title', 'Hợp tác quảng bá')
@section('content')
@include('front_end.block.page_hero', ['title' => 'Hợp tác quảng bá', 'eyebrow' => 'Grow together', 'text' => site('partner_text')])
<div class="wrap page partner-page">
<div class="detail">
 <div>
  @if (session('success'))<div class="notice" role="status">{{ session('success') }}</div>@endif
  <form class="form" method="post" action="{{ route('partner.store') }}">
   @csrf
   @foreach ([['shop_name', 'Tên quán *', 'text'], ['contact_name', 'Người liên hệ *', 'text'], ['phone', 'Số điện thoại *', 'tel'], ['email', 'Email', 'email']] as [$name, $label, $type])
    <label>{{ $label }}<input type="{{ $type }}" name="{{ $name }}" value="{{ old($name) }}" maxlength="255" @if (str_ends_with($label, '*')) required @endif>@error($name)<span class="error">{{ $message }}</span>@enderror</label>
   @endforeach
   <label class="full">Địa chỉ quán<input name="address" value="{{ old('address') }}" maxlength="255">@error('address')<span class="error">{{ $message }}</span>@enderror</label>
   <label class="full">Lời nhắn<textarea name="message" rows="5" maxlength="2000">{{ old('message') }}</textarea>@error('message')<span class="error">{{ $message }}</span>@enderror</label>
   <input class="trap" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
   <div class="full"><button class="primary">Gửi đăng ký</button></div>
  </form>
 </div>
 @include('front_end.block.partner_box')
</div>
</div>
@endsection
