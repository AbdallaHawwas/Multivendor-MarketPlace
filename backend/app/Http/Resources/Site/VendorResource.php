<?php

namespace App\Http\Resources\Site;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VendorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->business_name,
            'logo_url' => $this->logo,
            'verified' => $this->is_verified,
            'listings_count' => $this->listings_count,
            'rating' => $this->rating_avg ? (float) $this->rating_avg : null,
        ];
    }
}
