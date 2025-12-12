<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\RatingComment;
use App\Models\SellerModel;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class PdfReportService
{
    protected function render(string $view, array $data, string $filename, string $paper = 'a4', string $orientation = 'portrait')
    {
        ini_set('memory_limit', '512M');
        set_time_limit(300); // 5 minutes

        $pdf = Pdf::loadView($view, $data)->setPaper($paper, $orientation);
        $pdf->setOptions([
            'isRemoteEnabled' => true,
            'enable_html5_parser' => true,
            'defaultFont' => config('pdf.font', 'DejaVu Sans'),
        ]);
        return $pdf->download($filename);
    }

    public function generateSellerReport(array $filters = [], ?User $user = null)
    {
        $query = SellerModel::query()->with('user');
        if ($status = Arr::get($filters, 'status')) {
            if ($status === 'active') $query->where('is_active', true);
            if ($status === 'inactive') $query->where('is_active', false);
        }
        if ($province = Arr::get($filters, 'province')) {
            $query->where('pic_province', 'like', "%$province%");
        }
        if ($city = Arr::get($filters, 'city')) {
            $query->where('pic_city', 'like', "%$city%");
        }
        $from = Arr::get($filters, 'from');
        $to = Arr::get($filters, 'to');
        if ($from) $query->whereDate('created_at', '>=', $from);
        if ($to) $query->whereDate('created_at', '<=', $to);

        $sellers = $query->orderByDesc('is_active')
            ->orderBy('store_name')
            ->get();
        $activeCount = (clone $query)->where('is_active', true)->count();
        $inactiveCount = (clone $query)->where('is_active', false)->count();

        $data = [
            'title' => 'Laporan Daftar Penjual',
            'generatedAt' => Carbon::now()->format('d M Y H:i'),
            'generatedBy' => $user ? $user->name : null,
            'sellers' => $sellers,
            'activeCount' => $activeCount,
            'inactiveCount' => $inactiveCount,
        ];

        return $this->render('pdf.admin.seller-report', $data, 'seller-report.pdf');
    }

    public function generateSellerByLocationReport(?string $province = null, ?User $user = null)
    {
        $query = SellerModel::query();
        if ($province) $query->where('pic_province', 'like', "%$province%");
        
        // Group by Province -> City -> District
        $sellers = $query->orderBy('pic_province')
            ->orderBy('pic_city')
            ->orderBy('pic_district')
            ->orderBy('store_name')
            ->get();
            
        // First group by Province
        $grouped = $sellers->groupBy('pic_province')->map(function ($provinceSellers) {
            // Then group by City
            return $provinceSellers->groupBy('pic_city')->map(function ($citySellers) {
                // Then group by District
                return $citySellers->groupBy('pic_district');
            });
        });

        $data = [
            'title' => 'Laporan Penjual per Lokasi',
            'generatedAt' => Carbon::now()->format('d M Y H:i'),
            'generatedBy' => $user ? $user->name : null,
            'grouped' => $grouped,
        ];
        return $this->render('pdf.admin.seller-by-location-report', $data, 'seller-by-location.pdf');
    }

    public function generateProductRatingReport(array $filters = [], ?User $user = null)
    {
        // SRS-MartPlace-11: Laporan Daftar Produk Berdasarkan Rating
        // Lists individual ratings to show "Propinsi pemberi rating"
        $query = RatingComment::query()
            ->with(['product.category', 'product.seller'])
            ->where('is_approved', true);

        if ($categorySlug = Arr::get($filters, 'category')) {
            $query->whereHas('product.category', fn($q) => $q->where('slug', $categorySlug));
        }
        if ($province = Arr::get($filters, 'province')) {
            $query->whereHas('product.seller', fn($q) => $q->where('pic_province', 'like', "%$province%"));
        }
        if ($city = Arr::get($filters, 'city')) {
            $query->whereHas('product.seller', fn($q) => $q->where('pic_city', 'like', "%$city%"));
        }
        
        $ratings = $query->orderByDesc('rating')->get();

        $data = [
            'title' => 'Laporan Daftar Produk Berdasarkan Rating',
            'generatedAt' => Carbon::now()->format('d M Y H:i'),
            'generatedBy' => $user ? $user->name : null,
            'ratings' => $ratings,
        ];
        return $this->render('pdf.admin.product-rating-report', $data, 'product-rating-report.pdf', 'a4', 'portrait');
    }
}
