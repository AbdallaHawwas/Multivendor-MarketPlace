<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VendorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->business_name,
            'business_name' => $this->business_name,
            'slug' => $this->slug,
            'description' => $this->description,
            'logo' => $this->logo,
            'logo_url' => $this->logo,
            'cover_image' => $this->cover_image,
            'phone' => $this->phone,
            'email' => $this->email,
            'website' => $this->website,
            'verified' => $this->is_verified,
            'is_verified' => $this->is_verified,
            'listings_count' => $this->listings_count,
            'rating' => $this->rating_avg,
            'rating_avg' => $this->rating_avg,
            'city' => new CityResource($this->whenLoaded('city')),
            'user' => new UserResource($this->whenLoaded('user')),
        ];
    }
}
