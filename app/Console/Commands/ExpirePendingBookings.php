<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Booking;
use Carbon\Carbon;

class ExpirePendingBookings extends Command
{
    protected $signature = 'bookings:expire-pending {--minutes=15 : Expire pending bookings older than N minutes}';
    protected $description = 'Cancel pending bookings that are older than N minutes (auto-expire hold).';

    public function handle()
    {
        $minutes = (int) $this->option('minutes');
        if ($minutes < 1) $minutes = 15;

        $cutoff = Carbon::now()->subMinutes($minutes);

        $expiredCount = Booking::where('status', 'pending')
            ->where('created_at', '<', $cutoff)
            ->update(['status' => 'cancel']);

        $this->info("Expired {$expiredCount} pending bookings older than {$minutes} minutes.");

        return Command::SUCCESS;
    }
}
