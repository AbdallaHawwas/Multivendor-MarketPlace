<?php

namespace App\Repositories\Eloquent;

use App\Models\BannerAd;
use App\Repositories\Contracts\BannerAdRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;

class BannerAdRepository implements BannerAdRepositoryInterface
{
    public function query(): Builder
    {
        return BannerAd::query();
    }
}
