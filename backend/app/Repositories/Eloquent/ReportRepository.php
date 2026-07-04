<?php

namespace App\Repositories\Eloquent;

use App\Enums\ReportStatus;
use App\Models\Report;
use App\Repositories\Contracts\ReportRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class ReportRepository implements ReportRepositoryInterface
{
    public function query(): Builder
    {
        return Report::query();
    }

    public function findById(int $id): ?Report
    {
        return Report::with(['reporter', 'reportable'])->find($id);
    }

    public function getPendingPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return Report::with(['reporter', 'reportable'])
            ->where('status', ReportStatus::Pending)
            ->latest()
            ->paginate($perPage);
    }

    public function update(Report $report, array $data): Report
    {
        $report->update($data);

        return $report->fresh();
    }

    public function countByStatus(ReportStatus $status): int
    {
        return Report::where('status', $status)->count();
    }
}
