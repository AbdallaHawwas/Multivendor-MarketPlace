<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class HealthCheckCommand extends Command
{
    protected $signature = 'health:check';

    protected $description = 'Verify database, cache, and search connectivity for Docker healthchecks';

    public function handle(): int
    {
        try {
            DB::connection()->getPdo();
            Cache::store()->put('health_check', true, 10);

            $host = config('services.meilisearch.host');
            if ($host) {
                Http::timeout(3)->get(rtrim($host, '/').'/health');
            }

            $this->info('OK');

            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }
    }
}
