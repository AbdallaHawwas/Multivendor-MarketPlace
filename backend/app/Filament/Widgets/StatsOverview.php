<?php

namespace App\Filament\Widgets;

use App\Repositories\Contracts\ListingRepositoryInterface;
use App\Repositories\Contracts\PaymentRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $payments = app(PaymentRepositoryInterface::class);
        $listings = app(ListingRepositoryInterface::class);
        $users = app(UserRepositoryInterface::class);

        $today = Carbon::today();

        return [
            Stat::make('Revenue (30d)', number_format($payments->sumCompletedRevenue(now()->subDays(30)), 2).' SAR'),
            Stat::make('Listings today', (string) $listings->countPublishedSince($today)),
            Stat::make('Verified users', (string) $users->countActiveUsers()),
        ];
    }
}
