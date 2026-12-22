@props(['maintenance'])

@php
    [$libelle, $ton] = \App\Models\Maintenance::STATUTS[$maintenance->statut] ?? [$maintenance->statut, 'slate'];
    // Une intervention planifiée dont la date est dépassée est signalée en retard.
    if ($maintenance->estEnRetard()) {
        [$libelle, $ton] = ['En retard', 'rose'];
    }
@endphp

<x-parc.badge :tone="$ton" {{ $attributes }}>{{ $libelle }}</x-parc.badge>
