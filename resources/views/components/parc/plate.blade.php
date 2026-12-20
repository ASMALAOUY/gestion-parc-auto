@props(['value', 'size' => 'md'])

{{-- L'immatriculation est affichée comme une plaque : bande bleue + cadre sombre. --}}
@php
    $sizes = [
        'md' => ['text-sm', 'w-2.5', 'px-2.5 py-0.5'],
        'lg' => ['text-xl', 'w-3.5', 'px-3.5 py-1'],
    ];
    [$text, $bande, $pad] = $sizes[$size] ?? $sizes['md'];
@endphp

<span {{ $attributes->class(["inline-flex items-stretch overflow-hidden rounded-md border-2 border-slate-800 bg-white font-mono font-bold tracking-wider text-slate-900", $text]) }}>
    <span class="{{ $bande }} shrink-0 bg-blue-700" aria-hidden="true"></span>
    <span class="{{ $pad }}">{{ $value }}</span>
</span>
