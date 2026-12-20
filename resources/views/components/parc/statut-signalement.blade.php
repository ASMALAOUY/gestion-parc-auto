@props(['signalement'])

@php
    [$libelle, $ton] = \App\Models\Signalement::STATUTS[$signalement->statut] ?? [$signalement->statut, 'slate'];
@endphp

<x-parc.badge :tone="$ton" {{ $attributes }}>{{ $libelle }}</x-parc.badge>
