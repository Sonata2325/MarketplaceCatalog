<?php

namespace App\Mail;

use App\Models\Product;
use App\Models\RatingComment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class GuestReviewThankYouMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Product $product, public RatingComment $review)
    {
    }

    public function build()
    {
        return $this->subject('Terima kasih atas review Anda')
            ->view('emails.guest-review-thanks')
            ->with([
                'product' => $this->product,
                'review' => $this->review,
            ]);
    }
}
