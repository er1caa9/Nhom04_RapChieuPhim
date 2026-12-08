<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo tài khoản Admin
        User::updateOrCreate(
            ['email' => 'admin@rapchieuphim.test'],
            [
                'name' => 'Quản trị viên',
                'phone' => '0900000001',
                'password' => Hash::make('Admin@123456'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // Tạo tài khoản Customer
        User::updateOrCreate(
            ['email' => 'customer@rapchieuphim.test'],
            [
                'name' => 'Khách hàng mẫu',
                'phone' => '0900000002',
                'password' => Hash::make('Customer@123456'),
                'role' => 'customer',
                'is_active' => true,
            ]
        );
    }
}