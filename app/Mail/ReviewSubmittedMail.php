<?php

namespace App\Mail;

use App\Models\Product;
use App\Models\RatingComment;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReviewSubmittedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Product $product, public RatingComment $review, public User $user)
    {
    }

    public function build()
    {
        return $this->subject('Terima kasih atas review Anda')
            ->view('emails.review-submitted')
            ->with([
                'product' => $this->product,
                'review' => $this->review,
                'user' => $this->user,
            ]);
    }
}
