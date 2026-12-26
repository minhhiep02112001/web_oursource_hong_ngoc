<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Place;
use App\Models\Review;
use Illuminate\Http\Request;

// Đánh giá khách gửi từ trang quán ăn. Quản trị chỉ duyệt, ẩn hoặc xoá, không sửa lời của khách.
class ReviewController extends Controller
{
    public function index()
    {
        return view('admin.review.index', ['places' => Place::orderBy('title')->get(['id', 'title'])]);
    }

    public function ajax_load_data(Request $request)
    {
        return $this->dataTable($request, Review::with('place:id,title'), ['name', 'content'], ['place_id', 'rating', 'is_status'], function ($item) {
            return [
                'id' => $item->id,
                'place' => e($item->place->title ?? ''),
                'name' => e($item->name),
                'rating' => str_repeat('★', $item->rating) . str_repeat('☆', 5 - $item->rating),
                'content' => e(\Str::limit($item->content, 120)),
                'status_text' => Review::STATUS[$item->is_status] ?? '',
                'is_status' => $item->is_status,
                'created_at' => format_date($item->created_at),
            ];
        });
    }

    public function show($id)
    {
        $item = Review::with('place:id,title')->find($id);
        if (empty($item)) return $this->responsiveError('Đánh giá không tồn tại', 404);
        return response()->json(['status' => 'success', 'data_info' => $item->toArray() + ['place_title' => $item->place->title ?? '']]);
    }

    public function update(Request $request, $id)
    {
        $item = Review::find($id);
        if (empty($item)) return $this->responsiveError('Đánh giá không tồn tại', 404);

        $item->update($request->validate(['is_status' => 'required|in:' . implode(',', array_keys(Review::STATUS))]));
        return $this->responsiveSuccess('Cập nhật đánh giá thành công');
    }

    public function destroy($id)
    {
        $item = Review::find($id);
        if (empty($item)) return $this->responsiveError('Đánh giá không tồn tại', 404);
        $item->delete();
        return $this->responsiveSuccess('Xóa đánh giá thành công');
    }
}
