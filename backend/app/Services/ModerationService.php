<?php

namespace App\Services;

use App\Enums\ListingStatus;
use App\Enums\ReportStatus;
use App\Models\Listing;
use App\Models\Report;
use App\Models\User;
use App\Repositories\Contracts\ListingRepositoryInterface;

class ModerationService
{
    public function __construct(
        private readonly ListingRepositoryInterface $listings,
    ) {}

    public function approve(Listing $listing): Listing
    {
        return $this->listings->update($listing, [
            'status' => ListingStatus::Active,
            'published_at' => now(),
            'expires_at' => now()->addDays(30),
            'rejection_reason' => null,
        ]);
    }

    public function reject(Listing $listing, string $reason): Listing
    {
        return $this->listings->update($listing, [
            'status' => ListingStatus::Rejected,
            'rejection_reason' => $reason,
        ]);
    }

    public function resolveReport(Report $report, User $reviewer, string $notes): Report
    {
        $report->update([
            'status' => ReportStatus::Resolved,
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
            'resolution_notes' => $notes,
        ]);

        return $report;
    }
}
