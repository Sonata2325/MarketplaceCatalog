<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AnalyticsService;

class DashboardController extends Controller
{
    public function index(AnalyticsService $analytics)
    {
        $productsByCategory = $analytics->getProductsByCategory();
        $sellersByLocation = $analytics->getSellersByLocation();
        $userStats = $analytics->getUserStatistics();
        $growth = $analytics->getGrowthTrends('monthly');

        return view('admin.dashboard', compact('productsByCategory','sellersByLocation','userStats','growth'));
    }

    public function getProductsByCategoryData(AnalyticsService $analytics)
    {
        return response()->json($analytics->getProductsByCategory());
    }

    public function getSellersByLocationData(AnalyticsService $analytics)
    {
        return response()->json($analytics->getSellersByLocation());
    }
}

