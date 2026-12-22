<x-app-layout>
    <x-slot name="header">
        <x-parc.page-header :title="$conducteur->name" :subtitle="$conducteur->email"
                            :back="route('admin.conducteurs.index')" back-label="Conducteurs">
            <x-slot name="badge"><x-parc.badge :tone="$conducteur->actif ? 'emerald' : 'slate'">{{ $conducteur->actif ? 'Actif' : 'Désactivé' }}</x-parc.badge></x-slot>

            @if ($conducteur->actif && ! $enCours)
                <x-parc.btn :href="route('admin.affectations.create', ['conducteur_id' => $conducteur->id])">Lui confier un véhicule</x-parc.btn>
            @endif
            <x-parc.btn variant="secondary" :href="route('admin.conducteurs.edit', $conducteur)">Modifier</x-parc.btn>
        </x-parc.page-header>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <x-parc.flash />

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <div class="space-y-6 lg:col-span-1">
                    <section class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200" aria-labelledby="coord">
                        <h2 id="coord" class="text-base font-semibold text-slate-900">Coordonnées</h2>
                        <dl class="mt-4 divide-y divide-slate-100 text-sm">
                            <div class="flex justify-between gap-4 py-2.5"><dt class="text-slate-500">E-mail</dt><dd class="truncate font-medium text-slate-900">{{ $conducteur->email }}</dd></div>
                            <div class="flex justify-between gap-4 py-2.5"><dt class="text-slate-500">Téléphone</dt><dd class="font-medium text-slate-900">{{ $conducteur->telephone ?: '—' }}</dd></div>
                            <div class="flex justify-between gap-4 py-2.5"><dt class="text-slate-500">Signalements</dt><dd class="font-medium tabular-nums text-slate-900">{{ $conducteur->signalements_count }}</dd></div>
                            <div class="flex justify-between gap-4 py-2.5"><dt class="text-slate-500">Compte créé le</dt><dd class="font-medium text-slate-900">{{ $conducteur->created_at->format('d/m/Y') }}</dd></div>
                        </dl>
                    </section>

                    <section class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200" aria-labelledby="actuel">
                        <h2 id="actuel" class="text-base font-semibold text-slate-900">Véhicule actuel</h2>
                        @if ($enCours)
                            <a href="{{ route('admin.vehicules.show', $enCours->vehicule_id) }}" class="mt-4 block rounded-lg p-1 -m-1 hover:bg-slate-50">
                                <x-parc.plate :value="$enCours->vehicule->immatriculation" />
                                <p class="mt-2 text-sm font-medium text-slate-900">{{ $enCours->vehicule->marque }} {{ $enCours->vehicule->modele }}</p>
                                <p class="text-xs text-slate-500">depuis le {{ $enCours->date_debut->format('d/m/Y') }}{{ $enCours->date_fin ? ' · jusqu\'au '.$enCours->date_fin->format('d/m/Y') : '' }}</p>
                            </a>
                            <form method="POST" action="{{ route('admin.affectations.terminer', $enCours) }}" class="mt-4">
                                @csrf @method('PATCH')
                                <x-parc.btn type="submit" variant="secondary" class="w-full">Terminer l'affectation</x-parc.btn>
                            </form>
                        @else
                            <p class="mt-3 text-sm text-slate-500">Aucun véhicule ne lui est confié pour le moment.</p>
                        @endif
                    </section>
                </div>

                <section class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200 lg:col-span-2" aria-labelledby="histo">
                    <div class="border-b border-slate-200 px-6 py-4">
                        <h2 id="histo" class="text-base font-semibold text-slate-900">Historique des affectations</h2>
                    </div>
                    @if ($conducteur->affectations->isEmpty())
                        <x-parc.empty title="Aucune affectation" text="Ce conducteur n'a encore jamais conduit de véhicule du parc." />
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200">
                                <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-600">
                                    <tr>
                                        <th scope="col" class="px-6 py-3">Véhicule</th>
                                        <th scope="col" class="px-6 py-3">Du</th>
                                        <th scope="col" class="px-6 py-3">Au</th>
                                        <th scope="col" class="px-6 py-3">Statut</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($conducteur->affectations as $a)
                                        <tr>
                                            <td class="px-6 py-3">
                                                <a href="{{ route('admin.vehicules.show', $a->vehicule_id) }}" class="flex items-center gap-3">
                                                    <x-parc.plate :value="$a->vehicule->immatriculation" />
                                                    <span class="hidden text-sm text-slate-600 sm:inline">{{ $a->vehicule->marque }} {{ $a->vehicule->modele }}</span>
                                                </a>
                                            </td>
                                            <td class="whitespace-nowrap px-6 py-3 text-sm tabular-nums text-slate-600">{{ $a->date_debut->format('d/m/Y') }}</td>
                                            <td class="whitespace-nowrap px-6 py-3 text-sm tabular-nums text-slate-600">{{ $a->date_fin?->format('d/m/Y') ?? 'Sans fin' }}</td>
                                            <td class="px-6 py-3"><x-parc.statut-affectation :affectation="$a" /></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>
            </div>

            <div class="flex justify-end">
                <x-parc.confirm-delete :action="route('admin.conducteurs.destroy', $conducteur)" :message="'Supprimer définitivement le compte de '.$conducteur->name.' ?'" label="Supprimer ce conducteur" />
            </div>
        </div>
    </div>
</x-app-layout>
