<?php

namespace App\Repositories\Contracts;

use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

interface CategoryRepositoryInterface
{
    public function query(): Builder;

    public function findById(int $id): ?Category;

    public function findBySlug(string $slug): ?Category;

    public function getTree(): Collection;

    public function getActiveRoots(): Collection;

    public function getAdminTree(): Collection;
}
