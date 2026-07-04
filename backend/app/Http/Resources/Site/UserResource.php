<?php

namespace App\Http\Resources\Site;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'avatar_url' => $this->avatar,
            'member_since' => $this->created_at?->toDateString(),
            'listings_count' => $this->when(isset($this->listings_count), $this->listings_count),
        ];
    }
}
