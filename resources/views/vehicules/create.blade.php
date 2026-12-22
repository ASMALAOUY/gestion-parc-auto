<x-app-layout>
    <x-slot name="header">
        <x-parc.page-header title="Nouveau véhicule" subtitle="Renseignez les informations du véhicule à ajouter au parc."
                            :back="route('admin.vehicules.index')" back-label="Véhicules" />
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
            <x-parc.flash />
            @include('vehicules._form', ['vehicule' => $vehicule, 'action' => route('admin.vehicules.store')])
        </div>
    </div>
</x-app-layout>
