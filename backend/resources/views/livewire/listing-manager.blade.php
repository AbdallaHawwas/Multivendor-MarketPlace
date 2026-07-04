<div>
    @if ($listings->isEmpty())
        <p class="text-slate-500">You have no listings yet. <a href="{{ route('app.post-ad') }}" class="text-indigo-600">Post your first ad</a>.</p>
    @else
        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium text-slate-600">Title</th>
                        <th class="px-4 py-3 text-left font-medium text-slate-600">Status</th>
                        <th class="px-4 py-3 text-left font-medium text-slate-600">Price</th>
                        <th class="px-4 py-3 text-left font-medium text-slate-600">Expires</th>
                        <th class="px-4 py-3 text-right font-medium text-slate-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($listings as $listing)
                        <tr wire:key="listing-{{ $listing->id }}">
                            <td class="px-4 py-3 font-medium">{{ $listing->title }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs">{{ $listing->status->value }}</span>
                            </td>
                            <td class="px-4 py-3">{{ number_format((float) $listing->price, 0) }} {{ $listing->currency }}</td>
                            <td class="px-4 py-3">{{ $listing->expires_at?->format('M j, Y') ?? '—' }}</td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex flex-wrap justify-end gap-2">
                                    @if ($listing->status->value !== 'sold')
                                        <x-button size="sm" variant="secondary" type="button" wire:click="renew({{ $listing->id }})">Renew</x-button>
                                        <x-button size="sm" variant="secondary" type="button" wire:click="bump({{ $listing->id }})">Bump</x-button>
                                        <x-button size="sm" type="button" wire:click="promote({{ $listing->id }})">Promote</x-button>
                                        <x-button size="sm" variant="danger" type="button" wire:click="markSold({{ $listing->id }})">Mark sold</x-button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
