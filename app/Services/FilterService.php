<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;

class FilterService
{
    public function applyFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['category'])) {
            if (is_numeric($filters['category'])) {
                $query->where('category_id', (int) $filters['category']);
            } else {
                $query->whereHas('category', function ($q) use ($filters) {
                    $q->where('slug', $filters['category']);
                });
            }
        }

        if (!empty($filters['city'])) {
            $query->whereHas('seller', function ($q) use ($filters) {
                $q->where('pic_city', 'like', '%'.$filters['city'].'%');
            });
        }

        if (!empty($filters['province'])) {
            $query->whereHas('seller', function ($q) use ($filters) {
                $q->where('pic_province', 'like', '%'.$filters['province'].'%');
            });
        }

        $min = $filters['price_min'] ?? null;
        $max = $filters['price_max'] ?? null;
        if ($min !== null) {
            $query->where('price', '>=', (float) $min);
        }
        if ($max !== null) {
            $query->where('price', '<=', (float) $max);
        }

        if (!empty($filters['condition'])) {
            $query->where('condition', $filters['condition']);
        }

        if (!empty($filters['sort'])) {
            switch ($filters['sort']) {
                case 'newest':
                    $query->orderByDesc('id');
                    break;
                case 'price_low_high':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_high_low':
                    $query->orderBy('price', 'desc');
                    break;
                case 'popular':
                    $query->orderBy('view_count', 'desc');
                    break;
                case 'best_rating':
                    $query->withAvg('approvedRatings as avg_rating', 'rating')
                          ->orderBy('avg_rating', 'desc');
                    break;
            }
        }
    }

    public function getPriceRanges(): array
    {
        return [
            ['label' => 'Di bawah 100k', 'min' => null, 'max' => 100000],
            ['label' => '100k - 500k', 'min' => 100000, 'max' => 500000],
            ['label' => '500k - 1jt', 'min' => 500000, 'max' => 1000000],
            ['label' => 'Di atas 1jt', 'min' => 1000000, 'max' => null],
        ];
    }
}
