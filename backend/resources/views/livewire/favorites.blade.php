<div>
    @if ($favorites->isEmpty())
        <p class="text-slate-500">No saved listings yet.</p>
    @else
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($favorites as $favorite)
                @if ($favorite->listing)
                    <x-listing-card :listing="$favorite->listing">
                        <x-slot:actions>
                            <x-button size="sm" variant="danger" type="button" wire:click="remove({{ $favorite->id }})">Remove</x-button>
                        </x-slot:actions>
                    </x-listing-card>
                @endif
            @endforeach
        </div>
    @endif
</div>
