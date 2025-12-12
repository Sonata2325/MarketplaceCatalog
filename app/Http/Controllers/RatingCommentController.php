<?php

namespace App\Http\Controllers;

use App\Http\Requests\RatingCommentRequest;
use App\Http\Requests\GuestRatingCommentRequest;
use App\Models\Product;
use App\Models\RatingComment;
use App\Notifications\NewReviewNotification;
use App\Mail\ReviewActivationMail;
use App\Mail\ReviewSubmittedMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class RatingCommentController extends Controller
{
    use AuthorizesRequests;

    public function store(RatingCommentRequest $request, Product $product)
    {
        $user = $request->user();

        $review = RatingComment::create([
            'product_id' => $product->id,
            'user_id' => $user->id,
            'rating' => $request->integer('rating'),
            'comment' => $request->input('comment'),
            'province' => $request->input('province'),
            'is_approved' => true,
            'helpful_count' => 0,
        ]);

        $sellerUser = optional($product->seller)->user;
        if ($sellerUser) {
            try {
                $sellerUser->notify((new NewReviewNotification($product, $review, $user))->delay(now()->addSeconds(5)));
            } catch (\Throwable $e) {
                Log::warning('Gagal mengirim notifikasi review ke seller: '.$e->getMessage());
            }
        }

        try {
            Mail::to($user->email)->send(new ReviewSubmittedMail($product, $review, $user));
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim email ucapan terima kasih review: '.$e->getMessage());
        }

        return back()->with('status', 'Terima kasih! Review Anda telah dikirim.');
    }

    public function storeGuest(GuestRatingCommentRequest $request, Product $product)
    {
        $email = (string) $request->input('guest_email');
        $name = (string) $request->input('guest_name');
        
        // Pastikan ada user record (role visitor) agar FK user_id tetap valid
        $user = User::firstOrCreate([
            'email' => $email,
        ], [
            'name' => $name,
            'password' => bcrypt(Str::random(16)),
            'role' => 'visitor',
            'is_verified' => false,
        ]);

        $exists = RatingComment::where('product_id', $product->id)
            ->where('guest_email', $email)
            ->exists();
        if ($exists) {
            return back()->with('status', 'Email ini sudah pernah memberikan review untuk produk ini.');
        }

        $review = RatingComment::create([
            'product_id' => $product->id,
            'user_id' => $user->id,
            'rating' => $request->integer('rating'),
            'comment' => $request->input('comment'),
            'province' => $request->input('province'),
            'is_approved' => true,
            'helpful_count' => 0,
            'guest_name' => $name,
            'guest_email' => $email,
            'guest_phone' => null,
        ]);
        
        $sellerUser = optional($product->seller)->user;
        if ($sellerUser) {
            try {
                $sellerUser->notify((new NewReviewNotification($product, $review, $user))->delay(now()->addSeconds(5)));
            } catch (\Throwable $e) {
                Log::warning('Gagal mengirim notifikasi review tamu ke seller: '.$e->getMessage());
            }
        }

        try {
            Mail::to($email)->send(new \App\Mail\GuestReviewThankYouMail($product, $review));
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim email ucapan terima kasih kepada tamu: '.$e->getMessage());
        }

        return back()->with('status', 'Terima kasih! Review Anda telah dikirim.');
    }

    public function activate(string $token)
    {
        $review = RatingComment::where('activation_token', $token)->firstOrFail();
        $review->is_approved = true;
        $review->activated_at = now();
        $review->activation_token = null;
        $review->save();

        // Notify seller setelah aktivasi
        $product = $review->product()->with('seller.user')->first();
        $sellerUser = optional($product->seller)->user;
        if ($sellerUser) {
            $reviewer = $review->user ?: new User(['name' => $review->guest_name]);
            try {
                $sellerUser->notify((new NewReviewNotification($product, $review, $reviewer))->delay(now()->addSeconds(3)));
            } catch (\Throwable $e) {
                Log::warning('Gagal mengirim notifikasi review aktivasi ke seller: '.$e->getMessage());
            }
        }

        return redirect()->route('products.show', $product->slug)
            ->with('status', 'Review Anda telah diaktivasi dan ditampilkan.');
    }

    public function update(Request $request, RatingComment $review)
    {
        $this->authorize('update', $review);
        $validated = $request->validate([
            'rating' => ['required','integer','between:1,5'],
            'comment' => ['nullable','string','min:10','max:1000'],
        ]);
        $review->update($validated);
        return back()->with('status', 'Review diperbarui.');
    }

    public function destroy(RatingComment $review)
    {
        $this->authorize('delete', $review);
        $review->delete();
        return back()->with('status', 'Review dihapus.');
    }

    public function markHelpful(RatingComment $review)
    {
        $user = Auth::user();
        if (!$user) {
            return back()->with('status', 'Harus login untuk menandai helpful.');
        }
        $review->markAsHelpful($user);
        return back()->with('status', 'Terima kasih atas tanggapan Anda.');
    }
}
