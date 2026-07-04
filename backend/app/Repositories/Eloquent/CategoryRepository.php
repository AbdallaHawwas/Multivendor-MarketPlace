<?php

namespace App\Repositories\Eloquent;

use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function query(): Builder
    {
        return Category::query();
    }

    public function findById(int $id): ?Category
    {
        return Category::with(['children', 'attributes'])->find($id);
    }

    public function findBySlug(string $slug): ?Category
    {
        return Category::with(['children', 'attributes'])->where('slug', $slug)->first();
    }

    public function getTree(): Collection
    {
        return Category::with(['children.attributes', 'attributes'])
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function getActiveRoots(): Collection
    {
        return Category::whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function getAdminTree(): Collection
    {
        return Category::with(['children.attributes', 'attributes'])
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->get();
    }
}
