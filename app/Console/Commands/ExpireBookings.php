<?php

namespace App\Console\Commands;

use App\Models\Payment;
use Illuminate\Console\Command;

class ExpireBookings extends Command
{
    protected $signature = 'bookings:expire';

    protected $description = 'Expire online bookings with no transfer receipt within the payment window';

    public function handle(): int
    {
        $expired = 0;
        Payment::overdue()->eachById(function (Payment $payment) use (&$expired) {
            $payment->expire();
            $expired++;
        });

        $this->info("Expired {$expired} booking(s).");

        return self::SUCCESS;
    }
}
