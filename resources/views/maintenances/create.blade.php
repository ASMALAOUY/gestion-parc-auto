<x-app-layout title="Planifier une intervention">
    <x-slot name="header">
        <x-parc.page-header title="Planifier une intervention" :back="route('admin.maintenances.index')" back-label="Maintenances" />
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
            <x-parc.flash />
            <form method="POST" action="{{ route('admin.maintenances.store') }}" class="card space-y-6 p-6 sm:p-8">
                @csrf
                
                @include('maintenances._form')
                <div class="flex items-center gap-3 border-t border-slate-100 pt-5">
                    <x-parc.btn type="submit">Enregistrer l'intervention</x-parc.btn>
                    <x-parc.btn variant="secondary" :href="route('admin.maintenances.index')">Annuler</x-parc.btn>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
