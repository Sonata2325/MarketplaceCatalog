<?php

namespace App\Services;

use App\Models\User;

class AuthRedirectService
{
    /**
     * Determine the best post-login/dashboard route for a user.
     */
    public function targetRoute(User $user): string
    {
        if ($user->isAdmin()) {
            return route('admin.dashboard', absolute: false);
        }

        if ($user->isSeller()) {
            $profile = $user->sellerProfile;
            $approved = ($profile->approval_status ?? null) === 'approved';
            // If seller profile exists and is active or approved, go to seller dashboard.
            if ($profile && ( ($profile->is_active ?? false) || $approved )) {
                return route('seller.dashboard', absolute: false);
            }
            // Otherwise, lead them to pending page.
            return route('seller.pending', absolute: false);
        }

        // Default for visitors or other roles: go to public home.
        return route('home', absolute: false);
    }
}
