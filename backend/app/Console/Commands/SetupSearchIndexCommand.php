<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class SetupSearchIndexCommand extends Command
{
    protected $signature = 'search:setup';

    protected $description = 'Create Meilisearch index with filterable/sortable attributes';

    public function handle(): int
    {
        $host = config('services.meilisearch.host');

        if (! $host) {
            $this->warn('Meilisearch host not configured.');

            return self::SUCCESS;
        }

        $key = config('services.meilisearch.key');
        $client = Http::withToken($key)->baseUrl(rtrim($host, '/'));

        $client->post('/indexes', ['uid' => 'listings', 'primaryKey' => 'id']);

        $client->patch('/indexes/listings/settings', [
            'searchableAttributes' => ['title', 'description'],
            'filterableAttributes' => ['category_id', 'city_id', 'status', 'price'],
            'sortableAttributes' => ['price', 'published_at'],
        ]);

        $this->info('Meilisearch listings index configured.');

        return self::SUCCESS;
    }
}
