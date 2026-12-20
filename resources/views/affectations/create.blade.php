<x-app-layout>
    <x-slot name="header">
        <x-parc.page-header title="Nouvelle affectation" subtitle="Confiez un véhicule disponible à un conducteur."
                            :back="route('admin.affectations.index')" back-label="Affectations" />
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <x-parc.flash />
            @include('affectations._form', ['affectation' => $affectation, 'action' => route('admin.affectations.store')])
        </div>
    </div>
</x-app-layout>
