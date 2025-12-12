<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\SellerModel;
use App\Services\FilterService;

class CategoryController extends Controller
{
    public function show(string $slug, FilterService $filters)
    {
        $category = ProductCategory::where('slug', $slug)->firstOrFail();

        $query = Product::with(['images','seller'])
            ->where('category_id', $category->id)
            ->where('is_active', true);

        // Fetch filter options
        $provinces = SellerModel::distinct()->whereNotNull('pic_province')->orderBy('pic_province')->pluck('pic_province');
        $cities = SellerModel::distinct()->whereNotNull('pic_city')->orderBy('pic_city')->pluck('pic_city');

        $filters->applyFilters($query, []);

        $products = $query->paginate(20)->withQueryString();

        $breadcrumb = [];
        $cur = $category;
        while ($cur) {
            $breadcrumb[] = $cur;
            $cur = $cur->parent;
        }
        $breadcrumb = array_reverse($breadcrumb);

        return view('category.show', compact('category','products','breadcrumb','provinces','cities'));
    }
}

