<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;

class ProductImageController extends Controller
{
    public function store(Request $request, Product $product, ImageUploadService $uploader)
    {
        $request->validate([
            'image' => ['required','image','mimes:jpg,jpeg,png','max:2048'],
        ]);
        $stored = $uploader->upload($request->file('image'), 'products');
        $order = ($product->images()->max('order') ?? 0) + 1;

        ProductImage::create([
            'product_id' => $product->id,
            'path' => $stored,
            'order' => $order,
            'is_primary' => false,
        ]);
        return back()->with('status', 'Gambar ditambahkan.');
    }

    public function destroy(ProductImage $image, ImageUploadService $uploader)
    {
        $uploader->delete($image->image_path ?? $image->path);
        $image->delete();
        return back()->with('status', 'Gambar dihapus.');
    }

    public function setPrimary(ProductImage $image)
    {
        ProductImage::where('product_id', $image->product_id)->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);
        return back()->with('status', 'Gambar utama diperbarui.');
    }

    public function reorder(Request $request, Product $product)
    {
        $request->validate([
            'orders' => ['required','array'],
            'orders.*.id' => ['required','integer'],
            'orders.*.order' => ['required','integer'],
        ]);
        foreach ($request->input('orders') as $o) {
            ProductImage::where('product_id', $product->id)->where('id', $o['id'])->update(['order' => $o['order']]);
        }
        return back()->with('status', 'Urutan gambar diperbarui.');
    }
}
