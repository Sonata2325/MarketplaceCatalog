<?php

namespace App\Mail;

use App\Models\SellerModel;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SellerRegistrationRejectedMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $storeName;
    public string $picName;
    public string $reason;

    public function __construct(string $storeName, string $picName, string $reason)
    {
        $this->storeName = $storeName;
        $this->picName = $picName;
        $this->reason = $reason;
    }

    public function build()
    {
        return $this->subject('Pengajuan Seller Ditolak - MarketPlace')
            ->view('emails.seller-rejected')
            ->with([
                'storeName' => $this->storeName,
                'picName' => $this->picName,
                'reason' => $this->reason,
            ]);
    }
}

