<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FoodCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class FoodCategoryController extends Controller
{
    public function index()
    {
        return view('admin.food-category.index');
    }

    // Dữ liệu cho bảng danh sách
    public function ajax_load_data(Request $request)
    {
        $query = FoodCategory::query()->withCount('foods');

        return $this->dataTable($request, $query, ['title'], ['is_status'], function ($item) {
            return [
                'id' => $item->id,
                'title' => e($item->title),
                'foods_count' => $item->foods_count,
                'position' => $item->position,
                'is_status' => $item->is_status,
            ];
        });
    }

    // Dữ liệu đổ vào form sửa
    public function show($id)
    {
        $item = FoodCategory::find($id);
        if (empty($item)) return $this->responsiveError('Loại món không tồn tại', 404);

        return response()->json(['status' => 'success', 'data_info' => $item]);
    }

    public function store(Request $request)
    {
        $input = $this->validateData($request);
        try {
            DB::beginTransaction();
            FoodCategory::create($input);
            DB::commit();
            return $this->responsiveSuccess('Thêm loại món thành công');
        } catch (\Exception $ex) {
            DB::rollBack();
            report($ex);
            return $this->responsiveError('Không lưu được dữ liệu, vui lòng thử lại');
        }
    }

    public function update(Request $request, $id)
    {
        $item = FoodCategory::find($id);
        if (empty($item)) return $this->responsiveError('Loại món không tồn tại', 404);

        $input = $this->validateData($request, $id);
        // Trang Đặc sản Huế tìm loại này theo đường dẫn, nên đường dẫn phải giữ nguyên
        if ($item->slug === FoodCategory::SPECIALTY) unset($input['slug']);
        try {
            DB::beginTransaction();
            $item->update($input);
            DB::commit();
            return $this->responsiveSuccess('Sửa loại món thành công');
        } catch (\Exception $ex) {
            DB::rollBack();
            report($ex);
            return $this->responsiveError('Không lưu được dữ liệu, vui lòng thử lại');
        }
    }

    public function destroy($id)
    {
        $item = FoodCategory::find($id);
        if (empty($item)) return $this->responsiveError('Loại món không tồn tại', 404);

        if ($item->slug === FoodCategory::SPECIALTY) return $this->responsiveSuccess('Loại này dùng cho trang Đặc sản Huế nên không xoá được', 'warning');
        if ($item->foods()->exists()) return $this->responsiveSuccess('Loại món này đang có món ăn, hãy chuyển hoặc xoá món ăn trước', 'warning');

        $item->delete();
        return $this->responsiveSuccess('Xóa loại món thành công');
    }

    private function validateData(Request $request, $id = null)
    {
        $this->fillSlug($request, FoodCategory::class, $id);
        // Nút đổi trạng thái ở danh sách chỉ gửi một ô, nên khi sửa chỉ kiểm tra ô được gửi lên
        $required = $id ? 'sometimes|required' : 'required';

        $input = $request->validate([
            'title' => "$required|string|max:255",
            'slug' => [$id ? 'sometimes' : 'nullable', 'string', 'max:255', Rule::unique('st_food_categories', 'slug')->ignore($id)],
            'position' => 'nullable|integer|min:0|max:1000000',
            'is_status' => 'nullable|in:0,1',
        ], [], [
            'title' => 'tiêu đề',
            'slug' => 'đường dẫn',
            'position' => 'thứ tự',
        ]);
        // Cột không cho phép rỗng
        foreach (['position' => 0, 'is_status' => 1] as $field => $default) {
            if (array_key_exists($field, $input) && $input[$field] === null) $input[$field] = $default;
        }

        return $input;
    }
}
