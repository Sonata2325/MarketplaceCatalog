<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\SellerModel;
use App\Models\User;
use Illuminate\Support\Carbon;

class AnalyticsService
{
    public function getProductsByCategory(): array
    {
        $data = Product::selectRaw('category_id, COUNT(*) as total')
            ->where('is_active', true)
            ->groupBy('category_id')
            ->get();
        $labels = [];
        $values = [];
        foreach ($data as $row) {
            $cat = ProductCategory::find($row->category_id);
            $labels[] = $cat?->name ?? 'Unknown';
            $values[] = (int) $row->total;
        }
        return ['labels' => $labels, 'values' => $values];
    }

    public function getSellersByLocation(): array
    {
        $data = SellerModel::selectRaw('pic_province, COUNT(*) as total')
            ->groupBy('pic_province')
            ->orderBy('total', 'desc')
            ->get();
        return [
            'labels' => $data->pluck('pic_province')->map(fn($p) => $p ?? 'Unknown')->toArray(),
            'values' => $data->pluck('total')->map(fn($t) => (int) $t)->toArray(),
        ];
    }

    public function getUserStatistics(): array
    {
        $active = User::where('is_verified', true)->count();
        $inactive = User::where('is_verified', false)->count();
        return ['active' => $active, 'inactive' => $inactive];
    }

    public function getGrowthTrends(string $period = 'monthly'): array
    {
        // Simple user registrations trend for last 12 periods
        $points = [];
        $labels = [];
        $now = Carbon::now();
        if ($period === 'daily') {
            for ($i = 14; $i >= 0; $i--) {
                $day = $now->copy()->subDays($i)->startOfDay();
                $labels[] = $day->format('d M');
                $points[] = User::whereDate('created_at', $day)->count();
            }
        } elseif ($period === 'weekly') {
            for ($i = 12; $i >= 0; $i--) {
                $weekStart = $now->copy()->subWeeks($i)->startOfWeek();
                $labels[] = 'W'.$weekStart->format('W');
                $points[] = User::whereBetween('created_at', [$weekStart, $weekStart->copy()->endOfWeek()])->count();
            }
        } else { // monthly
            for ($i = 11; $i >= 0; $i--) {
                $month = $now->copy()->subMonths($i)->startOfMonth();
                $labels[] = $month->format('M Y');
                $points[] = User::whereBetween('created_at', [$month, $month->copy()->endOfMonth()])->count();
            }
        }
        return ['labels' => $labels, 'values' => $points];
    }
}

