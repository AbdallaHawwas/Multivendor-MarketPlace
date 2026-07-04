<?php

namespace App\Repositories\Contracts;

use App\Enums\ReportStatus;
use App\Models\Report;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

interface ReportRepositoryInterface
{
    public function query(): Builder;

    public function findById(int $id): ?Report;

    public function getPendingPaginated(int $perPage = 15): LengthAwarePaginator;

    public function update(Report $report, array $data): Report;

    public function countByStatus(ReportStatus $status): int;
}
