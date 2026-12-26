<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Food;
use App\Models\FoodCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class FoodController extends Controller
{
    public function index()
    {
        return view('admin.food.index', [
            'destinations' => Destination::ordered()->get(['id', 'title']),
            'categories' => FoodCategory::ordered()->get(['id', 'title']),
        ]);
    }

    // Dữ liệu cho bảng danh sách
    public function ajax_load_data(Request $request)
    {
        $query = Food::query()->with(['destination:id,title', 'category:id,title']);

        return $this->dataTable($request, $query, ['title'], ['destination_id', 'category_id', 'is_featured', 'is_status'], function ($item) {
            return [
                'id' => $item->id,
                'thumbnail' => $item->thumbnail ? '<img src="' . e(imageUrl($item->thumbnail, 100, 70)) . '" width="100" alt="">' : '',
                'title' => e($item->title),
                'category' => e($item->category->title ?? ''),
                'destination' => e($item->destination->title ?? ''),
                'price' => $item->price_text,
                'position' => $item->position,
                'is_featured' => $item->is_featured,
                'is_status' => $item->is_status,
            ];
        });
    }

    // Dữ liệu đổ vào form sửa
    public function show($id)
    {
        $item = Food::find($id);
        if (empty($item)) return $this->responsiveError('Món ăn không tồn tại', 404);

        return response()->json(['status' => 'success', 'data_info' => $item]);
    }

    public function store(Request $request)
    {
        $input = $this->validateData($request);
        try {
            DB::beginTransaction();
            Food::create($input);
            DB::commit();
            return $this->responsiveSuccess('Thêm món ăn thành công');
        } catch (\Exception $ex) {
            DB::rollBack();
            report($ex);
            return $this->responsiveError('Không lưu được dữ liệu, vui lòng thử lại');
        }
    }

    public function update(Request $request, $id)
    {
        $item = Food::find($id);
        if (empty($item)) return $this->responsiveError('Món ăn không tồn tại', 404);

        $input = $this->validateData($request, $id);
        try {
            DB::beginTransaction();
            $item->update($input);
            DB::commit();
            return $this->responsiveSuccess('Sửa món ăn thành công');
        } catch (\Exception $ex) {
            DB::rollBack();
            report($ex);
            return $this->responsiveError('Không lưu được dữ liệu, vui lòng thử lại');
        }
    }

    public function destroy($id)
    {
        $item = Food::find($id);
        if (empty($item)) return $this->responsiveError('Món ăn không tồn tại', 404);

        $item->delete();
        return $this->responsiveSuccess('Xóa món ăn thành công');
    }

    private function validateData(Request $request, $id = null)
    {
        $this->fillSlug($request, Food::class, $id);
        // Nút đổi trạng thái ở danh sách chỉ gửi một ô, nên khi sửa chỉ kiểm tra ô được gửi lên
        $required = $id ? 'sometimes|required' : 'required';

        $input = $request->validate([
            'destination_id' => "$required|exists:st_destinations,id",
            'category_id' => "$required|exists:st_food_categories,id",
            'title' => "$required|string|max:255",
            'slug' => [$id ? 'sometimes' : 'nullable', 'string', 'max:255', Rule::unique('st_foods', 'slug')->ignore($id)],
            'description' => 'nullable|string|max:500',
            'content' => 'nullable|string',
            'thumbnail' => 'nullable|string|max:500',
            'position' => 'nullable|integer|min:0|max:1000000',
            'is_featured' => 'nullable|in:0,1',
            'is_status' => 'nullable|in:0,1',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'tag' => 'nullable|string|max:255',
            'highlight' => 'nullable|string|max:255',
            'price_min' => 'nullable|integer|min:0|max:1000000000',
            'price_max' => 'nullable|integer|max:1000000000|gte:' . (int) $request->price_min,
            'images' => 'nullable|array|max:20',
            'images.*' => 'string|max:500',
        ], [], [
            'destination_id' => 'điểm đến',
            'category_id' => 'loại món',
            'title' => 'tiêu đề',
            'slug' => 'đường dẫn',
            'description' => 'mô tả ngắn',
            'thumbnail' => 'ảnh đại diện',
            'position' => 'thứ tự',
            'price_min' => 'giá thấp nhất',
            'price_max' => 'giá cao nhất',
        ]);
        // Cột không cho phép rỗng
        foreach (['position' => 0, 'is_status' => 1, 'is_featured' => 0] as $field => $default) {
            if (array_key_exists($field, $input) && $input[$field] === null) $input[$field] = $default;
        }
        // Form đầy đủ: ảnh đã gỡ thì không được gửi lên, phải tự ghi rỗng
        if ($request->has('title')) {
            $input['thumbnail'] = $input['thumbnail'] ?? null;
            $input['images'] = array_values($input['images'] ?? []);
        }

        return $input;
    }
}
