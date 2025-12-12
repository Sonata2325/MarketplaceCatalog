<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use App\Models\SellerModel;
use App\Services\PdfReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $provinces = SellerModel::distinct()->whereNotNull('pic_province')->orderBy('pic_province')->pluck('pic_province');
        $cities = SellerModel::distinct()->whereNotNull('pic_city')->orderBy('pic_city')->pluck('pic_city');
        $categories = ProductCategory::active()->orderBy('name')->get();

        return view('admin.reports.index', compact('provinces', 'cities', 'categories'));
    }

    public function sellerReport(Request $request, PdfReportService $pdf)
    {
        $filters = $request->only(['status','province','city','from','to']);
        return $pdf->generateSellerReport($filters, $request->user());
    }

    public function sellerByLocationReport(Request $request, PdfReportService $pdf)
    {
        return $pdf->generateSellerByLocationReport($request->get('province'), $request->user());
    }

    public function productRatingReport(Request $request, PdfReportService $pdf)
    {
        $filters = $request->only(['category','province','city']);
        return $pdf->generateProductRatingReport($filters, $request->user());
    }
}

