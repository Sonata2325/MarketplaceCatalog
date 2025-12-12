<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureSeller
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (!$user || !$user->isSeller()) {
            return redirect()->route('login')->with('status', 'Anda harus login sebagai seller.');
        }

        $profile = $user->sellerProfile;
        $approval = $profile->approval_status ?? null;
        if (!$profile || (!($profile->is_active ?? false) && ($approval !== 'approved'))) {
            return redirect()->route('dashboard')->with('status', 'Akun seller Anda belum diaktifkan oleh admin.');
        }

        return $next($request);
    }
}
