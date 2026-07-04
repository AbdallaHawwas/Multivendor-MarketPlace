<?php

namespace App\Http\Resources\Site;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name_en,
            'name_ar' => $this->name_ar,
            'icon' => $this->icon,
            'image' => $this->image,
            'listings_count' => $this->when(isset($this->listings_count), $this->listings_count),
            'children' => CategoryResource::collection($this->whenLoaded('children')),
        ];
    }
}
