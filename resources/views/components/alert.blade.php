@props([
    'type' => 'info',
    'title' => null,
])

@php
    $styles = [
        'success' => 'border-emerald-200 border-l-emerald-700 bg-emerald-50 text-emerald-950',
        'error' => 'border-red-200 border-l-red-700 bg-red-50 text-red-950',
        'warning' => 'border-amber-200 border-l-amber-600 bg-amber-50 text-amber-950',
        'info' => 'border-stone-200 border-l-emerald-800 bg-white text-slate-800',
    ];

    $role = in_array($type, ['error', 'warning'], true) ? 'alert' : 'status';
@endphp

<div
    role="{{ $role }}"
    {{ $attributes->class([
        'rounded-xl border border-l-4 px-4 py-3 text-sm shadow-sm',
        $styles[$type] ?? $styles['info'],
    ]) }}
>
    @if ($title)
        <p class="font-semibold">{{ $title }}</p>
    @endif
    <div @class(['mt-1' => $title])>
        {{ $slot }}
    </div>
</div>
