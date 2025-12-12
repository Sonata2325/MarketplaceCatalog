<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductImage;
use App\Models\SellerModel;
use App\Services\ImagePlaceholderService;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $categories = ProductCategory::whereNotNull('parent_id')->get();
        $sellers = SellerModel::where('is_active', true)->get();
        if ($categories->isEmpty() || $sellers->isEmpty()) {
            return;
        }

        // Pre-fetch/Define real images for categories to ensure consistency and performance
        $categoryImages = $this->prepareCategoryImages();

        foreach (range(1, 120) as $i) {
            $seller = $sellers->random();
            $category = $categories->random();
            $name = $this->generateProductNameForCategory($category, $faker);
            $slug = Str::slug($name.' '.$i);

            $product = Product::firstOrCreate(
                ['slug' => $slug],
                [
                    'seller_id' => $seller->id,
                    'category_id' => $category->id,
                    'name' => $name,
                    'description' => $this->generateProductDescriptionForCategory($category, $name),
                    'price' => $faker->numberBetween(10000, 5000000),
                    'stock' => $faker->numberBetween(0, 100),
                    'weight' => $faker->numberBetween(100, 5000),
                    'condition' => $faker->randomElement(['new','used']),
                    'is_active' => $faker->boolean(80),
                    'view_count' => $faker->numberBetween(0, 1000),
                    'sold_count' => $faker->numberBetween(0, 200),
                    'published_at' => now(),
                ]
            );

            // Use the shared category image
            $imagePath = $categoryImages[$category->slug] ?? $categoryImages['default'];

            // Assign 1-3 images (duplicates of the same category image)
            foreach (range(1, 3) as $order) {
                ProductImage::updateOrCreate(
                    ['product_id' => $product->id, 'order' => $order],
                    [
                        'image_path' => $imagePath,
                        'path' => $imagePath,
                        'is_primary' => $order === 1,
                    ]
                );
            }
        }
    }

    private function prepareCategoryImages(): array
    {
        $mapping = [
            'elektronik' => 'https://images.unsplash.com/photo-1498049381960-da98d7ec839c?w=640&q=80', // Tech desk
            'handphone' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=640&q=80', // Phone
            'laptop' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=640&q=80', // Laptop
            'komputer' => 'https://images.unsplash.com/photo-1547082299-de196ea013d6?w=640&q=80', // Computer
            'aksesoris-elektronik' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=640&q=80', // Tech work
            'kamera' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=640&q=80', // Camera
            'audio' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=640&q=80', // Headphones
            
            'fashion' => 'https://images.unsplash.com/photo-1445205170230-053b83016050?w=640&q=80', // Coat
            'pria' => 'https://images.unsplash.com/photo-1488161628813-99c974c76949?w=640&q=80', // Men fashion
            'wanita' => 'https://images.unsplash.com/photo-1483985988355-763728e1935b?w=640&q=80', // Women fashion
            'sepatu' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=640&q=80', // Shoes
            'tas' => 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=640&q=80', // Bag

            'makanan-minuman' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=640&q=80', // Food
            'makanan-kering' => 'https://images.unsplash.com/photo-1599490659213-e2b9527bd087?w=640&q=80', // Chips
            'minuman' => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?w=640&q=80', // Drink
            
            'kesehatan' => 'https://images.unsplash.com/photo-1505751172876-fa1923c5c528?w=640&q=80', // Health
            'obat' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=640&q=80', // Pills
            'vitamin' => 'https://images.unsplash.com/photo-1550572017-edd951aa8f72?w=640&q=80', // Vitamins

            'rumah-tangga' => 'https://images.unsplash.com/photo-1583847268964-b28dc8f51f92?w=640&q=80', // Living room
            'peralatan-dapur' => 'https://images.unsplash.com/photo-1556910103-1c02745a30bf?w=640&q=80', // Kitchen
            'perabot' => 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?w=640&q=80', // Furniture

            'olahraga' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=640&q=80', // Gym
            'fitness' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=640&q=80', // Gym
            'sepeda' => 'https://images.unsplash.com/photo-1485965120184-e224f72275e2?w=640&q=80', // Bicycle

            'hobi-koleksi' => 'https://images.unsplash.com/photo-1596461404969-9ae70f2830c1?w=640&q=80', // Toys
            'mainan' => 'https://images.unsplash.com/photo-1566576912902-1b9817909c2a?w=640&q=80', // Lego
            'buku' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=640&q=80', // Books

            'automotif' => 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=640&q=80', // Car
            'aksesoris-mobil' => 'https://images.unsplash.com/photo-1552168324-d612d77725e3?w=640&q=80', // Car interior

            'perlengkapan-bayi' => 'https://images.unsplash.com/photo-1555252333-9f8e92e65df9?w=640&q=80', // Baby
            
            'komputer-it' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=640&q=80', // Coding
        ];

        $paths = [];
        // Ensure directory exists
        if (!file_exists(public_path('storage/categories'))) {
            mkdir(public_path('storage/categories'), 0755, true);
        }

        $defaultUrl = 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=640&q=80';
        $defaultPath = 'categories/default_real.jpg';
        if (!file_exists(public_path('storage/'.$defaultPath))) {
             try {
                $content = file_get_contents($defaultUrl);
                file_put_contents(public_path('storage/'.$defaultPath), $content);
             } catch (\Exception $e) {
                 // Fallback if no internet
             }
        }
        $paths['default'] = $defaultPath;

        // Process all categories in DB to assign them an image
        $allCategories = ProductCategory::all();
        foreach ($allCategories as $cat) {
            // Find closest match in mapping
            $key = 'default';
            foreach ($mapping as $k => $url) {
                if (str_contains($cat->slug, $k)) {
                    $key = $k;
                    break;
                }
            }
            
            if ($key === 'default') {
                $paths[$cat->slug] = $defaultPath;
                continue;
            }

            $url = $mapping[$key];
            $filename = "categories/{$key}_real.jpg";
            $absPath = public_path("storage/{$filename}");
            
            if (!file_exists($absPath)) {
                try {
                    $content = @file_get_contents($url);
                    if ($content) {
                        file_put_contents($absPath, $content);
                    } else {
                        // Fallback to default if download fails
                        $filename = $defaultPath;
                    }
                } catch (\Exception $e) {
                    $filename = $defaultPath;
                }
            }
            
            $paths[$cat->slug] = $filename;
        }

        return $paths;
    }

    private function generateProductNameForCategory($category, \Faker\Generator $faker): string
    {
        $type = $this->deriveType(strtolower($category->name.' '.$category->slug));
        $brands = [
            'phone' => ['Nova','Zen','Aero','Pixel','Orion','Sky','Blade'],
            'laptop' => ['Raptor','Nimbus','Ultrabook','Fusion','Quantum','Terra'],
            'camera' => ['Focus','Photon','Prime','Aperture','Optic','Vivid'],
            'fashion' => ['Urban','Classic','Essential','Canvas','Velvet','Allure'],
            'food' => ['Crunch','Delight','Burst','Savory','Sweeto','Natura'],
            'health' => ['Vital','Core','Pulse','Well','Active','Prime'],
            'beauty' => ['Glow','Silk','Radiance','Bloom','Aura','Luxe'],
            'home' => ['Comfort','Casa','Nest','Haven','Decora','Oak'],
            'sport' => ['Sprint','Aero','Power','Flex','Trail','Core'],
            'electronics' => ['Volt','Sonic','Amp','Neon','Echo','Quantum'],
            'generic' => ['Prime','Classic','Elite','Essential','Signature','Standard'],
        ];
        $suffixes = ['Pro','Plus','Max','Lite','SE','X','S','Edge','Air'];
        $features = [
            'phone' => ['5G','AMOLED','Dual SIM','128GB','Fast Charge'],
            'laptop' => ['SSD','RTX','Backlit','Type-C','WiFi 6'],
            'camera' => ['4K','24MP','Optical Zoom','WiFi','HDR'],
            'fashion' => ['Cotton','Slim Fit','Waterproof','Breathable','Unisex'],
            'food' => ['Organic','Low Sugar','Crunchy','Spicy','Cheesy'],
            'health' => ['Omega','Vitamin C','Herbal','Immune','Detox'],
            'beauty' => ['Serum','Matte','Hydrating','SPF','Nourish'],
            'home' => ['Minimalis','Solid Wood','Foldable','Easy Clean','Compact'],
            'sport' => ['Lightweight','Anti-slip','High Grip','Breathable','Pro Fit'],
            'electronics' => ['Bluetooth','Smart','Noise Cancel','LED','USB-C'],
            'generic' => ['Premium','Durable','Compact','Portable','Smart'],
        ];

        $brand = $faker->randomElement($brands[$type]);
        $suf = $faker->randomElement($suffixes);
        $feat = $faker->randomElement($features[$type]);

        return match ($type) {
            'phone' => "Smartphone $brand $suf $feat",
            'laptop' => "Laptop $brand $suf $feat",
            'camera' => "Kamera $brand $suf $feat",
            'fashion' => "Fashion $brand $suf $feat",
            'food' => "Makanan $brand $suf $feat",
            'health' => "Kesehatan $brand $suf $feat",
            'beauty' => "Kecantikan $brand $suf $feat",
            'home' => "Rumah Tangga $brand $suf $feat",
            'sport' => "Olahraga $brand $suf $feat",
            'electronics' => "Elektronik $brand $suf $feat",
            default => "$brand $suf $feat",
        };
    }

    private function generateProductDescriptionForCategory($category, string $productName): string
    {
        $type = $this->deriveType(strtolower($category->name.' '.$category->slug));
        $intro = "${productName} adalah produk kategori ".ucwords($type)." yang dirancang untuk penggunaan sehari-hari dengan kualitas yang konsisten.";
        $core = match ($type) {
            'phone' => 'Menawarkan performa responsif, layar yang nyaman dilihat, dan daya tahan baterai yang memadai untuk komunikasi, media sosial, serta hiburan.',
            'laptop' => 'Cocok untuk belajar, kerja kantoran, dan produktivitas. Performa stabil, tampilan nyaman, dan konektivitas umum tersedia.',
            'camera' => 'Mendukung kegiatan fotografi harian dengan hasil yang tajam dan pengoperasian yang mudah dipahami pemula.',
            'fashion' => 'Material nyaman dan potongan rapi, cocok untuk pemakaian harian. Warna dan ukuran mengikuti ketersediaan.',
            'food' => 'Produk makanan dengan cita rasa seimbang. Bahan yang digunakan umum dan aman dikonsumsi sesuai anjuran.',
            'health' => 'Produk pendukung gaya hidup sehat. Gunakan sesuai petunjuk, dan konsultasikan bila diperlukan.',
            'beauty' => 'Perawatan dasar untuk kulit dan penampilan sehari-hari. Cocok untuk penggunaan rutin sesuai kebutuhan.',
            'home' => 'Perlengkapan rumah tangga yang fungsional dan mudah dipakai, cocok untuk berbagai keperluan domestik.',
            'sport' => 'Dirancang untuk aktivitas olahraga ringan hingga menengah, nyaman dipakai dan mudah dirawat.',
            'electronics' => 'Perangkat elektronik serbaguna untuk kebutuhan harian dengan penggunaan yang sederhana.',
            default => 'Produk harian yang praktis dan mudah digunakan untuk berbagai kebutuhan.',
        };
        $note = 'Informasi di atas bersifat umum dan konsisten dengan kategori produk. Spesifikasi rinci mengikuti ketersediaan dan paket penjualan yang berlaku.';
        return $intro."\n\n".$core."\n\n".$note;
    }

    private function deriveType(string $text): string
    {
        $map = [
            'phone' => ['hp','smartphone','iphone','android','telepon','phone'],
            'laptop' => ['laptop','notebook','macbook'],
            'camera' => ['kamera','camera','dslr','mirrorless'],
            'fashion' => ['fashion','pakaian','baju','sepatu','tas','aksesoris'],
            'food' => ['makanan','food','snack','minuman','drink'],
            'health' => ['kesehatan','health','vitamin','obat','supplement'],
            'beauty' => ['kecantikan','beauty','skincare','makeup'],
            'home' => ['rumah','home','furniture','dekorasi','alat rumah'],
            'sport' => ['sport','olahraga','gym','sepeda'],
            'electronics' => ['elektronik','electronics','audio','tv'],
        ];
        foreach ($map as $type => $keywords) {
            foreach ($keywords as $kw) {
                if (str_contains($text, $kw)) return $type;
            }
        }
        return 'generic';
    }
}
