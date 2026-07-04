<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ListingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'price' => (float) $this->price,
            'currency' => $this->currency,
            'is_negotiable' => $this->is_negotiable,
            'condition' => $this->condition?->value,
            'status' => $this->status?->value,
            'views_count' => $this->views_count,
            'favorites_count' => $this->favorites_count,
            'featured' => $this->is_featured,
            'is_featured' => $this->is_featured,
            'is_highlighted' => $this->is_highlighted,
            'published_at' => $this->published_at,
            'expires_at' => $this->expires_at,
            'bumped_at' => $this->bumped_at,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'city' => $this->relationLoaded('city') ? $this->city?->name_en : null,
            'area' => $this->relationLoaded('district') ? $this->district?->name_en : null,
            'city_detail' => new CityResource($this->whenLoaded('city')),
            'district' => new DistrictResource($this->whenLoaded('district')),
            'user' => new UserResource($this->whenLoaded('user')),
            'vendor' => new VendorResource($this->whenLoaded('vendor')),
            'images' => ListingImageResource::collection($this->whenLoaded('images')),
            'attributes' => ListingAttributeValueResource::collection($this->whenLoaded('attributeValues')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
