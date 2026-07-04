<div class="space-y-8">
    <form wire:submit="save" class="max-w-lg space-y-4 rounded-xl border border-slate-200 bg-white p-6">
        <h3 class="font-semibold">New saved search</h3>
        <div>
            <label class="block text-sm font-medium">Name</label>
            <input type="text" wire:model="name" class="mt-1 w-full rounded-lg border-slate-300">
            @error('name') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium">Keywords</label>
            <input type="text" wire:model="query" class="mt-1 w-full rounded-lg border-slate-300">
        </div>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" wire:model="alertEnabled"> Email alerts enabled
        </label>
        <x-button type="submit">Save search</x-button>
    </form>

    <div class="space-y-3">
        <h3 class="font-semibold">Your saved searches</h3>
        @forelse ($searches as $search)
            <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3" wire:key="search-{{ $search->id }}">
                <div>
                    <p class="font-medium">{{ $search->name }}</p>
                    <p class="text-xs text-slate-500">
                        Alerts {{ $search->alert_enabled ? 'on' : 'off' }}
                        · Last alert {{ $search->last_alerted_at?->diffForHumans() ?? 'never' }}
                    </p>
                </div>
                <div class="flex gap-2">
                    <x-button size="sm" variant="secondary" type="button" wire:click="toggleAlert({{ $search->id }})">Toggle alerts</x-button>
                    <x-button size="sm" variant="danger" type="button" wire:click="delete({{ $search->id }})">Delete</x-button>
                </div>
            </div>
        @empty
            <p class="text-slate-500">No saved searches.</p>
        @endforelse
    </div>
</div>
