<x-app-layout>
    <x-slot name="header">
        <x-parc.page-header title="Modifier le conducteur" :subtitle="$conducteur->name"
                            :back="route('admin.conducteurs.show', $conducteur)" back-label="Fiche du conducteur" />
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
            <x-parc.flash />
            @include('conducteurs._form', ['conducteur' => $conducteur, 'action' => route('admin.conducteurs.update', $conducteur), 'method' => 'PUT'])
        </div>
    </div>
</x-app-layout>
