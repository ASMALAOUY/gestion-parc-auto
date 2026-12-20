<x-app-layout title="Signaler une panne">
    <x-slot name="header">
        <x-parc.page-header title="Signaler une panne" :back="route('conducteur.signalements.index')" back-label="Mes signalements" />
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('conducteur.signalements.store') }}" class="card space-y-6 p-6 sm:p-8">
                @csrf
                <div class="flex items-center gap-3 rounded-lg bg-slate-50 p-3">
                    <x-parc.plate :value="$vehicule->immatriculation" />
                    <p class="text-sm text-slate-700">{{ $vehicule->nomComplet() }}</p>
                </div>

                <x-parc.textarea name="description" label="Que se passe-t-il ?" rows="6" required
                    hint="Voyant allumé, bruit, fuite, pneu… Précisez quand cela arrive et si le véhicule reste utilisable." />

                <div class="flex flex-col gap-3 sm:flex-row">
                    <x-parc.btn type="submit" variant="warning" class="py-3">Envoyer le signalement</x-parc.btn>
                    <x-parc.btn variant="secondary" :href="route('conducteur.signalements.index')" class="py-3">Annuler</x-parc.btn>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
