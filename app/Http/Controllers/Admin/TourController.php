<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Place;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TourController extends Controller
{
    public function index()
    {
        return view('admin.tour.index', [
            'destinations' => Destination::ordered()->get(['id', 'title']),
            'places' => Place::orderBy('title')->get(['id', 'title']),
        ]);
    }

    // Dữ liệu cho bảng danh sách
    public function ajax_load_data(Request $request)
    {
        $query = Tour::query()->with(['destination:id,title'])->withCount('stops');

        return $this->dataTable($request, $query, ['title'], ['destination_id', 'is_featured', 'is_status'], function ($item) {
            return [
                'id' => $item->id,
                'thumbnail' => $item->thumbnail ? '<img src="' . e(imageUrl($item->thumbnail, 100, 70)) . '" width="100" alt="">' : '',
                'title' => e($item->title),
                'destination' => e($item->destination->title ?? ''),
                'stops_count' => $item->stops_count,
                'position' => $item->position,
                'is_featured' => $item->is_featured,
                'is_status' => $item->is_status,
            ];
        });
    }

    // Dữ liệu đổ vào form sửa
    public function show($id)
    {
        $item = Tour::with('stops')->find($id);
        if (empty($item)) return $this->responsiveError('Food tour không tồn tại', 404);

        return response()->json(['status' => 'success', 'data_info' => $item]);
    }

    public function store(Request $request)
    {
        $input = $this->validateData($request);
        try {
            DB::beginTransaction();
            $stops = $input['stops'] ?? [];
            unset($input['stops']);
            $item = Tour::create($input);
            $this->saveStops($item, $stops);
            DB::commit();
            return $this->responsiveSuccess('Thêm food tour thành công');
        } catch (\Exception $ex) {
            DB::rollBack();
            report($ex);
            return $this->responsiveError('Không lưu được dữ liệu, vui lòng thử lại');
        }
    }

    public function update(Request $request, $id)
    {
        $item = Tour::find($id);
        if (empty($item)) return $this->responsiveError('Food tour không tồn tại', 404);

        $input = $this->validateData($request, $id);
        try {
            DB::beginTransaction();
            $stops = $input['stops'] ?? [];
            unset($input['stops']);
            $item->update($input);
            // Chỉ ghi lại các chặng khi gửi cả form, không phải khi đổi trạng thái
            if ($request->has('title')) $this->saveStops($item, $stops);
            DB::commit();
            return $this->responsiveSuccess('Sửa food tour thành công');
        } catch (\Exception $ex) {
            DB::rollBack();
            report($ex);
            return $this->responsiveError('Không lưu được dữ liệu, vui lòng thử lại');
        }
    }

    public function destroy($id)
    {
        $item = Tour::find($id);
        if (empty($item)) return $this->responsiveError('Food tour không tồn tại', 404);

        $item->delete();
        return $this->responsiveSuccess('Xóa food tour thành công');
    }

    // Ghi lại toàn bộ chặng theo đúng thứ tự trên form
    private function saveStops(Tour $tour, array $stops)
    {
        $tour->stops()->delete();
        foreach (array_values($stops) as $i => $stop) {
            $tour->stops()->create([
                'title' => $stop['title'],
                'description' => $stop['description'] ?? null,
                'time_start' => $stop['time_start'] ?? null,
                'time_end' => $stop['time_end'] ?? null,
                'place_id' => $stop['place_id'] ?? null,
                'position' => $i,
            ]);
        }
    }

    private function validateData(Request $request, $id = null)
    {
        $this->fillSlug($request, Tour::class, $id);
        // Nút đổi trạng thái ở danh sách chỉ gửi một ô, nên khi sửa chỉ kiểm tra ô được gửi lên
        $required = $id ? 'sometimes|required' : 'required';

        $input = $request->validate([
            'destination_id' => "$required|exists:st_destinations,id",
            'title' => "$required|string|max:255",
            'slug' => [$id ? 'sometimes' : 'nullable', 'string', 'max:255', Rule::unique('st_tours', 'slug')->ignore($id)],
            'description' => 'nullable|string|max:500',
            'content' => 'nullable|string',
            'thumbnail' => 'nullable|string|max:500',
            'position' => 'nullable|integer|min:0|max:1000000',
            'is_featured' => 'nullable|in:0,1',
            'is_status' => 'nullable|in:0,1',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'duration' => 'nullable|string|max:255',
            'stops' => 'nullable|array|max:50',
            'stops.*.title' => 'required|string|max:255',
            'stops.*.description' => 'nullable|string|max:2000',
            'stops.*.time_start' => 'nullable|date_format:H:i',
            'stops.*.time_end' => 'nullable|date_format:H:i',
            'stops.*.place_id' => 'nullable|exists:st_places,id',
        ], [], [
            'destination_id' => 'điểm đến',
            'title' => 'tiêu đề',
            'slug' => 'đường dẫn',
            'description' => 'mô tả ngắn',
            'thumbnail' => 'ảnh đại diện',
            'position' => 'thứ tự',
            'stops.*.title' => 'tên chặng',
            'stops.*.description' => 'mô tả chặng',
            'stops.*.time_start' => 'giờ bắt đầu',
            'stops.*.time_end' => 'giờ kết thúc',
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
