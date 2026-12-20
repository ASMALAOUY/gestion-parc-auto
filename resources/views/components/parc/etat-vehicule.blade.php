@props(['etat', 'affecte' => false])

@php
    // « Affecté » n'est pas stocké en base : on le déduit de l'affectation en cours.
    $cle = ($etat === 'disponible' && $affecte) ? 'affecte' : $etat;
    $map = [
        'disponible'     => ['emerald', 'Disponible'],
        'affecte'        => ['sky', 'Affecté'],
        'en_maintenance' => ['amber', 'En maintenance'],
        'hors_service'   => ['rose', 'Hors service'],
    ];
    [$tone, $label] = $map[$cle] ?? ['slate', $etat];
@endphp

<x-parc.badge :tone="$tone" {{ $attributes }}>{{ $label }}</x-parc.badge>
