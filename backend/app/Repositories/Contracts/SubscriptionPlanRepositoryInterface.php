<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Builder;

interface SubscriptionPlanRepositoryInterface
{
    public function query(): Builder;
}
