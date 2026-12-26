<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attraction;
use App\Models\Food;
use App\Models\PartnerRequest;
use App\Models\Place;
use App\Models\Review;
use App\Models\Tour;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'boxes' => [
                ['Điểm tham quan', Attraction::count(), 'admin.attraction.index', 'bg-green', 'ion-camera'],
                ['Món ăn', Food::count(), 'admin.food.index', 'bg-yellow', 'ion-fork'],
                ['Quán ăn', Place::count(), 'admin.place.index', 'bg-red', 'ion-location'],
                ['Food tour', Tour::count(), 'admin.tour.index', 'bg-purple', 'ion-android-walk'],
                ['Đánh giá chờ duyệt', Review::where('is_status', 0)->count(), 'admin.review.index', 'bg-orange', 'ion-star'],
                ['Đăng ký mới', PartnerRequest::where('is_status', 0)->count(), 'admin.partner-request.index', 'bg-navy', 'ion-email-unread'],
            ],
            'topFoods' => Food::orderByDesc('viewed')->limit(5)->get(),
            'newRequests' => PartnerRequest::orderByDesc('id')->limit(5)->get(),
        ]);
    }
}
