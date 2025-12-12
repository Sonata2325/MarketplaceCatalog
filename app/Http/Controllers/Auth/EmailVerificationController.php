<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\SellerVerificationMail;
use App\Models\VerificationToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class EmailVerificationController extends Controller
{
    public function resendVerification(Request $request)
    {
        $user = $request->user();
        if ($user->isVerified()) {
            return back()->with('status', 'Akun Anda sudah terverifikasi.');
        }

        $token = Str::uuid()->toString();
        $verification = VerificationToken::create([
            'user_id' => $user->id,
            'token' => $token,
            'type' => 'email_verification',
            'expires_at' => now()->addHours(24),
        ]);

        $verificationUrl = route('seller.verify', ['token' => $verification->token]);
        Mail::to($user->email)->send(new SellerVerificationMail($user, $verificationUrl));

        return back()->with('status', 'Email verifikasi telah dikirim ulang.');
    }

    public function checkVerificationStatus(Request $request)
    {
        $user = $request->user();
        return response()->json([
            'verified' => $user->isVerified(),
        ]);
    }
}