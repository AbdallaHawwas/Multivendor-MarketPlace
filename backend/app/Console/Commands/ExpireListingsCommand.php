<?php

namespace App\Console\Commands;

use App\Actions\Listing\ExpireListingAction;
use App\Repositories\Contracts\ListingRepositoryInterface;
use Illuminate\Console\Command;

class ExpireListingsCommand extends Command
{
    protected $signature = 'listings:expire';

    protected $description = 'Expire listings past their expiration date';

    public function handle(
        ListingRepositoryInterface $listings,
        ExpireListingAction $expire,
    ): int {
        $expired = $listings->getExpired();
        $count = 0;

        foreach ($expired as $listing) {
            $expire->execute($listing);
            $count++;
        }

        $this->info("Expired {$count} listing(s).");

        return self::SUCCESS;
    }
}
