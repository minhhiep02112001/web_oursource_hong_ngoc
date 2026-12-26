<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UploadFileController extends Controller
{
    // Nhận một ảnh từ form quản trị, trả về đường dẫn để lưu vào database
    public function upload(Request $request)
    {
        $request->validate(['files' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:5120'], [], ['files' => 'ảnh']);

        // Tên file ngẫu nhiên: không ghi đè ảnh cũ, không lộ tên gốc
        $path = $request->file('files')->store('upload/' . date('Y/m'), 'public');
        return response()->json(['path' => "storage/$path"]);
    }
}
