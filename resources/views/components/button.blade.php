@props([
    'href' => null,
    'type' => 'button',
    'variant' => 'primary',
    'size' => 'md',
])

@php
    $variants = [
        'primary' => 'bg-emerald-800 text-white shadow-sm hover:bg-emerald-900 focus-visible:ring-emerald-700',
        'secondary' => 'border border-stone-300 bg-white text-slate-700 shadow-sm hover:bg-stone-50 focus-visible:ring-emerald-700',
        'accent' => 'bg-amber-500 text-emerald-950 shadow-sm hover:bg-amber-400 focus-visible:ring-amber-500',
        'danger' => 'bg-red-700 text-white shadow-sm hover:bg-red-800 focus-visible:ring-red-700',
        'ghost' => 'text-slate-700 hover:bg-stone-100 focus-visible:ring-emerald-700',
        'inverse' => 'text-emerald-50 hover:bg-emerald-900 hover:text-white focus-visible:ring-amber-400 focus-visible:ring-offset-emerald-950',
    ];

    $sizes = [
        'sm' => 'min-h-10 px-3 py-2 text-sm',
        'md' => 'min-h-11 px-4 py-2.5 text-sm',
        'lg' => 'min-h-12 px-5 py-3 text-base',
    ];

    $classes = [
        'inline-flex items-center justify-center gap-2 rounded-lg font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60',
        $variants[$variant] ?? $variants['primary'],
        $sizes[$size] ?? $sizes['md'],
    ];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>
        {{ $slot }}
    </button>
@endif
