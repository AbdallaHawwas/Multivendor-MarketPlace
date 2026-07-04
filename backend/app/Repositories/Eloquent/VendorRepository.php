<?php

namespace App\Repositories\Eloquent;

use App\Models\Vendor;
use App\Repositories\Contracts\VendorRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;

class VendorRepository implements VendorRepositoryInterface
{
    public function query(): Builder
    {
        return Vendor::query();
    }

    public function findById(int $id): ?Vendor
    {
        return Vendor::with(['user', 'city', 'subscriptionPlan'])->find($id);
    }

    public function findBySlug(string $slug): ?Vendor
    {
        return Vendor::with(['user', 'city', 'subscriptionPlan'])->where('slug', $slug)->first();
    }

    public function findByUserId(int $userId): ?Vendor
    {
        return Vendor::with(['subscriptionPlan'])->where('user_id', $userId)->first();
    }

    public function create(array $data): Vendor
    {
        return Vendor::create($data);
    }

    public function update(Vendor $vendor, array $data): Vendor
    {
        $vendor->update($data);

        return $vendor->fresh();
    }
}
