<?php

namespace App\Mail;

use App\Models\Product;
use App\Models\RatingComment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReviewActivationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Product $product, public RatingComment $review)
    {
    }

    public function build()
    {
        $url = route('reviews.activate', $this->review->activation_token);
        return $this->subject('Aktivasi Review Produk')
            ->view('emails.review-activation')
            ->with([
                'product' => $this->product,
                'review' => $this->review,
                'url' => $url,
            ]);
    }
}

