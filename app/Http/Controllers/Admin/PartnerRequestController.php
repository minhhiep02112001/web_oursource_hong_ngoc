<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PartnerRequest;
use Illuminate\Http\Request;

// Quán đăng ký hợp tác từ trang ngoài. Quản trị chỉ xem, đổi trạng thái, ghi chú và xoá.
class PartnerRequestController extends Controller
{
    public function index()
    {
        return view('admin.partner-request.index');
    }

    public function ajax_load_data(Request $request)
    {
        return $this->dataTable($request, PartnerRequest::query(), ['shop_name', 'contact_name', 'phone', 'address'], ['is_status'], function ($item) {
            return [
                'id' => $item->id,
                'shop_name' => e($item->shop_name),
                'contact_name' => e($item->contact_name),
                'phone' => e($item->phone),
                'address' => e($item->address),
                'status_text' => PartnerRequest::STATUS[$item->is_status] ?? '',
                'is_status' => $item->is_status,
                'created_at' => format_date($item->created_at),
            ];
        });
    }

    public function show($id)
    {
        $item = PartnerRequest::find($id);
        if (empty($item)) return $this->responsiveError('Đăng ký không tồn tại', 404);
        return response()->json(['status' => 'success', 'data_info' => $item]);
    }

    public function update(Request $request, $id)
    {
        $item = PartnerRequest::find($id);
        if (empty($item)) return $this->responsiveError('Đăng ký không tồn tại', 404);

        $item->update($request->validate([
            'is_status' => 'sometimes|required|in:' . implode(',', array_keys(PartnerRequest::STATUS)),
            'note' => 'nullable|string|max:2000',
        ]));
        return $this->responsiveSuccess('Cập nhật đăng ký thành công');
    }

    public function destroy($id)
    {
        $item = PartnerRequest::find($id);
        if (empty($item)) return $this->responsiveError('Đăng ký không tồn tại', 404);
        $item->delete();
        return $this->responsiveSuccess('Xóa đăng ký thành công');
    }
}
