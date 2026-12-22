@props(['dark' => true])

{{-- Marque : pictogramme de véhicule sur fond bleu panneau + nom de l'application. --}}
<span {{ $attributes->class(['inline-flex items-center gap-2.5']) }}>
    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-500 text-white shadow-sm ring-1 ring-white/20">
        <x-parc.icon name="car" class="h-5 w-5" />
    </span>
    <span class="font-display text-lg font-semibold tracking-tight {{ $dark ? 'text-white' : 'text-brand-950' }}">Parc Auto</span>
</span>
