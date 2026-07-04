<div class="mx-auto max-w-lg">
    <h2 class="text-xl font-bold">Promote: {{ $listing->title }}</h2>

    <form wire:submit="checkout" class="mt-6 space-y-4 rounded-xl border border-slate-200 bg-white p-6">
        <div class="space-y-2">
            @foreach ($types as $type)
                <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-slate-200 p-3 hover:bg-slate-50">
                    <input type="radio" wire:model.live="promotionType" value="{{ $type->value }}">
                    <span class="font-medium capitalize">{{ $type->value }}</span>
                </label>
            @endforeach
        </div>

        <div class="rounded-lg bg-slate-50 p-4 text-sm">
            <p>Duration: <strong>{{ $pricing['days'] }} days</strong></p>
            <p class="mt-1 text-lg font-bold text-indigo-600">{{ number_format($pricing['amount'], 2) }} SAR</p>
        </div>

        <x-button type="submit" class="w-full">Pay & promote</x-button>
        <a href="{{ route('app.my-listings') }}" class="block text-center text-sm text-slate-500 hover:underline">Cancel</a>
    </form>
</div>
