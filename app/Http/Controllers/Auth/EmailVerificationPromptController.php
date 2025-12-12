<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationPromptController extends Controller
{
    /**
     * Display the email verification prompt.
     */
    public function __invoke(Request $request, \App\Services\AuthRedirectService $redirects): RedirectResponse|View
    {
        if ($request->user()->hasVerifiedEmail()) {
            $target = $redirects->targetRoute($request->user());
            return redirect()->intended($target);
        }
        return view('auth.verify-email');
    }
}
