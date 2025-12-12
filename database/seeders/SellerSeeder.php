<?php

namespace Database\Seeders;

use App\Models\SellerModel;
use App\Models\User;
use App\Enums\SellerStatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class SellerSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $provinces = ['DKI Jakarta', 'Jawa Barat', 'Jawa Tengah', 'Jawa Timur', 'Banten'];

        $sellers = User::where('role', 'seller')->get();
        foreach ($sellers as $idx => $seller) {
            $active = $idx < 8; // first 8 are active

            // Sync User email verification with Seller status
            if ($active) {
                if (!$seller->hasVerifiedEmail()) {
                    $seller->email_verified_at = now();
                    $seller->is_verified = true;
                    $seller->save();
                }
            } else {
                $seller->email_verified_at = null;
                $seller->is_verified = false;
                $seller->save();
            }

            SellerModel::firstOrCreate(
                ['user_id' => $seller->id],
                [
                    'store_name' => 'Toko ' . $faker->company,
                    'store_description' => $faker->sentence(12),
                    'slug' => Str::slug('Toko ' . $seller->id . ' ' . $faker->company),
                    'pic_name' => $seller->name,
                    'pic_email' => $seller->email,
                    'pic_phone' => $faker->numerify('08##########'),
                    'pic_street' => $faker->streetAddress(),
                    'pic_district' => 'Kecamatan ' . $faker->citySuffix,
                    'pic_city' => $faker->city(),
                    'pic_province' => $faker->randomElement($provinces),
                    'postal_code' => $faker->postcode(),
                    'pic_ktp_number' => $faker->numerify('################'),
                    'pic_ktp_file_path' => null,
                    'npwp_number' => $faker->optional()->numerify('##############'),
                    'bank_name' => $faker->randomElement(['BCA', 'Mandiri', 'BNI', 'BRI']),
                    'bank_account_number' => $faker->bankAccountNumber(),
                    'is_active' => $active,
                    'status' => $active ? SellerStatus::ACTIVE->value : SellerStatus::PENDING->value,
                    'verified_at' => $active ? now() : null,
                ]
            );
        }
    }
}
