<?php

namespace App\Console\Commands;

use App\Actions\Search\RunSavedSearchAlertAction;
use App\Repositories\Contracts\SavedSearchRepositoryInterface;
use Illuminate\Console\Command;

class RunSavedSearchAlertsCommand extends Command
{
    protected $signature = 'searches:run-alerts';

    protected $description = 'Run saved search alert notifications';

    public function handle(
        SavedSearchRepositoryInterface $savedSearches,
        RunSavedSearchAlertAction $runAlert,
    ): int {
        $searches = $savedSearches->getAlertEnabled();
        $notified = 0;

        foreach ($searches as $search) {
            $count = $runAlert->execute($search);
            if ($count > 0) {
                $notified++;
            }
        }

        $this->info("Processed {$searches->count()} searches, {$notified} sent alerts.");

        return self::SUCCESS;
    }
}
