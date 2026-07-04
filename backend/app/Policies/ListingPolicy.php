<?php

namespace App\Policies;

use App\Enums\ListingStatus;
use App\Enums\UserRole;
use App\Models\Listing;
use App\Models\User;

class ListingPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Listing $listing): bool
    {
        return $listing->status === ListingStatus::Active
            || $user?->id === $listing->user_id
            || $user?->role === UserRole::Admin;
    }

    public function create(User $user): bool
    {
        return $user->hasVerifiedPhone();
    }

    public function update(User $user, Listing $listing): bool
    {
        return $user->id === $listing->user_id || $user->role === UserRole::Admin;
    }

    public function delete(User $user, Listing $listing): bool
    {
        return $user->id === $listing->user_id || $user->role === UserRole::Admin;
    }

    public function approve(User $user): bool
    {
        return $user->role === UserRole::Admin;
    }
}
