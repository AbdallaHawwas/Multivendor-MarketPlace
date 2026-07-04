@props(['label', 'value', 'icon' => null])

<div {{ $attributes->class(['rounded-xl border border-slate-200 bg-white p-6 shadow-sm']) }}>
    <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
    <p class="mt-2 text-3xl font-bold text-slate-900">{{ $value }}</p>
    @if ($icon)
        <p class="mt-1 text-xs text-slate-400">{{ $icon }}</p>
    @endif
</div>
