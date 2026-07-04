<?php

namespace App\Services;

use App\Repositories\Contracts\LocationRepositoryInterface;
use Illuminate\Support\Collection;

class LocationService
{
    public function __construct(
        private readonly LocationRepositoryInterface $locations,
    ) {}

    public function cities(): Collection
    {
        return $this->locations->getActiveCities();
    }

    public function districtsForCity(int $cityId): Collection
    {
        return $this->locations->getDistrictsByCity($cityId);
    }
}
