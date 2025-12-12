<?php

namespace App\Services;

use App\Models\Product;

class SearchService
{
    public function searchProducts(string $keyword, array $filters)
    {
        $query = Product::with(['category','seller','images'])
            ->where('is_active', true);

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%$keyword%")
                  ->orWhere('description', 'like', "%$keyword%")
                  ->orWhereHas('seller', function ($qs) use ($keyword) {
                      $qs->where('store_name', 'like', "%$keyword%");
                  });
            });
        }

        // reuse FilterService
        app(FilterService::class)->applyFilters($query, $filters);

        return $query->paginate(20)->withQueryString();
    }

    public function getSearchSuggestions(string $keyword): array
    {
        if ($keyword === '') return [];
        $names = Product::where('name', 'like', "%$keyword%")
            ->limit(5)->pluck('name')->toArray();
        $stores = \App\Models\SellerModel::where('store_name', 'like', "%$keyword%")
            ->limit(5)->pluck('store_name')->toArray();
        return array_values(array_unique(array_merge($names, $stores)));
    }
}

