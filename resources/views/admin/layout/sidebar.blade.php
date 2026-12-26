<section class="sidebar">
    <!-- Sidebar user panel -->
    <div class="user-panel">
        <div class="pull-left image">
            <img src="{{ asset('/theme_admin/dist/img/admin-line.png') }}" class="img-circle" alt="User Image">
        </div>
        <div class="pull-left info">
            <p>{{ auth()->guard('admin')->user()->name }}</p>
            <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
        </div>
    </div>
    <!-- search form -->
    <form action="#" method="get" class="sidebar-form">
        <div class="input-group">
            <input type="text" name="q" class="form-control" placeholder="Search...">
            <span class="input-group-btn">
                <button type="submit" name="search" id="search-btn" class="btn btn-flat"><i class="fa fa-search"></i>
                </button>
            </span>
        </div>
    </form>
    <!-- /.search form -->
    <!-- sidebar menu: : style can be found in sidebar.less -->
    <ul class="sidebar-menu" data-widget="tree">
        <li class="header">QUẢN LÝ NỘI DUNG</li>
        <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}"><i class="fa fa-dashboard"></i> <span>Tổng quan</span></a>
        </li>
        <li class="{{ request()->routeIs('admin.destination.index') ? 'active' : '' }}">
            <a href="{{ route('admin.destination.index') }}"><i class="fa fa-map-o"></i> <span>Điểm đến</span></a>
        </li>
        <li class="{{ request()->routeIs('admin.area.index') ? 'active' : '' }}">
            <a href="{{ route('admin.area.index') }}"><i class="fa fa-map-marker"></i> <span>Khu vực</span></a>
        </li>
        <li class="{{ request()->routeIs('admin.attraction.index') ? 'active' : '' }}">
            <a href="{{ route('admin.attraction.index') }}"><i class="fa fa-camera"></i> <span>Điểm tham quan</span></a>
        </li>
        <li class="{{ request()->routeIs('admin.food-category.index') ? 'active' : '' }}">
            <a href="{{ route('admin.food-category.index') }}"><i class="fa fa-tags"></i> <span>Loại món</span></a>
        </li>
        <li class="{{ request()->routeIs('admin.food.index') ? 'active' : '' }}">
            <a href="{{ route('admin.food.index') }}"><i class="fa fa-cutlery"></i> <span>Món ăn</span></a>
        </li>
        <li class="{{ request()->routeIs('admin.place.index') ? 'active' : '' }}">
            <a href="{{ route('admin.place.index') }}"><i class="fa fa-home"></i> <span>Quán ăn</span></a>
        </li>
        <li class="{{ request()->routeIs('admin.tour.index') ? 'active' : '' }}">
            <a href="{{ route('admin.tour.index') }}"><i class="fa fa-road"></i> <span>Food tour</span></a>
        </li>
        <li class="{{ request()->routeIs('admin.review.index') ? 'active' : '' }}">
            <a href="{{ route('admin.review.index') }}"><i class="fa fa-star"></i> <span>Đánh giá</span></a>
        </li>
        <li class="{{ request()->routeIs('admin.partner-request.index') ? 'active' : '' }}">
            <a href="{{ route('admin.partner-request.index') }}"><i class="fa fa-handshake-o"></i> <span>Đăng ký hợp tác</span></a>
        </li>
        <li class="header">HỆ THỐNG</li>
        <li class="{{ request()->routeIs('admin.setting') ? 'active' : '' }}">
            <a href="{{ route('admin.setting') }}"><i class="fa fa-gears"></i> <span>Cấu hình chung</span></a>
        </li>
        <li class="{{ request()->routeIs('admin.clear.cache') ? 'active' : '' }}">
            <a href="{{ route('admin.clear.cache') }}"><i class="fa fa-refresh"></i> <span>Xoá cache</span></a>
        </li>
    </ul>
</section>
