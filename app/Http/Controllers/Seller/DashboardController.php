<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\SellerAnalyticsService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request, SellerAnalyticsService $analytics)
    {
        $seller = $request->user()->sellerProfile;
        $totalProducts = Product::where('seller_id', $seller->id)->count();
        $totalStock = (int) Product::where('seller_id', $seller->id)->sum('stock');
        $avgRating = (float) Product::where('seller_id', $seller->id)->withAvg('approvedRatings', 'rating')->pluck('approved_ratings_avg_rating')->avg() ?? 0;
        $totalReviews = (int) Product::where('seller_id', $seller->id)->withCount('approvedRatings')->pluck('approved_ratings_count')->sum();

        $lowStock = $analytics->getLowStockProducts($seller, 5);

        return view('seller.dashboard', compact('totalProducts','totalStock','avgRating','totalReviews','lowStock'));
    }

    public function getProductStocksData(Request $request, SellerAnalyticsService $analytics)
    {
        return response()->json($analytics->getProductStockData($request->user()->sellerProfile));
    }

    public function getProductRatingsData(Request $request, SellerAnalyticsService $analytics)
    {
        return response()->json($analytics->getProductRatingData($request->user()->sellerProfile));
    }
}
