<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreatePangondiSellerSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // Create or update the user
            /** @var \App\Models\User $user */
            $user = \App\Models\User::updateOrCreate(
                ['email' => 'pangondi@gmail.com'],
                [
                    'name' => 'Pangondi',
                    'password' => 'pangondi', // hashed via casts on the User model
                    'role' => 'seller',
                    'is_verified' => true,
                    'email_verified_at' => now(),
                ]
            );

            // Ensure unique slug for the store
            $baseName = 'Toko Pangondi';
            $slug = Str::slug($baseName);
            $originalSlug = $slug;
            $i = 1;
            while (\App\Models\SellerModel::where('slug', $slug)->where('user_id', '!=', $user->id)->exists()) {
                $slug = $originalSlug.'-'.$i++;
            }

            // Create or update seller profile
            /** @var \App\Models\SellerModel $profile */
            $profile = \App\Models\SellerModel::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'store_name' => $baseName,
                    'slug' => $slug,
                    'store_description' => 'Toko resmi Pangondi. Menjual berbagai produk berkualitas.',
                    'pic_name' => $user->name,
                    'pic_phone' => '081234567890',
                    'pic_email' => $user->email,
                    'pic_street' => 'Jl. Contoh No. 1',
                    'pic_city' => 'Jakarta',
                    'pic_province' => 'DKI Jakarta',
                    'postal_code' => '12345',
                    'is_active' => true,
                    'status' => \App\Enums\SellerStatus::ACTIVE->value,
                    'verified_at' => now(),
                ]
            );

            // In case some older relations use seller_id on products, keep consistency via relation
            // No products are created here; this is just the account bootstrap.
        });
    }
}

