<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

interface PaymentRepositoryInterface
{
    public function query(): Builder;

    public function sumCompletedRevenue(?Carbon $since = null): float;

    public function countCompleted(?Carbon $since = null): int;
}
