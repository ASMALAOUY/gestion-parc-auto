@props(['tone' => 'slate'])

@php
    $tones = [
        'emerald' => ['bg-emerald-50 text-emerald-800 ring-emerald-600/20', 'bg-emerald-500'],
        'sky'     => ['bg-sky-50 text-sky-800 ring-sky-600/20', 'bg-sky-500'],
        'amber'   => ['bg-amber-50 text-amber-800 ring-amber-600/25', 'bg-amber-500'],
        'rose'    => ['bg-rose-50 text-rose-800 ring-rose-600/20', 'bg-rose-500'],
        'violet'  => ['bg-violet-50 text-violet-800 ring-violet-600/20', 'bg-violet-500'],
        'slate'   => ['bg-slate-100 text-slate-700 ring-slate-500/20', 'bg-slate-400'],
    ];
    [$classes, $dot] = $tones[$tone] ?? $tones['slate'];
@endphp

<span {{ $attributes->class(["inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset", $classes]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $dot }}" aria-hidden="true"></span>
    {{ $slot }}
</span>
