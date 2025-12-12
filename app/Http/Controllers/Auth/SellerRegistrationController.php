<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\SellerRegistrationRequest;
use App\Mail\SellerVerificationMail;
use App\Models\SellerModel;
use App\Models\User;
use App\Models\VerificationToken;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Enums\SellerStatus;

class SellerRegistrationController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.seller-register');
    }

    public function register(SellerRegistrationRequest $request)
    {
        $data = $request->validated();

        $user = null;

        DB::transaction(function () use (&$user, $data, $request) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => bcrypt($data['password']),
                'role' => 'seller',
                'is_verified' => false,
            ]);

            $ktpPath = null;
            if ($request->hasFile('pic_ktp_file')) {
                $ktpPath = $request->file('pic_ktp_file')->store('sellers/ktp', 'public');
            }
            $picPhotoPath = null;
            if ($request->hasFile('pic_photo')) {
                $picPhotoPath = $request->file('pic_photo')->store('sellers/pic', 'public');
            }

            $baseSlug = Str::slug($data['store_name']);
            $slug = $baseSlug;
            $i = 2;
            while (SellerModel::where('slug', $slug)->exists()) {
                $slug = $baseSlug.'-'.$i;
                $i++;
            }

            SellerModel::create([
                'user_id' => $user->id,
                'store_name' => $data['store_name'],
                'slug' => $slug,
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
                'pic_ktp_file_path' => $ktpPath,
                'pic_photo_path' => $picPhotoPath,
                'npwp_number' => $data['npwp_number'] ?? null,
                'bank_name' => $data['bank_name'],
                'bank_account_number' => $data['bank_account_number'],
                'is_active' => false,
                'status' => SellerStatus::PENDING->value,
            ]);

            $token = Str::uuid()->toString();
            $verification = VerificationToken::create([
                'user_id' => $user->id,
                'token' => $token,
                'type' => 'email_verification',
                'expires_at' => now()->addHours(24),
            ]);

            $verificationUrl = route('seller.verify', ['token' => $verification->token]);
            Mail::to($user->email)->send(new SellerVerificationMail($user, $verificationUrl));
        });

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'ok',
                'redirect' => route('verification.notice'),
            ]);
        }
        return view('auth.verification-notice');
    }

    public function verify($token)
    {
        $verification = VerificationToken::valid()->where('token', $token)->first();
        if (!$verification) {
            return redirect()->route('login')->with('status', 'Token verifikasi tidak valid atau sudah kadaluarsa.');
        }

        $user = $verification->user;
        if (!$user->hasVerifiedEmail()) {
            if ($user->markEmailAsVerified()) {
                event(new Verified($user));
            }
        }
        $user->is_verified = true;
        $user->verification_token = $verification->token;
        $user->save();

        // Otomatis aktivasi seller profile setelah email diverifikasi (untuk memudahkan akses)
        $profile = $user->sellerProfile;
        if ($profile) {
            $profile->is_active = true;
            $profile->approval_status = 'approved';
            $profile->save();
        }

        $verification->markAsUsed();

        return view('auth.verification-success');
    }
}
