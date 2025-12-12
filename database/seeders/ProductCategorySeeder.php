<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use App\Services\ImagePlaceholderService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductCategorySeeder extends Seeder
{
    public function run(): void
    {
        $iconGen = new ImagePlaceholderService();
        $data = [
            ['name' => 'Elektronik', 'children' => ['Handphone','Laptop','Komputer','Aksesoris Elektronik','Kamera','Audio']],
            ['name' => 'Fashion', 'children' => ['Pria','Wanita','Anak','Aksesoris','Sepatu','Tas']],
            ['name' => 'Makanan & Minuman', 'children' => ['Makanan Kering','Makanan Basah','Minuman','Snack','Bahan Pokok']],
            ['name' => 'Kesehatan', 'children' => ['Vitamin','Obat','Alat Kesehatan','Perawatan Diri']],
            ['name' => 'Rumah Tangga', 'children' => ['Peralatan Dapur','Perabot','Kebersihan Rumah','Dekorasi']],
            ['name' => 'Olahraga', 'children' => ['Fitness','Sepeda','Outdoor','Aksesoris Olahraga']],
            ['name' => 'Hobi & Koleksi', 'children' => ['Mainan','Model Kit','Koleksi','Buku']],
            ['name' => 'Automotif', 'children' => ['Sparepart','Aksesoris Mobil','Aksesoris Motor']],
            ['name' => 'Perlengkapan Bayi', 'children' => ['Pakaian Bayi','Perawatan Bayi','Mainan Bayi']],
            ['name' => 'Komputer & IT', 'children' => ['Komponen PC','Periferal','Networking','Software']],
        ];

        foreach ($data as $parent) {
            $p = ProductCategory::firstOrCreate(
                ['slug' => Str::slug($parent['name'])],
                ['name' => $parent['name'], 'description' => null, 'is_active' => true, 'order' => 0]
            );
            // Generate tiny icon for parent
            $iconPath = $iconGen->generateIconForCategory($p, 64);
            if ($p->icon_path !== $iconPath) {
                $p->icon_path = $iconPath;
                $p->save();
            }
            foreach ($parent['children'] as $idx => $child) {
                $c = ProductCategory::firstOrCreate(
                    ['slug' => Str::slug($parent['name'].' '.$child)],
                    ['name' => $child, 'description' => null, 'parent_id' => $p->id, 'is_active' => true, 'order' => $idx+1]
                );
                $cIcon = $iconGen->generateIconForCategory($c, 64);
                if ($c->icon_path !== $cIcon) {
                    $c->icon_path = $cIcon;
                    $c->save();
                }
            }
        }
    }
}
