<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Auction;
use Carbon\Carbon;

class UpdateAuctionsStatus extends Command
{
    protected $signature = 'auctions:update-status';
    protected $description = 'Update auctions status: mark started and expired based on start/end time';

    public function handle()
    {
        $now = Carbon::now();

        // 1) pending -> started when start time reached
        $started = Auction::where('status', 'pending')
            ->where('auction_start', '<=', $now)
            ->update(['status' => 'started']);

        $this->info("Marked {$started} auctions as started.");

        // 2) pending|started -> expired when end time reached
        $expired = Auction::whereIn('status', ['pending', 'started'])
            ->where('auction_end', '<=', $now)
            ->update(['status' => 'expired']);

        $this->info("Marked {$expired} auctions as expired.");

        
    }
}
