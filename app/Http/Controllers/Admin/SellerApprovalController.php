<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\SellerAccountActivatedMail;
use App\Mail\SellerRegistrationRejectedMail;
use App\Models\SellerModel;
use App\Enums\SellerStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SellerApprovalController extends Controller
{
    public function index()
    {
        $pending = SellerModel::where('status', SellerStatus::PENDING->value)->with('user')->orderByDesc('id')->paginate(15);
        $approved = SellerModel::where('status', SellerStatus::ACTIVE->value)->with('user')->orderByDesc('verified_at')->paginate(10);
        $rejected = SellerModel::where('status', SellerStatus::REJECTED->value)->with('user')->orderByDesc('id')->paginate(10);
        return view('admin.sellers.index', compact('pending','approved','rejected'));
    }

    public function show(SellerModel $seller)
    {
        $seller->load('user');
        return view('admin.sellers.show', compact('seller'));
    }

    public function approve(SellerModel $seller)
    {
        $seller->is_active = true;
        $seller->status = SellerStatus::ACTIVE->value;
        $seller->verified_at = now();
        $seller->rejection_reason = null;
        $seller->save();

        if ($seller->user) {
            if (!$seller->user->hasVerifiedEmail()) {
                $seller->user->markEmailAsVerified();
            }
            Mail::to($seller->user->email)->send(new SellerAccountActivatedMail($seller));
        }

        return redirect()->route('admin.sellers.show', $seller)->with('status', 'Seller disetujui dan email user diverifikasi.');
    }

    public function reject(Request $request, SellerModel $seller)
    {
        $validated = $request->validate([
            'reason' => ['required','string','min:10'],
        ]);

        $user = $seller->user;
        $email = $user ? $user->email : null;
        $storeName = $seller->store_name;
        $picName = $seller->pic_name ?? 'Seller';

        // Send email first
        if ($email) {
            Mail::to($email)->send(new SellerRegistrationRejectedMail($storeName, $picName, $validated['reason']));
        }

        // Delete Seller & User (Clean slate for re-registration)
        $seller->delete();
        
        if ($user) {
            $user->delete();
        }

        return redirect()->route('admin.sellers.index')->with('status', 'Pengajuan seller ditolak dan data akun telah dihapus (agar bisa registrasi ulang).');
    }
}

