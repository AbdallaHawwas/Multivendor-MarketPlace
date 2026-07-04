<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->when($request->user()?->id === $this->id, $this->email),
            'phone' => $this->when($request->user()?->id === $this->id, $this->phone),
            'avatar' => $this->avatar,
            'avatar_url' => $this->avatar,
            'role' => $this->role?->value,
            'type' => $this->type?->value,
            'city_id' => $this->city_id,
            'is_verified' => $this->is_verified,
            'reputation_score' => $this->reputation_score,
            'member_since' => $this->created_at?->toDateString(),
            'listings_count' => $this->when(isset($this->listings_count), $this->listings_count),
            'phone_verified_at' => $this->phone_verified_at,
            'created_at' => $this->created_at,
        ];
    }
}
