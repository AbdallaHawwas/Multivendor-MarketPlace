<?php

namespace App\Repositories\Eloquent;

use App\Models\Payment;
use App\Repositories\Contracts\PaymentRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class PaymentRepository implements PaymentRepositoryInterface
{
    public function query(): Builder
    {
        return Payment::query();
    }

    public function sumCompletedRevenue(?Carbon $since = null): float
    {
        $query = Payment::where('status', 'completed');

        if ($since) {
            $query->where('paid_at', '>=', $since);
        }

        return (float) $query->sum('amount');
    }

    public function countCompleted(?Carbon $since = null): int
    {
        $query = Payment::where('status', 'completed');

        if ($since) {
            $query->where('paid_at', '>=', $since);
        }

        return $query->count();
    }
}
