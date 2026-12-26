<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    public function setting(Request $request)
    {
        if ($request->isMethod('post')) {
            $rules = ['config_website' => 'required|array'];
            foreach (array_keys(config('foodmap')) as $field) {
                $rules["config_website.$field"] = $field === 'email' ? 'nullable|email|max:255' : 'nullable|string|max:1000';
            }
            $input = $request->validate($rules, [], ['config_website.email' => 'email']);

            Setting::updateOrCreate(['key' => 'config_website'], ['value' => json_encode($input['config_website'], JSON_UNESCAPED_UNICODE)]);
            Cache::forget('setting_config_website');
            return $this->responsiveSuccess('Cập nhật cấu hình thành công');
        }
        return view('admin.setting');
    }
}
