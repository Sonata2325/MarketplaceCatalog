<?php

namespace Database\Seeders;

use App\Models\SellerModel;
use App\Models\User;
use App\Enums\SellerStatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        // Create demo seller user
        $user = User::firstOrCreate(
            ['email' => 'seller.demo@marketplace.com'],
            [
                'name' => 'Seller Demo',
                'password' => Hash::make('password'),
                'role' => 'seller',
                'is_verified' => true,
            ]
        );

        SellerModel::firstOrCreate(
            ['user_id' => $user->id],
            [
                'store_name' => 'Toko Demo Seller',
                'slug' => 'toko-demo-seller',
                'store_description' => 'Akun seller demo untuk login dan uji fitur.',
                'pic_name' => $user->name,
                'pic_email' => $user->email,
                'pic_phone' => '081234567890',
                'pic_street' => 'Jl. Contoh No. 1',
                'pic_city' => 'Jakarta',
                'pic_province' => 'DKI Jakarta',
                'postal_code' => '12345',
                'pic_ktp_number' => '1234567890123456',
                'pic_ktp_file_path' => null,
                'npwp_number' => null,
                'bank_name' => 'BCA',
                'bank_account_number' => '1234567890',
                'is_active' => true,
                'status' => SellerStatus::ACTIVE->value,
                'verified_at' => now(),
            ]
        );
    }
}
