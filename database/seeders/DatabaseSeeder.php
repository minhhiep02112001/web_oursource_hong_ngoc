<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $email = env('ADMIN_EMAIL') ?: 'admin@gmail.com';
        if (!User::where('email', $email)->exists()) {
            // Không ghi mật khẩu trong code: lấy từ .env, không có thì tạo ngẫu nhiên và in ra
            $password = env('ADMIN_PASSWORD') ?: \Str::random(14);
            User::create(['name' => 'Admin', 'email' => $email, 'password' => Hash::make($password)]);
            $this->command->info("Đã tạo tài khoản quản trị $email. Mật khẩu: " . (env('ADMIN_PASSWORD') ? 'lấy từ ADMIN_PASSWORD trong .env' : $password));
        }
        $this->call(FoodMapSeeder::class);
    }
}
