@props(['steps', 'current'])

<ol class="mb-8 flex flex-wrap gap-2">
    @foreach ($steps as $index => $label)
        @php $step = $index + 1; @endphp
        <li class="flex items-center gap-2">
            <span @class([
                'flex h-8 w-8 items-center justify-center rounded-full text-sm font-semibold',
                'bg-indigo-600 text-white' => $step === $current,
                'bg-green-100 text-green-700' => $step < $current,
                'bg-slate-200 text-slate-600' => $step > $current,
            ])>{{ $step }}</span>
            <span @class([
                'text-sm',
                'font-semibold text-indigo-600' => $step === $current,
                'text-slate-500' => $step !== $current,
            ])>{{ $label }}</span>
            @if (! $loop->last)
                <span class="mx-2 text-slate-300">→</span>
            @endif
        </li>
    @endforeach
</ol>
