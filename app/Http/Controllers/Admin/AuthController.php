<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = [
                'email' => (string) $request->input('email'),
                'password' => (string) $request->input('password'),
            ];
            if (Auth::guard('admin')->attempt($data, $request->boolean('remember'))) {
                $request->session()->regenerate();
                return redirect()->route('admin.dashboard');
            }
            return redirect()->back()->withInput($request->only('email'))->with('notification_error', 'Tài khoản hoặc mật khẩu không chính xác !!!');
        }
        return view('admin.auth.login');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    // Đổi tên và mật khẩu của tài khoản đang đăng nhập
    public function profile(Request $request)
    {
        $user = Auth::guard('admin')->user();
        if ($request->isMethod('post')) {
            $input = $request->validate([
                'name' => 'required|string|max:255',
                'current_password' => 'required|current_password:admin',
                'password' => 'nullable|string|min:8|confirmed',
            ], [], ['name' => 'tên', 'current_password' => 'mật khẩu hiện tại', 'password' => 'mật khẩu mới']);

            $user->name = $input['name'];
            if (!empty($input['password'])) $user->password = Hash::make($input['password']);
            $user->save();
            return redirect()->route('admin.profile')->with('notification_success', 'Đã cập nhật tài khoản');
        }
        return view('admin.auth.profile', ['user' => $user]);
    }
}
