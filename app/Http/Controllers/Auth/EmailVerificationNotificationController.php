<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    /**
     * Send a new email verification notification.
     */
    public function store(Request $request, \App\Services\AuthRedirectService $redirects): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            $target = $redirects->targetRoute($request->user());
            return redirect()->intended($target);
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'verification-link-sent');
    }
}
