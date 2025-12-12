<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductImage;
use App\Models\RatingComment;
use App\Models\SellerModel;
use App\Models\User;
use App\Models\VerificationToken;
use App\Enums\SellerStatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MarketplaceSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // Categories
            $categories = collect([
                ['name' => 'Elektronik'],
                ['name' => 'Fashion'],
                ['name' => 'Rumah Tangga'],
            ])->map(function ($c) {
                $slug = Str::slug($c['name']);
                return ProductCategory::query()->firstOrCreate(
                    ['slug' => $slug],
                    ['name' => $c['name'], 'description' => null]
                );
            });

            // Users
            $admin = User::query()->firstOrCreate(
                ['email' => 'admin@example.com'],
                ['name' => 'Admin', 'password' => bcrypt('password'), 'role' => 'admin']
            );

            $seller = User::query()->firstOrCreate(
                ['email' => 'seller@example.com'],
                ['name' => 'Seller Demo', 'password' => bcrypt('password'), 'role' => 'seller']
            );

            $visitor = User::query()->firstOrCreate(
                ['email' => 'visitor@example.com'],
                ['name' => 'Visitor Demo', 'password' => bcrypt('password'), 'role' => 'visitor']
            );

            // Seller profile
            $profile = SellerModel::query()->firstOrCreate(
                ['user_id' => $seller->id],
                [
                    'store_name' => 'Toko Demo',
                    'slug' => 'toko-demo',
                    'store_description' => 'Profil penjual demo untuk marketplace.',
                    'pic_name' => $seller->name,
                    'pic_email' => $seller->email,
                    'pic_phone' => '081234567890',
                    'pic_street' => 'Jl. Contoh No. 123',
                    'pic_city' => 'Jakarta',
                    'pic_province' => 'DKI Jakarta',
                    'postal_code' => '12345',
                    'pic_ktp_number' => '1234567890123456',
                    'is_active' => true,
                    'status' => SellerStatus::ACTIVE->value,
                    'verified_at' => now(),
                ]
            );

            // Products
            $products = collect(range(1, 5))->map(function ($i) use ($profile, $categories) {
                $name = "Produk Demo $i";
                $slug = Str::slug($name);
                $category = $categories[$i % $categories->count()];
                return Product::query()->firstOrCreate(
                    ['slug' => $slug],
                    [
                        'seller_id' => $profile->id,
                        'category_id' => $category->id,
                        'name' => $name,
                        'sku' => 'SKU-' . Str::upper(Str::random(6)),
                        'description' => 'Deskripsi produk demo untuk pengujian.',
                        'price' => 100000 + ($i * 5000),
                        'stock' => 10 + $i,
                        'is_active' => true,
                        'published_at' => now(),
                    ]
                );
            });

            // Product images
            $products->each(function (Product $product, $idx) {
                foreach (range(1, 2) as $n) {
                    ProductImage::query()->firstOrCreate(
                        ['product_id' => $product->id, 'path' => "products/dummy-{$product->id}-{$n}.jpg"],
                        [
                            'alt_text' => 'Gambar produk demo',
                            'is_primary' => $n === 1,
                            'sort_order' => $n,
                        ]
                    );
                }
            });
        });
    }
}
