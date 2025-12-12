<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\SellerModel;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ProductService
{
    public function generateSlug(string $name, ?int $productId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 1;
        while (Product::where('slug', $slug)->when($productId, fn($q) => $q->where('id', '!=', $productId))->exists()) {
            $slug = $base.'-'.$i++;
        }
        return $slug;
    }

    public function createProduct(array $data, SellerModel $seller): Product
    {
        return DB::transaction(function () use ($data, $seller) {
            $slug = $this->generateSlug($data['name']);
            $product = Product::create([
                'seller_id' => $seller->id,
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'slug' => $slug,
                'description' => $data['description'],
                'price' => $data['price'],
                'stock' => $data['stock'],
                'weight' => $data['weight'],
                'condition' => $data['condition'],
                'min_order' => $data['min_order'] ?? 1,
                'sku' => $data['sku'] ?? null,
                'is_active' => true,
                'view_count' => 0,
                'sold_count' => 0,
                'published_at' => now(),
            ]);
            return $product;
        });
    }

    public function updateProduct(Product $product, array $data): Product
    {
        $slug = $this->generateSlug($data['name'], $product->id);
        $product->update([
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'],
            'price' => $data['price'],
            'stock' => $data['stock'],
            'weight' => $data['weight'],
            'condition' => $data['condition'],
            'min_order' => $data['min_order'] ?? $product->min_order,
            'sku' => $data['sku'] ?? $product->sku,
        ]);
        return $product;
    }

    public function uploadImages(Product $product, array $images, ImageUploadService $uploader): void
    {
        $order = ($product->images()->max('order') ?? 0) + 1;
        foreach ($images as $idx => $file) {
            $stored = $uploader->upload($file, 'products');
            ProductImage::create([
                'product_id' => $product->id,
                'path' => $stored,
                'is_primary' => $idx === 0 && !$product->images()->exists(),
                'order' => $order + $idx,
            ]);
        }
    }

    public function deleteImage(ProductImage $image, ImageUploadService $uploader): void
    {
        if ($image->path ?? $image->image_path) {
            $uploader->delete($image->path ?? $image->image_path);
        }
        $image->delete();
    }
}
