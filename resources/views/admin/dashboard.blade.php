@extends('admin._index')
@section('content')
    <section class="content-header"><h1>Tổng quan</h1></section>
    <section class="content">
        <div class="row">
            @foreach ($boxes as [$label, $count, $route, $color, $icon])
                <div class="col-lg-2 col-md-4 col-xs-6">
                    <div class="small-box {{ $color }}">
                        <div class="inner"><h3>{{ $count }}</h3><p>{{ $label }}</p></div>
                        <div class="icon"><i class="ion {{ $icon }}"></i></div>
                        <a href="{{ route($route) }}" class="small-box-footer">Xem <i class="fa fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="box">
                    <div class="box-header with-border"><h3 class="box-title">Món được xem nhiều</h3></div>
                    <table class="table">
                        @forelse ($topFoods as $food)
                            <tr><td>{{ $food->title }}</td><td class="text-right">{{ $food->viewed }} lượt xem</td></tr>
                        @empty
                            <tr><td>Chưa có món ăn.</td></tr>
                        @endforelse
                    </table>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box">
                    <div class="box-header with-border"><h3 class="box-title">Đăng ký hợp tác gần đây</h3></div>
                    <table class="table">
                        @forelse ($newRequests as $item)
                            <tr><td>{{ $item->shop_name }}</td><td>{{ $item->phone }}</td><td class="text-right">{{ format_date($item->created_at) }}</td></tr>
                        @empty
                            <tr><td>Chưa có đăng ký.</td></tr>
                        @endforelse
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection
