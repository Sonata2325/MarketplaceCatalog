<?php

namespace App\Http\Controllers;

use App\Http\Requests\SellerRegistrationRequest;
use App\Models\SellerModel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SellerController extends Controller
{
    public function create()
    {
        return view('auth.seller-register');
    }

    public function store(SellerRegistrationRequest $request)
    {
        $data = $request->validated();

        // Check if user exists
        $existingUser = User::where('email', $data['email'])->first();

        if ($existingUser) {
            // Check if user is a seller and status is REJECTED
            $sellerProfile = $existingUser->sellerProfile;
            
            if ($sellerProfile && $sellerProfile->status === \App\Enums\SellerStatus::REJECTED->value) {
                // Allow re-registration (Update)
                DB::transaction(function () use ($data, $request, $existingUser, $sellerProfile) {
                    // Update User
                    $existingUser->update([
                        'name' => $data['name'],
                        'password' => bcrypt($data['password']),
                    ]);

                    // Update Seller Profile
                    $sellerData = [
                        'store_name' => $data['store_name'],
                        'store_description' => $data['store_description'] ?? null,
                        'pic_name' => $data['name'],
                        'pic_phone' => $data['pic_phone'],
                        'pic_street' => $data['pic_street'],
                        'pic_rt' => $data['pic_rt'] ?? null,
                        'pic_rw' => $data['pic_rw'] ?? null,
                        'pic_village' => $data['pic_village'] ?? null,
                        'pic_district' => $data['pic_district'],
                        'pic_city' => $data['pic_city'],
                        'pic_province' => $data['pic_province'],
                        'postal_code' => $data['postal_code'] ?? null,
                        'pic_ktp_number' => $data['pic_ktp_number'],
                        'npwp_number' => $data['npwp_number'] ?? null,
                        'bank_name' => $data['bank_name'],
                        'bank_account_number' => $data['bank_account_number'],
                        'status' => \App\Enums\SellerStatus::PENDING->value,
                        'is_active' => false,
                        'rejection_reason' => null, // Clear previous rejection reason
                    ];

                    if ($request->hasFile('pic_ktp_file')) {
                        $sellerData['pic_ktp_file_path'] = $request->file('pic_ktp_file')->store('sellers/ktp', 'public');
                    }
                    if ($request->hasFile('pic_photo')) {
                        $sellerData['pic_photo_path'] = $request->file('pic_photo')->store('sellers/pic', 'public');
                    }

                    $sellerProfile->update($sellerData);
                });

                if ($request->expectsJson()) {
                    return response()->json([
                        'status' => 'ok',
                        'redirect' => route('dashboard'),
                    ]);
                }
                
                // Auto login the user to show the dashboard status
                auth()->login($existingUser);
                return redirect()->route('dashboard')->with('status', 'Pendaftaran ulang berhasil. Menunggu verifikasi admin.');

            } else {
                // Email exists and NOT rejected (Active or Pending)
                return back()->withErrors(['email' => 'Email sudah terdaftar.']);
            }
        }

        // New Registration
        DB::transaction(function () use ($data, $request) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => bcrypt($data['password']),
                'role' => 'seller',
                'is_verified' => false, // Email verification
            ]);

            $sellerData = [
                'user_id' => $user->id,
                'store_name' => $data['store_name'],
                'slug' => Str::slug($data['store_name']) . '-' . Str::lower(Str::random(5)),
                'store_description' => $data['store_description'] ?? null,
                'pic_name' => $user->name,
                'pic_phone' => $data['pic_phone'],
                'pic_email' => $user->email,
                'pic_street' => $data['pic_street'],
                'pic_rt' => $data['pic_rt'] ?? null,
                'pic_rw' => $data['pic_rw'] ?? null,
                'pic_village' => $data['pic_village'] ?? null,
                'pic_district' => $data['pic_district'],
                'pic_city' => $data['pic_city'],
                'pic_province' => $data['pic_province'],
                'postal_code' => $data['postal_code'] ?? null,
                'pic_ktp_number' => $data['pic_ktp_number'],
                'npwp_number' => $data['npwp_number'] ?? null,
                'bank_name' => $data['bank_name'],
                'bank_account_number' => $data['bank_account_number'],
                'status' => \App\Enums\SellerStatus::PENDING->value,
                'is_active' => false,
            ];

            if ($request->hasFile('pic_ktp_file')) {
                $sellerData['pic_ktp_file_path'] = $request->file('pic_ktp_file')->store('sellers/ktp', 'public');
            }
            if ($request->hasFile('pic_photo')) {
                $sellerData['pic_photo_path'] = $request->file('pic_photo')->store('sellers/pic', 'public');
            }

            SellerModel::create($sellerData);
            
            // Note: Removed SellerVerificationMail/Token creation as per new flow requirement.
            // Admin verification is now the primary gate.
            
            // Auto login
            auth()->login($user);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'ok',
                'redirect' => route('dashboard'),
            ]);
        }
        return redirect()->route('dashboard')->with('status', 'Pendaftaran berhasil. Menunggu verifikasi admin.');
    }

    public function show(string $id)
    {
        $seller = SellerModel::with('user')->findOrFail($id);
        
        $products = \App\Models\Product::with(['images','category'])
            ->where('seller_id', $seller->id)
            ->where('is_active', true)
            ->paginate(20);

        return view('seller.store', compact('seller', 'products'));
    }
}
