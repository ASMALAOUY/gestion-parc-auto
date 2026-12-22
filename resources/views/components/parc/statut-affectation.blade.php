@props(['affectation'])

@php
    if ($affectation->date_debut->gt(today())) {
        [$tone, $label] = ['violet', 'À venir'];
    } elseif ($affectation->date_fin && $affectation->date_fin->lt(today())) {
        [$tone, $label] = ['slate', 'Terminée'];
    } else {
        [$tone, $label] = ['sky', 'En cours'];
    }
@endphp

<x-parc.badge :tone="$tone" {{ $attributes }}>{{ $label }}</x-parc.badge>
