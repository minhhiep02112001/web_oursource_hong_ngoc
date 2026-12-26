<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Destination;
use App\Models\Food;
use App\Models\Place;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PlaceController extends Controller
{
    public function index()
    {
        return view('admin.place.index', [
            'destinations' => Destination::ordered()->get(['id', 'title']),
            'areas' => Area::ordered()->get(['id', 'title', 'destination_id']),
            'foods' => Food::orderBy('title')->get(['id', 'title']),
        ]);
    }

    // Dữ liệu cho bảng danh sách
    public function ajax_load_data(Request $request)
    {
        $query = Place::query()->with(['destination:id,title', 'area:id,title']);

        return $this->dataTable($request, $query, ['title', 'address'], ['destination_id', 'area_id', 'is_status'], function ($item) {
            return [
                'id' => $item->id,
                'thumbnail' => $item->thumbnail ? '<img src="' . e(imageUrl($item->thumbnail, 100, 70)) . '" width="100" alt="">' : '',
                'title' => e($item->title),
                'address' => e($item->address),
                'area' => e($item->area->title ?? ''),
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
        $item = Place::find($id);
        if (empty($item)) return $this->responsiveError('Quán ăn không tồn tại', 404);

        $data = $item->toArray();
        $data['food_ids'] = $item->foods()->pluck('st_foods.id');

        return response()->json(['status' => 'success', 'data_info' => $data]);
    }

    public function store(Request $request)
    {
        $input = $this->validateData($request);
        try {
            DB::beginTransaction();
            $item = Place::create($input);
            $item->foods()->sync($request->input('food_ids', []));
            DB::commit();
            return $this->responsiveSuccess('Thêm quán ăn thành công');
        } catch (\Exception $ex) {
            DB::rollBack();
            report($ex);
            return $this->responsiveError('Không lưu được dữ liệu, vui lòng thử lại');
        }
    }

    public function update(Request $request, $id)
    {
        $item = Place::find($id);
        if (empty($item)) return $this->responsiveError('Quán ăn không tồn tại', 404);

        $input = $this->validateData($request, $id);
        try {
            DB::beginTransaction();
            $item->update($input);
            // Chỉ cập nhật món khi gửi cả form, không phải khi đổi trạng thái
            if ($request->has('title')) $item->foods()->sync($request->input('food_ids', []));
            DB::commit();
            return $this->responsiveSuccess('Sửa quán ăn thành công');
        } catch (\Exception $ex) {
            DB::rollBack();
            report($ex);
            return $this->responsiveError('Không lưu được dữ liệu, vui lòng thử lại');
        }
    }

    public function destroy($id)
    {
        $item = Place::find($id);
        if (empty($item)) return $this->responsiveError('Quán ăn không tồn tại', 404);

        $item->delete();
        return $this->responsiveSuccess('Xóa quán ăn thành công');
    }

    private function validateData(Request $request, $id = null)
    {
        $this->fillSlug($request, Place::class, $id);
        // Nút đổi trạng thái ở danh sách chỉ gửi một ô, nên khi sửa chỉ kiểm tra ô được gửi lên
        $required = $id ? 'sometimes|required' : 'required';

        $input = $request->validate([
            'destination_id' => "$required|exists:st_destinations,id",
            // Khu vực phải thuộc đúng điểm đến đã chọn
            'area_id' => ['nullable', Rule::exists('st_areas', 'id')->where('destination_id', $request->destination_id)],
            'title' => "$required|string|max:255",
            'slug' => [$id ? 'sometimes' : 'nullable', 'string', 'max:255', Rule::unique('st_places', 'slug')->ignore($id)],
            'description' => 'nullable|string|max:500',
            'content' => 'nullable|string',
            'thumbnail' => 'nullable|string|max:500',
            'position' => 'nullable|integer|min:0|max:1000000',
            'is_featured' => 'nullable|in:0,1',
            'is_status' => 'nullable|in:0,1',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'address' => "$required|string|max:255",
            'phone' => 'nullable|string|max:30',
            'open_hours' => 'nullable|string|max:255',
            'price_min' => 'nullable|integer|min:0|max:1000000000',
            'price_max' => 'nullable|integer|max:1000000000|gte:' . (int) $request->price_min,
            'lat' => 'nullable|numeric|between:-90,90|required_with:lng',
            'lng' => 'nullable|numeric|between:-180,180|required_with:lat',
            'images' => 'nullable|array|max:20',
            'images.*' => 'string|max:500',
            'food_ids' => 'nullable|array',
            'food_ids.*' => 'exists:st_foods,id',
        ], [], [
            'destination_id' => 'điểm đến',
            'area_id' => 'khu vực',
            'title' => 'tiêu đề',
            'slug' => 'đường dẫn',
            'description' => 'mô tả ngắn',
            'thumbnail' => 'ảnh đại diện',
            'position' => 'thứ tự',
            'address' => 'địa chỉ',
            'phone' => 'số điện thoại',
            'price_min' => 'giá thấp nhất',
            'price_max' => 'giá cao nhất',
            'lat' => 'vĩ độ',
            'lng' => 'kinh độ',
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
