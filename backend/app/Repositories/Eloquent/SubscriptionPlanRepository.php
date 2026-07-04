<?php

namespace App\Repositories\Eloquent;

use App\Models\SubscriptionPlan;
use App\Repositories\Contracts\SubscriptionPlanRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;

class SubscriptionPlanRepository implements SubscriptionPlanRepositoryInterface
{
    public function query(): Builder
    {
        return SubscriptionPlan::query();
    }
}
