<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DestinationController extends Controller
{
    public function index()
    {
        return view('admin.destination.index');
    }

    // Dữ liệu cho bảng danh sách
    public function ajax_load_data(Request $request)
    {
        $query = Destination::query();

        return $this->dataTable($request, $query, ['title'], ['is_featured', 'is_status'], function ($item) {
            return [
                'id' => $item->id,
                'thumbnail' => $item->thumbnail ? '<img src="' . e(imageUrl($item->thumbnail, 100, 70)) . '" width="100" alt="">' : '',
                'title' => e($item->title),
                'position' => $item->position,
                'is_featured' => $item->is_featured,
                'is_status' => $item->is_status,
            ];
        });
    }

    // Dữ liệu đổ vào form sửa
    public function show($id)
    {
        $item = Destination::find($id);
        if (empty($item)) return $this->responsiveError('Điểm đến không tồn tại', 404);

        return response()->json(['status' => 'success', 'data_info' => $item]);
    }

    public function store(Request $request)
    {
        $input = $this->validateData($request);
        try {
            DB::beginTransaction();
            Destination::create($input);
            DB::commit();
            return $this->responsiveSuccess('Thêm điểm đến thành công');
        } catch (\Exception $ex) {
            DB::rollBack();
            report($ex);
            return $this->responsiveError('Không lưu được dữ liệu, vui lòng thử lại');
        }
    }

    public function update(Request $request, $id)
    {
        $item = Destination::find($id);
        if (empty($item)) return $this->responsiveError('Điểm đến không tồn tại', 404);

        $input = $this->validateData($request, $id);
        try {
            DB::beginTransaction();
            $item->update($input);
            DB::commit();
            return $this->responsiveSuccess('Sửa điểm đến thành công');
        } catch (\Exception $ex) {
            DB::rollBack();
            report($ex);
            return $this->responsiveError('Không lưu được dữ liệu, vui lòng thử lại');
        }
    }

    public function destroy($id)
    {
        $item = Destination::find($id);
        if (empty($item)) return $this->responsiveError('Điểm đến không tồn tại', 404);

        if ($item->foods()->exists()) return $this->responsiveSuccess('Điểm đến này đang có món ăn, hãy chuyển hoặc xoá món ăn trước', 'warning');
        if ($item->places()->exists()) return $this->responsiveSuccess('Điểm đến này đang có quán ăn, hãy chuyển hoặc xoá quán ăn trước', 'warning');
        if ($item->attractions()->exists()) return $this->responsiveSuccess('Điểm đến này đang có điểm tham quan, hãy chuyển hoặc xoá điểm tham quan trước', 'warning');
        if ($item->tours()->exists()) return $this->responsiveSuccess('Điểm đến này đang có food tour, hãy chuyển hoặc xoá food tour trước', 'warning');
        if ($item->areas()->exists()) return $this->responsiveSuccess('Điểm đến này đang có khu vực, hãy chuyển hoặc xoá khu vực trước', 'warning');

        $item->delete();
        return $this->responsiveSuccess('Xóa điểm đến thành công');
    }

    private function validateData(Request $request, $id = null)
    {
        $this->fillSlug($request, Destination::class, $id);
        // Nút đổi trạng thái ở danh sách chỉ gửi một ô, nên khi sửa chỉ kiểm tra ô được gửi lên
        $required = $id ? 'sometimes|required' : 'required';

        $input = $request->validate([
            'title' => "$required|string|max:255",
            'slug' => [$id ? 'sometimes' : 'nullable', 'string', 'max:255', Rule::unique('st_destinations', 'slug')->ignore($id)],
            'description' => 'nullable|string|max:500',
            'content' => 'nullable|string',
            'thumbnail' => 'nullable|string|max:500',
            'position' => 'nullable|integer|min:0|max:1000000',
            'is_featured' => 'nullable|in:0,1',
            'is_status' => 'nullable|in:0,1',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
        ], [], [
            'title' => 'tiêu đề',
            'slug' => 'đường dẫn',
            'description' => 'mô tả ngắn',
            'thumbnail' => 'ảnh đại diện',
            'position' => 'thứ tự',
        ]);
        // Cột không cho phép rỗng
        foreach (['position' => 0, 'is_status' => 1, 'is_featured' => 0] as $field => $default) {
            if (array_key_exists($field, $input) && $input[$field] === null) $input[$field] = $default;
        }
        // Form đầy đủ: ảnh đã gỡ thì không được gửi lên, phải tự ghi rỗng
        if ($request->has('title')) {
            $input['thumbnail'] = $input['thumbnail'] ?? null;
        }

        return $input;
    }
}
