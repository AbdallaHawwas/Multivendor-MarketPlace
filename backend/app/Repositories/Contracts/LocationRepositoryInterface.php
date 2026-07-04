<?php

namespace App\Repositories\Contracts;

use App\Models\City;
use Illuminate\Support\Collection;

interface LocationRepositoryInterface
{
    public function getActiveCities(): Collection;

    public function getDistrictsByCity(int $cityId): Collection;

    public function findCityById(int $id): ?City;
}
