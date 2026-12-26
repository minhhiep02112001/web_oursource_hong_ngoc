<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
    function responsiveError($message, $status = 500)
    {
        return response()->json([
            'status' => 'error',
            'message' => $message
        ], $status);
    }

    function responsiveSuccess($message, $status = 'success', $data = [])
    {
        $arr = array('status' => $status, 'message' => $message);
        if (!empty($data)) {
            $arr['data'] = $data;
        }

        return response()->json($arr, 200);
    }

    /**
     * Trả dữ liệu cho bảng danh sách quản trị (DataTables).
     * $like: các ô tìm gần đúng, $exact: các ô lọc chính xác, $map: hàm đổi một bản ghi thành một dòng.
     * Trình duyệt in dòng này dưới dạng HTML nên $map phải dùng e() cho chữ do người dùng nhập.
     */
    protected function dataTable($request, $query, array $like, array $exact, callable $map)
    {
        $params = is_array($request->params) ? $request->params : [];
        foreach ($params as $key => $value) {
            if ($value === null || $value === '' || is_array($value)) continue;
            if ($key === 'phone' && in_array($key, $like)) {
                // Số điện thoại: bỏ qua dấu cách và dấu chấm, gõ 0900000 vẫn ra 0900 000 001
                $query->whereRaw("REPLACE(REPLACE(phone, ' ', ''), '.', '') LIKE ?", ['%' . addcslashes(str_replace([' ', '.'], '', $value), '%_\\') . '%']);
            } elseif (in_array($key, $like)) $query->where($key, 'like', '%' . addcslashes($value, '%_\\') . '%');
            elseif (in_array($key, $exact)) $query->where($key, $value);
        }

        $total = $query->count();
        $limit = min(max((int) ($request->length ?? 10), 1), 100);
        $rows = $query->orderByDesc('id')->offset(max((int) $request->start, 0))->limit($limit)->get()->map($map);

        return response()->json([
            'draw' => (int) $request->draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $total,
            'data' => $rows,
        ]);
    }

    // Bỏ trống đường dẫn thì tạo từ tiêu đề, trùng thì thêm số phía sau
    protected function fillSlug($request, $model, $id = null)
    {
        if (!$request->has('title') || ($id && !$request->has('slug'))) return;
        if (trim((string) $request->slug) !== '') {
            $request->merge(['slug' => \Str::slug($request->slug)]);
            return;
        }
        $base = \Str::slug(\Str::limit((string) $request->title, 200, '')) ?: 'noi-dung';
        $slug = $base;
        for ($i = 2; $model::where('slug', $slug)->where('id', '<>', (int) $id)->exists(); $i++) $slug = "$base-$i";
        $request->merge(['slug' => $slug]);
    }
}
