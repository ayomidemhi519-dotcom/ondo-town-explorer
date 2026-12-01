<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class HappyNewMonthMail extends Mailable
{
    use Queueable, SerializesModels;

    public function build()
    {
        return $this->subject('Happy New Month! | Ondo Town Explorer')
                    ->view('emails.happy-new-month');
    }
}
