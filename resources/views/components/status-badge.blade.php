@props([
    'statut',
    'libelle' => null,
])

@php
    $styles = [
        'brouillon' => 'bg-slate-100 text-slate-700 ring-slate-200',
        'soumis' => 'bg-amber-100 text-amber-900 ring-amber-200',
        'valide' => 'bg-emerald-100 text-emerald-900 ring-emerald-200',
        'rejete' => 'bg-red-100 text-red-900 ring-red-200',
    ];

    $libelles = [
        'brouillon' => 'Brouillon',
        'soumis' => 'Soumis',
        'valide' => 'Validé',
        'rejete' => 'Rejeté',
    ];

    $style = $styles[$statut] ?? 'bg-stone-100 text-slate-700 ring-stone-200';
    $texte = $libelle ?? ($libelles[$statut] ?? $statut);
@endphp

<span {{ $attributes->class(['inline-flex w-fit shrink-0 items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset', $style]) }}>
    {{ $texte }}
</span>
