<?php

namespace App\Repositories\Contracts;

use App\Models\SavedSearch;
use Illuminate\Support\Collection;

interface SavedSearchRepositoryInterface
{
    public function getForUser(int $userId): Collection;

    public function findById(int $id): ?SavedSearch;

    public function create(array $data): SavedSearch;

    public function update(SavedSearch $savedSearch, array $data): SavedSearch;

    public function delete(SavedSearch $savedSearch): void;

    public function getAlertEnabled(): Collection;
}
