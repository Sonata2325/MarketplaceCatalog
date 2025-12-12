<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request, \App\Services\AuthRedirectService $redirects): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
        }

        if ($request->user()->markEmailAsVerified()) {
            event(new Verified($request->user()));
            $user = $request->user();
            $user->is_verified = true;
            $user->save();
            $profile = $user->sellerProfile;
            if ($profile) {
                $profile->is_active = true;
                $profile->approval_status = 'approved';
                $profile->save();
            }
        }

        return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
    }
}
