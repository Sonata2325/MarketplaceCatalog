<?php

namespace App\Services;

use App\Models\Product;
use App\Models\SellerModel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Carbon;

class SellerPdfReportService
{
    protected function render(string $view, array $data, string $filename, string $paper = 'a4', string $orientation = 'portrait')
    {
        $pdf = Pdf::loadView($view, $data)->setPaper($paper, $orientation);
        $pdf->setOptions([
            'isRemoteEnabled' => true,
            'enable_html5_parser' => true,
            'defaultFont' => config('pdf.font', 'DejaVu Sans'),
        ]);
        return $pdf->download($filename);
    }

    public function generateProductStockReport(SellerModel $seller)
    {
        $products = Product::where('seller_id', $seller->id)
            ->with(['category'])
            ->withAvg('approvedRatings','rating')
            ->orderByDesc('stock')
            ->get();
        $data = [
            'title' => 'Laporan Daftar Produk Berdasarkan Stock',
            'generatedAt' => Carbon::now()->format('d M Y H:i'),
            'generatedBy' => $seller->user?->name,
            'seller' => $seller,
            'products' => $products,
        ];
        return $this->render('pdf.seller.product-stock-report', $data, 'product-stock-report.pdf');
    }

    public function generateProductByRatingReport(SellerModel $seller)
    {
        $products = Product::where('seller_id', $seller->id)
            ->with(['category'])
            ->withAvg('approvedRatings','rating')
            ->orderByDesc('approved_ratings_avg_rating')
            ->get();
        $data = [
            'title' => 'Laporan Daftar Produk Berdasarkan Rating',
            'generatedAt' => Carbon::now()->format('d M Y H:i'),
            'generatedBy' => $seller->user?->name,
            'seller' => $seller,
            'products' => $products,
        ];
        return $this->render('pdf.seller.product-by-rating-report', $data, 'product-by-rating-report.pdf');
    }

    public function generateLowStockReport(SellerModel $seller)
    {
        $products = Product::where('seller_id', $seller->id)
            ->with(['category'])
            ->where('stock', '<', 5)
            ->get()
            ->sortBy([
                ['category.name', 'asc'],
                ['name', 'asc'],
            ]);

        $data = [
            'title' => 'Laporan Daftar Produk Segera Dipesan',
            'generatedAt' => Carbon::now()->format('d M Y H:i'),
            'generatedBy' => $seller->user?->name,
            'seller' => $seller,
            'products' => $products,
        ];
        return $this->render('pdf.seller.low-stock-report', $data, 'low-stock-report.pdf');
    }
}
