<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Builder;

interface BannerAdRepositoryInterface
{
    public function query(): Builder;
}
