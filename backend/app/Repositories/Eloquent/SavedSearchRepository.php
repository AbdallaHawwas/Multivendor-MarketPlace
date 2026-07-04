<?php

namespace App\Repositories\Eloquent;

use App\Models\SavedSearch;
use App\Repositories\Contracts\SavedSearchRepositoryInterface;
use Illuminate\Support\Collection;

class SavedSearchRepository implements SavedSearchRepositoryInterface
{
    public function getForUser(int $userId): Collection
    {
        return SavedSearch::where('user_id', $userId)
            ->latest()
            ->get();
    }

    public function findById(int $id): ?SavedSearch
    {
        return SavedSearch::find($id);
    }

    public function create(array $data): SavedSearch
    {
        return SavedSearch::create($data);
    }

    public function update(SavedSearch $savedSearch, array $data): SavedSearch
    {
        $savedSearch->update($data);

        return $savedSearch->fresh();
    }

    public function delete(SavedSearch $savedSearch): void
    {
        $savedSearch->delete();
    }

    public function getAlertEnabled(): Collection
    {
        return SavedSearch::with('user')
            ->where('alert_enabled', true)
            ->get();
    }
}
