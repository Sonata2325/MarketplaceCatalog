<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\RatingComment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class RatingCommentSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $provinces = ['DKI Jakarta', 'Jawa Barat', 'Jawa Tengah', 'Jawa Timur', 'Banten'];
        $products = Product::active()->get();
        $users = User::where('role', 'visitor')->get();

        // Tambah visitor jika kurang
        if ($users->count() < 100) {
            foreach (range(1, 100 - $users->count()) as $i) {
                $users->push(User::firstOrCreate(
                    ['email' => 'visitor.extra'.$i.'@marketplace.com'],
                    ['name' => 'Visitor Extra '.$i, 'password' => bcrypt('password'), 'role' => 'visitor']
                ));
            }
        }

        $count = 0;
        foreach ($products as $product) {
            $type = $this->deriveType(strtolower(($product->category->name ?? '').' '.($product->category->slug ?? '')));
            $reviewers = $users->random(min(5, $users->count()));
            foreach ($reviewers as $user) {
                $rating = $faker->biasedNumberBetween(1, 5, function ($x) { return $x < 4 ? 0.2 : 0.8; });
                $exists = RatingComment::where('product_id', $product->id)->where('user_id', $user->id)->exists();
                if ($exists) continue;

                RatingComment::create([
                    'product_id' => $product->id,
                    'user_id' => $user->id,
                    'rating' => $rating,
                    'province' => $faker->randomElement($provinces),
                    'comment' => $this->generateReviewText($type, $product->name, $rating, $faker),
                    'is_approved' => true,
                    'helpful_count' => $faker->numberBetween(0, 10),
                ]);
                $count++;
                if ($count >= 500) break 2;
            }
        }
    }

    private function generateReviewText(string $type, string $productName, int $rating, \Faker\Generator $faker): string
    {
        $posBase = [
            'phone' => 'Layar nyaman dilihat dan performanya lancar. Baterai cukup awet untuk pemakaian harian.',
            'laptop' => 'Performa stabil untuk kerja dan belajar. Keyboard nyaman dipakai dan tidak cepat panas.',
            'camera' => 'Hasil foto tajam dengan pengaturan yang mudah. Cocok untuk pemula.',
            'fashion' => 'Bahan terasa nyaman dan jahitan rapi. Cocok dipakai harian.',
            'food' => 'Rasa seimbang dan kemasan rapi. Sesuai deskripsi.',
            'health' => 'Produk mendukung gaya hidup sehat sesuai petunjuk. Tidak ada keluhan.',
            'beauty' => 'Tekstur ringan dan mudah meresap. Nyaman untuk penggunaan rutin.',
            'home' => 'Fungsional dan mudah digunakan. Kualitas sesuai harapan.',
            'sport' => 'Nyaman digunakan saat latihan. Kualitas material terasa baik.',
            'electronics' => 'Mudah digunakan dan fungsi berjalan baik. Pengemasan aman.',
            'generic' => 'Produk sesuai deskripsi dan kualitasnya baik. Pengiriman aman.',
        ];
        $negBase = [
            'phone' => 'Performa kurang stabil dan baterai cepat habis pada pemakaian berat. Butuh peningkatan.',
            'laptop' => 'Kadang terasa lambat dan kipas cukup berisik. Perlu penyesuaian penggunaan.',
            'camera' => 'Hasil foto kurang konsisten di kondisi gelap. Butuh pencahayaan yang baik.',
            'fashion' => 'Ukuran kurang pas dan bahan terasa tipis bagi sebagian orang.',
            'food' => 'Rasa tidak konsisten dan kemasan perlu ditingkatkan.',
            'health' => 'Efek kurang terasa. Perlu konsultasi sesuai kebutuhan masing-masing.',
            'beauty' => 'Kurang cocok di kulit saya. Perlu uji coba lebih lama.',
            'home' => 'Fungsi dasar berjalan tetapi kualitas material biasa saja.',
            'sport' => 'Kurang nyaman untuk sesi latihan panjang. Perlu material lebih baik.',
            'electronics' => 'Penggunaan awal terasa membingungkan dan kualitas suara standar.',
            'generic' => 'Kualitas biasa saja dan tidak istimewa. Pengemasan standar.',
        ];

        $nameExact = $productName; // gunakan nama persis dari database
        $base = $rating >= 4 ? $posBase[$type] : ($rating <= 2 ? $negBase[$type] : 'Produk sesuai deskripsi dengan kualitas standar. Tidak ada masalah berarti.');
        $closing = $rating >= 4 ? 'Sesuai deskripsi dan layak dibeli.' : ($rating <= 2 ? 'Harap disesuaikan ekspektasi sebelum membeli.' : 'Masih bisa diterima untuk pemakaian harian.');

        // 2 kalimat, relevan, bahasa Indonesia baik
        return "$nameExact: $base $closing";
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
