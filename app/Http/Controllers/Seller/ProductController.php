<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductStoreRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\SellerModel;
use App\Services\ImageUploadService;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        /** @var SellerModel $seller */
        $seller = $request->user()->sellerProfile;
        $query = Product::where('seller_id', $seller->id)
            ->with(['category','images']);

        // Sorting
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'oldest':
                $query->orderBy('id', 'asc');
                break;
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'stock_asc':
                $query->orderBy('stock', 'asc');
                break;
            case 'stock_desc':
                $query->orderBy('stock', 'desc');
                break;
            case 'newest':
            default:
                $query->orderByDesc('id');
                break;
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->integer('category'));
        }
        if ($request->filled('status')) {
            $query->where('is_active', $request->boolean('status'));
        }
        if ($request->filled('search')) {
            $query->where('name', 'like', '%'.$request->get('search').'%');
        }

        $products = $query->paginate(10)->withQueryString();
        $categories = ProductCategory::active()->orderBy('name')->get();
        return view('seller.products.index', compact('products','categories'));
    }

    public function create(Request $request)
    {
        $categories = ProductCategory::active()->orderBy('name')->get();
        return view('seller.products.create', compact('categories'));
    }

    public function store(ProductStoreRequest $request, ProductService $service, ImageUploadService $uploader)
    {
        $seller = $request->user()->sellerProfile;
        $product = $service->createProduct($request->validated(), $seller);
        $service->uploadImages($product, $request->file('images'), $uploader);
        return redirect()->route('seller.products.index')->with('status', 'Produk berhasil dibuat.');
    }

    public function show(Product $product)
    {
        $product->load(['category','images','ratings']);
        $product->incrementViewCount();
        return view('seller.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = ProductCategory::active()->orderBy('name')->get();
        $product->load(['images']);
        return view('seller.products.edit', compact('product','categories'));
    }

    public function update(ProductUpdateRequest $request, Product $product, ProductService $service, ImageUploadService $uploader)
    {
        $service->updateProduct($product, $request->validated());
        if ($request->hasFile('images')) {
            $service->uploadImages($product, $request->file('images'), $uploader);
        }
        return redirect()->route('seller.products.edit', $product)->with('status', 'Produk diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('seller.products.index')->with('status', 'Produk dihapus (soft delete).');
    }

    public function toggleStatus(Product $product)
    {
        $product->update(['is_active' => !$product->is_active]);
        return back()->with('status', 'Status produk diperbarui.');
    }
}