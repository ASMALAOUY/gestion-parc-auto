@props(['label', 'value', 'icon' => 'chart', 'tone' => 'brand', 'hint' => null, 'href' => null])

@php
    $tons = [
        'brand'   => 'bg-brand-50 text-brand-700',
        'emerald' => 'bg-emerald-50 text-emerald-700',
        'sky'     => 'bg-sky-50 text-sky-700',
        'amber'   => 'bg-amber-50 text-amber-700',
        'rose'    => 'bg-rose-50 text-rose-700',
        'violet'  => 'bg-violet-50 text-violet-700',
    ];
    $balise = $href ? 'a' : 'div';
@endphp

<{{ $balise }} @if ($href) href="{{ $href }}" @endif
    {{ $attributes->class(['card flex items-start gap-4 p-5', 'transition hover:ring-brand-300' => $href]) }}>
    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $tons[$tone] ?? $tons['brand'] }}">
        <x-parc.icon :name="$icon" class="h-5 w-5" />
    </span>
    <div class="min-w-0">
        <p class="text-sm text-slate-500">{{ $label }}</p>
        <p class="mt-0.5 font-display text-2xl font-semibold tabular-nums tracking-tight text-slate-900">{{ $value }}</p>
        @if ($hint)
            <p class="mt-0.5 text-xs text-slate-500">{{ $hint }}</p>
        @endif
    </div>
</{{ $balise }}>
