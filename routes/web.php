<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Trang quản trị
|--------------------------------------------------------------------------
*/
Route::get('admin/login', [Admin\AuthController::class, 'login'])->name('admin.login');
Route::post('admin/login', [Admin\AuthController::class, 'login'])->middleware('throttle:10,1');

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth.admin']], function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('destination', Admin\DestinationController::class)->except(['create', 'edit']);
    Route::resource('area', Admin\AreaController::class)->except(['create', 'edit']);
    Route::resource('attraction', Admin\AttractionController::class)->except(['create', 'edit']);
    Route::resource('food-category', Admin\FoodCategoryController::class)->except(['create', 'edit']);
    Route::resource('food', Admin\FoodController::class)->except(['create', 'edit']);
    Route::resource('place', Admin\PlaceController::class)->except(['create', 'edit']);
    Route::resource('tour', Admin\TourController::class)->except(['create', 'edit']);
    Route::resource('review', Admin\ReviewController::class)->only(['index', 'show', 'update', 'destroy']);
    Route::resource('partner-request', Admin\PartnerRequestController::class)->only(['index', 'show', 'update', 'destroy']);

    // Dữ liệu cho bảng danh sách
    Route::group(['prefix' => 'ajax'], function () {
        Route::get('destination', [Admin\DestinationController::class, 'ajax_load_data']);
        Route::get('area', [Admin\AreaController::class, 'ajax_load_data']);
        Route::get('attraction', [Admin\AttractionController::class, 'ajax_load_data']);
        Route::get('food-category', [Admin\FoodCategoryController::class, 'ajax_load_data']);
        Route::get('food', [Admin\FoodController::class, 'ajax_load_data']);
        Route::get('place', [Admin\PlaceController::class, 'ajax_load_data']);
        Route::get('tour', [Admin\TourController::class, 'ajax_load_data']);
        Route::get('review', [Admin\ReviewController::class, 'ajax_load_data']);
        Route::get('partner-request', [Admin\PartnerRequestController::class, 'ajax_load_data']);
    });

    Route::post('upload-file', [Admin\UploadFileController::class, 'upload'])->name('upload.file');
    Route::match(['get', 'post'], 'setting', [Admin\SettingController::class, 'setting'])->name('setting');
    Route::match(['get', 'post'], 'profile', [Admin\AuthController::class, 'profile'])->name('profile');
    Route::get('clear-cache', function () {
        Cache::flush();
        return redirect()->back()->with('notification_success', 'Đã xoá cache');
    })->name('clear.cache');
    Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Trang người dùng
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('mon-ngon', [HomeController::class, 'foods'])->name('foods');
Route::get('mon-ngon/{slug}', [HomeController::class, 'food'])->name('food');
Route::get('quan-an', [HomeController::class, 'places'])->name('places');
Route::get('quan-an/{slug}', [HomeController::class, 'place'])->name('place');
Route::get('danh-gia', [HomeController::class, 'reviews'])->name('reviews');
Route::post('danh-gia', [HomeController::class, 'reviewStore'])->name('review.store')->middleware('throttle:10,1');
Route::get('dac-san-hue', [HomeController::class, 'specialties'])->name('specialties');
Route::get('gioi-thieu', [HomeController::class, 'about'])->name('about');
Route::get('diem-den', [HomeController::class, 'destinations'])->name('destinations');
Route::get('diem-den/{slug}', [HomeController::class, 'destination'])->name('destination');
Route::get('tham-quan/{slug}', [HomeController::class, 'attraction'])->name('attraction');
Route::get('food-tour', [HomeController::class, 'tours'])->name('tours');
Route::get('food-tour/{slug}', [HomeController::class, 'tour'])->name('tour');
Route::get('ban-do', [HomeController::class, 'map'])->name('map');
Route::get('hop-tac', [HomeController::class, 'partner'])->name('partner');
Route::post('hop-tac', [HomeController::class, 'partnerStore'])->name('partner.store')->middleware('throttle:10,1');
Route::get('sitemap.xml', [HomeController::class, 'sitemap'])->name('sitemap');
