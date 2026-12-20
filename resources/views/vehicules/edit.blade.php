<x-app-layout>
    <x-slot name="header">
        <x-parc.page-header title="Modifier le véhicule" :subtitle="$vehicule->marque.' '.$vehicule->modele.' — '.$vehicule->immatriculation"
                            :back="route('admin.vehicules.show', $vehicule)" back-label="Fiche du véhicule" />
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
            <x-parc.flash />
            @include('vehicules._form', ['vehicule' => $vehicule, 'action' => route('admin.vehicules.update', $vehicule), 'method' => 'PUT'])
        </div>
    </div>
</x-app-layout>
