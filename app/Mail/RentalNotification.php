<?php

namespace App\Mail;

use App\Models\Rental;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RentalNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Rental $rental,
        public string $emailTitle,
        public string $emailBody,
    ) {
    }

    public function build()
    {
        return $this->subject($this->emailTitle . ' — DriveX')
            ->view('emails.rental-notification')
            ->with([
                'rental' => $this->rental,
                'title'  => $this->emailTitle,
                'body'   => $this->emailBody,
            ]);
    }
}