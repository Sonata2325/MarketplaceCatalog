<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Enums\SellerStatus;

class EnsureSellerIsApproved
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Jika user bukan seller, biarkan (middleware 'seller' lain yang akan handle atau 403)
        // Disini kita asumsi user punya relasi seller
        if ($user && $user->seller) {
            if ($user->seller->status === SellerStatus::PENDING->value) {
                return response()->view('seller.pending_approval');
            }
            
            // Jika status Rejected, harusnya akun dihapus, tapi untuk safety:
            if ($user->seller->status === SellerStatus::REJECTED->value) {
                Auth::logout();
                return redirect()->route('login')->with('error', 'Akun seller Anda telah ditolak.');
            }

            // Jika Active, lanjut
            if ($user->seller->status === SellerStatus::ACTIVE->value) {
                return $next($request);
            }
        }

        return $next($request);
    }
}
