@extends('admin._index')
@section('content')
    <section class="content-header"><h1>Tài khoản</h1></section>
    <section class="content">
        <div class="box" style="max-width:520px">
            <form method="post" action="{{ route('admin.profile') }}" class="box-body">
                @csrf
                <div class="form-group"><label>Email</label><input class="form-control" value="{{ $user->email }}" disabled></div>
                @foreach ([['name', 'Tên', 'text'], ['current_password', 'Mật khẩu hiện tại', 'password'], ['password', 'Mật khẩu mới (bỏ trống nếu không đổi)', 'password'], ['password_confirmation', 'Nhập lại mật khẩu mới', 'password']] as [$name, $label, $type])
                    <div class="form-group @error($name) has-error @enderror">
                        <label>{{ $label }}</label>
                        <input type="{{ $type }}" name="{{ $name }}" class="form-control" value="{{ $name === 'name' ? old('name', $user->name) : '' }}">
                        @error($name)<span class="help-block">{{ $message }}</span>@enderror
                    </div>
                @endforeach
                <button class="btn btn-success">Lưu</button>
            </form>
        </div>
    </section>
@endsection
