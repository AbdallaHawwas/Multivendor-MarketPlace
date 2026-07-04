<?php

namespace App\DTOs;

readonly class CategoryTreeData
{
    /**
     * @param  array<int, CategoryTreeData>  $children
     * @param  array<int, array<string, mixed>>  $attributes
     */
    public function __construct(
        public int $id,
        public string $nameAr,
        public string $nameEn,
        public string $slug,
        public ?string $icon,
        public ?string $image,
        public int $sortOrder,
        public array $children = [],
        public array $attributes = [],
    ) {}

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->nameEn,
            'name_ar' => $this->nameAr,
            'name_en' => $this->nameEn,
            'slug' => $this->slug,
            'icon' => $this->icon,
            'image' => $this->image,
            'sort_order' => $this->sortOrder,
            'children' => array_map(fn (self $child) => $child->toArray(), $this->children),
            'attributes' => $this->attributes,
        ];
    }
}
