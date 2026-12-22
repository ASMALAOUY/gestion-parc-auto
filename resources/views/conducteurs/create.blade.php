<x-app-layout>
    <x-slot name="header">
        <x-parc.page-header title="Nouveau conducteur" subtitle="Créez le compte d'un conducteur de votre parc."
                            :back="route('admin.conducteurs.index')" back-label="Conducteurs" />
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
            <x-parc.flash />
            @include('conducteurs._form', ['conducteur' => $conducteur, 'action' => route('admin.conducteurs.store')])
        </div>
    </div>
</x-app-layout>
