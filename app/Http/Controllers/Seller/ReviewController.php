<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\RatingComment;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $seller = $request->user()->sellerProfile;
        $query = RatingComment::with(['product','user'])
            ->whereHas('product', function ($q) use ($seller) {
                $q->where('seller_id', $seller->id);
            });

        if ($request->filled('rating')) {
            $query->where('rating', $request->integer('rating'));
        }
        if ($request->filled('product')) {
            $query->where('product_id', $request->integer('product'));
        }

        $reviews = $query->orderByDesc('id')->paginate(20)->withQueryString();
        $approvedQuery = $query->clone()->approved();
        $avgRating = (float) $approvedQuery->clone()->avg('rating');
        $totalReviews = (int) $approvedQuery->clone()->count();
        return view('seller.reviews.index', compact('reviews','avgRating','totalReviews'));
    }

    public function show(RatingComment $review)
    {
        $review->load(['product','user']);
        return view('seller.reviews.show', compact('review'));
    }
}
