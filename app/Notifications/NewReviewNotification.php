<?php

namespace App\Notifications;

use App\Models\Product;
use App\Models\RatingComment;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class NewReviewNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Product $product,
        public RatingComment $review,
        public User $reviewer,
    ) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Review Baru untuk Produk Anda')
            ->line('Produk: '.$this->product->name)
            ->line('Rating: '.$this->review->rating)
            ->line('Reviewer: '.$this->reviewer->name)
            ->action('Lihat Review', route('products.show', $this->product->slug));
    }

    public function toDatabase($notifiable): array
    {
        return [
            'product_id' => $this->product->id,
            'product_name' => $this->product->name,
            'review_id' => $this->review->id,
            'rating' => $this->review->rating,
            'reviewer_name' => $this->reviewer->name,
        ];
    }
}
