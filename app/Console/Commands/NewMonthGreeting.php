<?php

namespace App\Console\Commands;

use App\Mail\HappyNewMonthMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class NewMonthGreeting extends Command
{
    protected $signature = 'greeting:send';

    protected $description = 'Send a Happy New Month email';

    public function handle(): int
    {
        Mail::to('ayomidemhi@gmail.com')
            ->send(new HappyNewMonthMail());

        $this->info('Happy New Month email sent successfully!');

        return self::SUCCESS;
    }
}
