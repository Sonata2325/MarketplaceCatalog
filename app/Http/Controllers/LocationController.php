<?php

namespace App\Http\Controllers;

use App\Models\SellerModel;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function getCities(Request $request)
    {
        $province = $request->get('province');
        
        if (!$province) {
            return response()->json([]);
        }

        $cities = SellerModel::where('pic_province', $province)
            ->whereNotNull('pic_city')
            ->distinct()
            ->orderBy('pic_city')
            ->pluck('pic_city');

        return response()->json($cities);
    }
}
