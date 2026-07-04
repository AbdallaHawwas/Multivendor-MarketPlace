<?php

namespace Database\Seeders\Concerns;

use App\Models\Category;
use App\Models\CategoryAttribute;
use Illuminate\Support\Str;

trait SeedsCategoryAttributes
{
    protected function seedCategoryAttribute(Category $category, array $definition, int $sortOrder = 0): CategoryAttribute
    {
        return CategoryAttribute::updateOrCreate(
            ['category_id' => $category->id, 'slug' => $definition['slug']],
            [
                'name_en' => $definition['name_en'],
                'name_ar' => $definition['name_ar'],
                'type' => $definition['type'],
                'options' => $definition['options'] ?? null,
                'is_required' => $definition['is_required'] ?? false,
                'is_filterable' => $definition['is_filterable'] ?? true,
                'sort_order' => $sortOrder,
            ],
        );
    }

    /** @param  array<int, array{en: string, ar: string, slug?: string}>  $items */
    protected function selectOptions(array $items): array
    {
        return array_map(fn (array $item) => [
            'slug' => $item['slug'] ?? Str::slug($item['en']),
            'name_en' => $item['en'],
            'name_ar' => $item['ar'],
        ], $items);
    }
}
