<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\SellerModel;
use App\Services\FilterService;
use App\Services\SearchService;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request, FilterService $filters)
    {
        $query = Product::with(['category','seller','images'])
            ->where('is_active', true);

        // Fetch filter options
        $provinces = SellerModel::distinct()->whereNotNull('pic_province')->orderBy('pic_province')->pluck('pic_province');
        $cities = SellerModel::distinct()->whereNotNull('pic_city')->orderBy('pic_city')->pluck('pic_city');

        $filters->applyFilters($query, [
            'category' => $request->get('category'),
            'city' => $request->get('city'),
            'province' => $request->get('province'),
            'price_min' => $request->get('price_min'),
            'price_max' => $request->get('price_max'),
            'condition' => $request->get('condition'),
            'sort' => $request->get('sort', 'newest'), // Default sort
        ]);

        $products = $query->paginate(20)->withQueryString();

        $categories = ProductCategory::active()->orderBy('order')->get();
        $priceRanges = $filters->getPriceRanges();

        return view('catalog.index', compact('products','categories','priceRanges','provinces','cities'));
    }

    public function show(string $slug)
    {
        $product = Product::with(['category','seller','images','ratings.user'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $product->incrementViewCount();

        $related = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->with(['images','seller'])
            ->limit(8)->get();

        $ratings = $product->ratings()->approved()->with('user')->paginate(10);

        return view('catalog.show', compact('product','related','ratings'));
    }

    public function search(Request $request, SearchService $search, FilterService $filters)
    {
        $keyword = (string) $request->get('q', '');
        $results = $search->searchProducts($keyword, [
            'category' => $request->get('category'),
            'city' => $request->get('city'),
            'province' => $request->get('province'),
            'price_min' => $request->get('price_min'),
            'price_max' => $request->get('price_max'),
            'condition' => $request->get('condition'),
            'sort' => $request->get('sort'),
        ]);

        $categories = \App\Models\ProductCategory::active()->orderBy('order')->get();
        $provinces = SellerModel::distinct()->whereNotNull('pic_province')->orderBy('pic_province')->pluck('pic_province');
        $cities = SellerModel::distinct()->whereNotNull('pic_city')->orderBy('pic_city')->pluck('pic_city');
        $priceRanges = $filters->getPriceRanges();

        return view('catalog.search', [
            'keyword' => $keyword,
            'products' => $results,
            'categories' => $categories,
            'provinces' => $provinces,
            'cities' => $cities,
            'priceRanges' => $priceRanges,
        ]);
    }
}
