<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Services\SellerPdfReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        return view('seller.reports.index');
    }

    public function productStockReport(Request $request, SellerPdfReportService $pdf)
    {
        return $pdf->generateProductStockReport($request->user()->sellerProfile);
    }

    public function productByRatingReport(Request $request, SellerPdfReportService $pdf)
    {
        return $pdf->generateProductByRatingReport($request->user()->sellerProfile);
    }

    public function lowStockReport(Request $request, SellerPdfReportService $pdf)
    {
        return $pdf->generateLowStockReport($request->user()->sellerProfile);
    }
}

