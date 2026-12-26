<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AreaController extends Controller
{
    public function index()
    {
        return view('admin.area.index', [
            'destinations' => Destination::ordered()->get(['id', 'title']),
        ]);
    }

    // Dữ liệu cho bảng danh sách
    public function ajax_load_data(Request $request)
    {
        $query = Area::query()->with(['destination:id,title']);

        return $this->dataTable($request, $query, ['title'], ['destination_id', 'is_status'], function ($item) {
            return [
                'id' => $item->id,
                'title' => e($item->title),
                'note' => e($item->note),
                'destination' => e($item->destination->title ?? ''),
                'position' => $item->position,
                'is_status' => $item->is_status,
            ];
        });
    }

    // Dữ liệu đổ vào form sửa
    public function show($id)
    {
        $item = Area::find($id);
        if (empty($item)) return $this->responsiveError('Khu vực không tồn tại', 404);

        return response()->json(['status' => 'success', 'data_info' => $item]);
    }

    public function store(Request $request)
    {
        $input = $this->validateData($request);
        try {
            DB::beginTransaction();
            Area::create($input);
            DB::commit();
            return $this->responsiveSuccess('Thêm khu vực thành công');
        } catch (\Exception $ex) {
            DB::rollBack();
            report($ex);
            return $this->responsiveError('Không lưu được dữ liệu, vui lòng thử lại');
        }
    }

    public function update(Request $request, $id)
    {
        $item = Area::find($id);
        if (empty($item)) return $this->responsiveError('Khu vực không tồn tại', 404);

        $input = $this->validateData($request, $id);
        try {
            DB::beginTransaction();
            $item->update($input);
            DB::commit();
            return $this->responsiveSuccess('Sửa khu vực thành công');
        } catch (\Exception $ex) {
            DB::rollBack();
            report($ex);
            return $this->responsiveError('Không lưu được dữ liệu, vui lòng thử lại');
        }
    }

    public function destroy($id)
    {
        $item = Area::find($id);
        if (empty($item)) return $this->responsiveError('Khu vực không tồn tại', 404);

        $item->delete();
        return $this->responsiveSuccess('Xóa khu vực thành công');
    }

    private function validateData(Request $request, $id = null)
    {
        // Nút đổi trạng thái ở danh sách chỉ gửi một ô, nên khi sửa chỉ kiểm tra ô được gửi lên
        $required = $id ? 'sometimes|required' : 'required';

        $input = $request->validate([
            'destination_id' => "$required|exists:st_destinations,id",
            'title' => "$required|string|max:255",
            'note' => 'nullable|string|max:255',
            'position' => 'nullable|integer|min:0|max:1000000',
            'is_status' => 'nullable|in:0,1',
        ], [], [
            'destination_id' => 'điểm đến',
            'title' => 'tiêu đề',
            'note' => 'gợi ý',
            'position' => 'thứ tự',
        ]);
        // Cột không cho phép rỗng
        foreach (['position' => 0, 'is_status' => 1] as $field => $default) {
            if (array_key_exists($field, $input) && $input[$field] === null) $input[$field] = $default;
        }

        return $input;
    }
}
