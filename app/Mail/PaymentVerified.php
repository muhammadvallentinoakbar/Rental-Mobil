<?php

namespace App\Mail;

use App\Models\Rental;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PaymentVerified extends Mailable
{
    use Queueable, SerializesModels;

    public $rental;

    /**
     * Create a new message instance.
     */
    public function __construct(Rental $rental)
    {
        $this->rental = $rental;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Pembayaran Anda Telah Diverifikasi - ' . $this->rental->invoice_number)
                    ->view('emails.payment-verified')
                    ->with([
                        'rental' => $this->rental,
                    ]);
    }
}