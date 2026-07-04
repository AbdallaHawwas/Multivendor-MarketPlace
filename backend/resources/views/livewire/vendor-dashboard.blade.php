<div>
    @if (! $vendor)
        <x-alert type="warning">You do not have a vendor profile yet. Apply via the API or contact support.</x-alert>
    @else
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <x-stat-card label="Active listings" :value="$listingsCount" />
            <x-stat-card label="Plan" :value="$vendor->subscriptionPlan?->name_en ?? 'None'" />
            <x-stat-card
                label="Subscription expires"
                :value="$vendor->subscription_expires_at?->format('M j, Y') ?? '—'"
            />
        </div>
        <dl class="mt-8 max-w-xl space-y-3 rounded-xl border border-slate-200 bg-white p-6 text-sm">
            <div class="flex justify-between">
                <dt class="text-slate-500">Business</dt>
                <dd class="font-medium">{{ $vendor->business_name }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-slate-500">Verified</dt>
                <dd>{{ $vendor->is_verified ? 'Yes' : 'Pending' }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-slate-500">Rating</dt>
                <dd>{{ number_format((float) $vendor->rating_avg, 1) }}</dd>
            </div>
        </dl>
    @endif
</div>
