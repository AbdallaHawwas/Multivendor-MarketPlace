<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Repositories\Contracts\ReportRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(
        private readonly ReportRepositoryInterface $reports,
    ) {}

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'reportable_type' => ['required', 'in:listing,user'],
            'reportable_id' => ['required', 'integer'],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $type = match ($validated['reportable_type']) {
            'listing' => \App\Models\Listing::class,
            'user' => \App\Models\User::class,
            default => null,
        };

        $report = $this->reports->create([
            'reporter_id' => $request->user()->id,
            'reportable_type' => $type,
            'reportable_id' => $validated['reportable_id'],
            'reason' => $validated['reason'],
            'status' => ReportStatus::Pending,
        ]);

        return response()->json(['data' => $report], 201);
    }
}
