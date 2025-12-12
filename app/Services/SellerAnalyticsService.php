<?php

namespace App\Services;

use App\Models\Product;
use App\Models\SellerModel;

class SellerAnalyticsService
{
    public function getProductStockData(SellerModel $seller): array
    {
        $products = Product::where('seller_id', $seller->id)->get(['name','stock']);
        return [
            'labels' => $products->pluck('name')->toArray(),
            'values' => $products->pluck('stock')->map(fn($s) => (int) $s)->toArray(),
        ];
    }

    public function getProductRatingData(SellerModel $seller): array
    {
        $products = Product::where('seller_id', $seller->id)->get();
        $labels = [];
        $values = [];
        foreach ($products as $p) {
            $labels[] = $p->name;
            $values[] = (float) ($p->approvedRatings()->avg('rating') ?? 0);
        }
        return ['labels' => $labels, 'values' => $values];
    }

    public function getLowStockProducts(SellerModel $seller, int $threshold = 5): array
    {
        return Product::where('seller_id', $seller->id)
            ->where('stock', '<', $threshold)
            ->orderBy('stock')
            ->get(['id','name','stock'])
            ->toArray();
    }
}
