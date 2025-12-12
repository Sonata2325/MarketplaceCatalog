<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\Storage;

class ImagePlaceholderService
{
    public function generateForProduct(Product $product, int $count = 3): array
    {
        $categorySlug = optional($product->category)->slug ?? 'generic';
        $slug = method_exists($product, 'getAttribute') && $product->getAttribute('slug')
            ? $product->slug
            : \Illuminate\Support\Str::slug($product->name);
        $type = $this->mapType($product->name, $categorySlug);
        [$r, $g, $b] = $this->colorForType($type);
        $paths = [];

        for ($i = 1; $i <= $count; $i++) {
            $jpgFile = "products/{$categorySlug}__{$slug}__{$i}.jpg";
            if (function_exists('imagecreatetruecolor')) {
                $img = imagecreatetruecolor(640, 480);
                $bg = imagecolorallocate($img, $r, $g, $b);
                imagefilledrectangle($img, 0, 0, 640, 480, $bg);

                $white = imagecolorallocate($img, 255, 255, 255);
                $grey = imagecolorallocate($img, 240, 240, 240);
                imagefilledrectangle($img, 0, 420, 640, 480, $grey);
                // Simple text (avoid TTF dependency)
                imagestring($img, 5, 16, 16, strtoupper($type), $white);
                imagestring($img, 4, 16, 44, $this->truncate($product->name, 32), $white);
                imagestring($img, 3, 16, 446, $categorySlug.' • '.$slug, $bg);

                ob_start();
                imagejpeg($img, null, 70); // quality 70
                $binary = ob_get_clean();
                imagedestroy($img);

                Storage::disk('public')->put($jpgFile, $binary);
                if (!Storage::disk('public')->exists($jpgFile)) {
                    $abs = Storage::disk('public')->path($jpgFile);
                    $dir = dirname($abs);
                    if (!is_dir($dir)) @mkdir($dir, 0777, true);
                    @file_put_contents($abs, $binary);
                }
                $this->ensurePublicStorageWrite($jpgFile, $binary);
                $paths[] = $jpgFile;
            } else {
                $svgFile = "products/{$categorySlug}__{$slug}__{$i}.svg";
                $svg = $this->svgPlaceholder($type, $product->name, $categorySlug, $slug, $r, $g, $b);
                Storage::disk('public')->put($svgFile, $svg);
                if (!Storage::disk('public')->exists($svgFile)) {
                    $abs = Storage::disk('public')->path($svgFile);
                    $dir = dirname($abs);
                    if (!is_dir($dir)) @mkdir($dir, 0777, true);
                    @file_put_contents($abs, $svg);
                }
                $this->ensurePublicStorageWrite($svgFile, $svg);
                $paths[] = $svgFile;
            }
        }

        return $paths;
    }

    private function mapType(string $name, string $categorySlug): string
    {
        $n = strtolower($name.' '.$categorySlug);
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
                if (str_contains($n, $kw)) return $type;
            }
        }
        return 'generic';
    }

    private function colorForType(string $type): array
    {
        return match ($type) {
            'phone' => [59, 130, 246],      // blue-500
            'laptop' => [16, 185, 129],     // teal-500
            'camera' => [245, 158, 11],     // amber-500
            'fashion' => [236, 72, 153],    // pink-500
            'food' => [22, 163, 74],        // green-600
            'health' => [217, 119, 6],      // orange-600
            'beauty' => [168, 85, 247],     // purple-500
            'home' => [107, 114, 128],      // gray-500
            'sport' => [234, 88, 12],       // orange-500
            'electronics' => [37, 99, 235], // blue-600
            default => [75, 85, 99],        // gray-600
        };
    }

    private function truncate(string $text, int $len): string
    {
        return mb_strlen($text) > $len ? mb_substr($text, 0, $len-1).'…' : $text;
    }

    private function svgPlaceholder(string $type, string $name, string $categorySlug, string $slug, int $r, int $g, int $b): string
    {
        $title = strtoupper($type);
        $nameT = htmlspecialchars($this->truncate($name, 32));
        $meta = htmlspecialchars($categorySlug.' • '.$slug);
        $bg = sprintf('rgb(%d,%d,%d)', $r, $g, $b);
        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="640" height="480">
  <rect width="640" height="480" fill="$bg" />
  <rect y="420" width="640" height="60" fill="rgb(240,240,240)" />
  <text x="16" y="36" font-family="Arial, sans-serif" font-size="20" fill="white">$title</text>
  <text x="16" y="64" font-family="Arial, sans-serif" font-size="16" fill="white">$nameT</text>
  <text x="16" y="456" font-family="Arial, sans-serif" font-size="14" fill="$bg">$meta</text>
</svg>
SVG;
    }

    private function ensurePublicStorageWrite(string $relativePath, string $contents): void
    {
        $abs = public_path('storage/'.str_replace(['\\','/'], DIRECTORY_SEPARATOR, $relativePath));
        $dir = dirname($abs);
        if (!is_dir($dir)) @mkdir($dir, 0777, true);
        if (!file_exists($abs)) @file_put_contents($abs, $contents);
    }

    // --- Category icon generation (tiny JPEG/SVG) ---
    public function generateIconForCategory(ProductCategory $category, int $size = 64): string
    {
        $slug = $category->slug ?? \Illuminate\Support\Str::slug($category->name);
        $type = $this->mapType($category->name, $slug);
        [$r, $g, $b] = $this->colorForType($type);
        $letter = strtoupper(mb_substr($category->name, 0, 1));
        $fileJpg = "categories/{$slug}.jpg";
        $fileSvg = "categories/{$slug}.svg";

        if (function_exists('imagecreatetruecolor')) {
            $img = imagecreatetruecolor($size, $size);
            $bg = imagecolorallocate($img, $r, $g, $b);
            imagefilledrectangle($img, 0, 0, $size, $size, $bg);
            $white = imagecolorallocate($img, 255, 255, 255);
            // Simple centered letter without TTF: place roughly middle
            $font = 5; // built-in
            $textW = imagefontwidth($font);
            $textH = imagefontheight($font);
            $x = (int) max(4, ($size/2) - ($textW*1.5));
            $y = (int) max(4, ($size/2) - ($textH/2));
            imagestring($img, $font, $x, $y, $letter, $white);

            ob_start();
            imagejpeg($img, null, 60); // tiny quality
            $binary = ob_get_clean();
            imagedestroy($img);

            Storage::disk('public')->put($fileJpg, $binary);
            $this->ensurePublicStorageWrite($fileJpg, $binary);
            return $fileJpg;
        }

        $svg = $this->svgCategoryIcon($letter, $r, $g, $b, $size);
        Storage::disk('public')->put($fileSvg, $svg);
        $this->ensurePublicStorageWrite($fileSvg, $svg);
        return $fileSvg;
    }

    private function svgCategoryIcon(string $letter, int $r, int $g, int $b, int $size): string
    {
        $bg = sprintf('rgb(%d,%d,%d)', $r, $g, $b);
        $fs = max(14, (int)($size*0.35));
        $cx = (int)($size/2);
        $cy = (int)($size/2 + $fs*0.35);
        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="$size" height="$size">
  <rect width="$size" height="$size" rx="8" ry="8" fill="$bg" />
  <text x="$cx" y="$cy" text-anchor="middle" font-family="Arial, sans-serif" font-size="$fs" fill="white">$letter</text>
</svg>
SVG;
    }
}
