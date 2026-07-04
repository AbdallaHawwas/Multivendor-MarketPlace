<?php

namespace App\Repositories\Eloquent;

use App\Models\City;
use App\Models\District;
use App\Repositories\Contracts\LocationRepositoryInterface;
use Illuminate\Support\Collection;

class LocationRepository implements LocationRepositoryInterface
{
    public function getActiveCities(): Collection
    {
        return City::with('country')
            ->where('is_active', true)
            ->orderBy('name_en')
            ->get();
    }

    public function getDistrictsByCity(int $cityId): Collection
    {
        return District::where('city_id', $cityId)
            ->where('is_active', true)
            ->orderBy('name_en')
            ->get();
    }

    public function findCityById(int $id): ?City
    {
        return City::with('country')->find($id);
    }
}
