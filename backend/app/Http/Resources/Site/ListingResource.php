<?php

namespace App\Http\Resources\Site;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ListingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'description' => $this->description,
            'price' => (float) $this->price,
            'currency' => $this->currency,
            'condition' => $this->condition?->value,
            'city' => $this->relationLoaded('city') ? $this->city?->name_en : null,
            'area' => $this->relationLoaded('district') ? $this->district?->name_en : null,
            'latitude' => $this->latitude ? (float) $this->latitude : null,
            'longitude' => $this->longitude ? (float) $this->longitude : null,
            'featured' => $this->is_featured,
            'views_count' => $this->views_count,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
            'images' => ListingImageResource::collection($this->whenLoaded('images')),
            'category' => new CategoryResource($this->whenLoaded('category')),
            'vendor' => $this->when(
                $this->relationLoaded('vendor') && $this->vendor,
                fn () => new VendorResource($this->vendor),
            ),
            'user' => $this->when(
                $this->relationLoaded('user') && $this->vendor_id === null,
                fn () => new UserResource($this->user),
            ),
        ];
    }
}
