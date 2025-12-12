<?php

namespace App\Mail;

use App\Models\SellerModel;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SellerAccountActivatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public SellerModel $seller;

    public function __construct(SellerModel $seller)
    {
        $this->seller = $seller;
    }

    public function build()
    {
        return $this->subject('Akun Penjual Diaktifkan - MarketPlace')
            ->view('emails.seller-activated')
            ->with([
                'seller' => $this->seller,
            ]);
    }
}