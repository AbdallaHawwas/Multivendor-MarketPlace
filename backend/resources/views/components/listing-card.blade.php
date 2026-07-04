@props(['listing'])

<div {{ $attributes->class(['overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm']) }}>
    @php
        $image = $listing->images->first();
    @endphp
    <div class="aspect-video bg-slate-100">
        @if ($image)
            <img src="{{ asset('storage/'.$image->path) }}" alt="" class="h-full w-full object-cover">
        @endif
    </div>
    <div class="p-4">
        <h3 class="font-semibold text-slate-900 line-clamp-1">{{ $listing->title }}</h3>
        <p class="mt-1 text-lg font-bold text-indigo-600">
            {{ number_format((float) $listing->price, 0) }} {{ $listing->currency }}
        </p>
        <p class="mt-1 text-xs text-slate-500">
            {{ $listing->category?->name_en ?? '—' }} · {{ $listing->city?->name_en ?? '—' }}
        </p>
        @isset($actions)
            <div class="mt-4 flex flex-wrap gap-2">{{ $actions }}</div>
        @endisset
    </div>
</div>
