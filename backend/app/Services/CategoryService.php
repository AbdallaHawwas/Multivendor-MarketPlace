<?php

namespace App\Services;

use App\DTOs\CategoryTreeData;
use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Support\Collection;

class CategoryService
{
    public function __construct(
        private readonly CategoryRepositoryInterface $categories,
    ) {}

    public function getTree(): Collection
    {
        return $this->categories->getTree()
            ->map(fn (Category $category) => $this->mapToTreeData($category));
    }

    public function findBySlug(string $slug): ?Category
    {
        return $this->categories->findBySlug($slug);
    }

    private function mapToTreeData(Category $category): CategoryTreeData
    {
        return new CategoryTreeData(
            id: $category->id,
            nameAr: $category->name_ar,
            nameEn: $category->name_en,
            slug: $category->slug,
            icon: $category->icon,
            image: $category->image,
            sortOrder: $category->sort_order,
            children: $category->children->map(fn ($child) => $this->mapToTreeData($child))->all(),
            attributes: $category->attributes->map(fn ($attr) => [
                'id' => $attr->id,
                'name_ar' => $attr->name_ar,
                'name_en' => $attr->name_en,
                'slug' => $attr->slug,
                'type' => $attr->type,
                'options' => $attr->options,
                'is_required' => $attr->is_required,
            ])->all(),
        );
    }
}
