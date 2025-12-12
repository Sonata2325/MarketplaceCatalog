<?php

namespace App\Http\Controllers;

use App\Models\SellerModel;
use App\Models\Product;
use Illuminate\Http\Request;

class SellerStoreController extends Controller
{
    public function show(int $id, Request $request)
    {
        $seller = SellerModel::with('user')->findOrFail($id);
        $query = Product::with(['images','category'])
            ->where('seller_id', $seller->id)
            ->where('is_active', true);

        if ($request->filled('q')) {
            $q = $request->get('q');
            $query->where('name', 'like', "%$q%");
        }

        $products = $query->paginate(20)->withQueryString();
        return view('seller.store', compact('seller','products'));
    }
}

