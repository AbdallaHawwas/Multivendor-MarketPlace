<?php

namespace App\Repositories\Contracts;

use App\Models\Vendor;
use Illuminate\Database\Eloquent\Builder;

interface VendorRepositoryInterface
{
    public function query(): Builder;

    public function findById(int $id): ?Vendor;

    public function findBySlug(string $slug): ?Vendor;

    public function findByUserId(int $userId): ?Vendor;

    public function create(array $data): Vendor;

    public function update(Vendor $vendor, array $data): Vendor;
}
