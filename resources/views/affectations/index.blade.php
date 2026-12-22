<x-app-layout>
    <x-slot name="header">
        <x-parc.page-header title="Affectations" subtitle="Qui conduit quel véhicule, et sur quelle période.">
            <x-parc.export-btn :href="route('admin.export.affectations')" />
            <x-parc.btn :href="route('admin.affectations.create')">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z"/></svg>
                Nouvelle affectation
            </x-parc.btn>
        </x-parc.page-header>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <x-parc.flash />

            <x-parc.stats :items="[
                ['label' => 'En cours',  'value' => $stats['en_cours'],  'tone' => 'sky'],
                ['label' => 'À venir',   'value' => $stats['a_venir'],   'tone' => 'violet'],
                ['label' => 'Terminées', 'value' => $stats['terminees'], 'tone' => 'slate'],
            ]" />

            <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
                <form method="GET" action="{{ route('admin.affectations.index') }}" class="flex flex-col gap-3 border-b border-slate-200 p-4 sm:flex-row sm:items-center">
                    <div class="relative flex-1">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd"/></svg>
                        <label for="q" class="sr-only">Rechercher une affectation</label>
                        <input id="q" type="search" name="q" value="{{ $recherche }}" placeholder="Conducteur, immatriculation, marque ou modèle"
                               class="block w-full rounded-lg border-slate-300 pl-9 text-sm focus:border-brand-600 focus:ring-brand-600">
                    </div>
                    <div>
                        <label for="statut" class="sr-only">Filtrer par statut</label>
                        <select id="statut" name="statut" class="block w-full rounded-lg border-slate-300 text-sm focus:border-brand-600 focus:ring-brand-600 sm:w-48">
                            <option value="">Tous les statuts</option>
                            <option value="en_cours" @selected($statut === 'en_cours')>En cours</option>
                            <option value="a_venir" @selected($statut === 'a_venir')>À venir</option>
                            <option value="terminee" @selected($statut === 'terminee')>Terminées</option>
                        </select>
                    </div>
                    <div class="flex items-center gap-3">
                        <x-parc.btn type="submit" variant="secondary">Filtrer</x-parc.btn>
                        @if ($recherche !== '' || $statut)
                            <a href="{{ route('admin.affectations.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800">Réinitialiser</a>
                        @endif
                    </div>
                </form>

                @if ($affectations->isEmpty())
                    @if ($recherche !== '' || $statut)
                        <x-parc.empty title="Aucune affectation trouvée" text="Aucune affectation ne correspond à votre recherche." />
                    @else
                        <x-parc.empty title="Aucune affectation" text="Confiez un véhicule disponible à un conducteur pour commencer.">
                            <x-parc.btn :href="route('admin.affectations.create')">Nouvelle affectation</x-parc.btn>
                        </x-parc.empty>
                    @endif
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-600">
                                <tr>
                                    <th scope="col" class="px-4 py-3">Véhicule</th>
                                    <th scope="col" class="px-4 py-3">Conducteur</th>
                                    <th scope="col" class="px-4 py-3">Du</th>
                                    <th scope="col" class="px-4 py-3">Au</th>
                                    <th scope="col" class="px-4 py-3">Statut</th>
                                    <th scope="col" class="px-4 py-3 text-right"><span class="sr-only">Actions</span></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @foreach ($affectations as $a)
                                    @php($enCours = $a->date_debut->lte(today()) && (! $a->date_fin || $a->date_fin->gte(today())))
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="px-4 py-3">
                                            <a href="{{ route('admin.vehicules.show', $a->vehicule_id) }}" class="flex items-center gap-3">
                                                <x-parc.plate :value="$a->vehicule->immatriculation" />
                                                <span class="hidden text-sm text-slate-600 lg:inline">{{ $a->vehicule->marque }} {{ $a->vehicule->modele }}</span>
                                            </a>
                                        </td>
                                        <td class="px-4 py-3 text-sm font-medium text-slate-900">
                                            <a href="{{ route('admin.conducteurs.show', $a->conducteur_id) }}" class="hover:text-brand-700">{{ $a->conducteur->name }}</a>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3 text-sm tabular-nums text-slate-600">{{ $a->date_debut->format('d/m/Y') }}</td>
                                        <td class="whitespace-nowrap px-4 py-3 text-sm tabular-nums text-slate-600">{{ $a->date_fin?->format('d/m/Y') ?? 'Sans fin' }}</td>
                                        <td class="whitespace-nowrap px-4 py-3"><x-parc.statut-affectation :affectation="$a" /></td>
                                        <td class="whitespace-nowrap px-4 py-3 text-right">
                                            <div class="flex items-center justify-end gap-4">
                                                @if ($enCours)
                                                    <form method="POST" action="{{ route('admin.affectations.terminer', $a) }}" class="inline"
                                                          onsubmit="return confirm('Terminer cette affectation aujourd\'hui ?')">
                                                        @csrf @method('PATCH')
                                                        <button type="submit" class="text-sm font-medium text-brand-700 hover:text-brand-900 focus:outline-none focus-visible:underline">Terminer</button>
                                                    </form>
                                                @endif
                                                <a href="{{ route('admin.affectations.edit', $a) }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">Modifier</a>
                                                <x-parc.confirm-delete :action="route('admin.affectations.destroy', $a)" :message="'Supprimer l\'affectation de '.$a->conducteur->name.' sur '.$a->vehicule->immatriculation.' ?'" />
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($affectations->hasPages())
                        <div class="border-t border-slate-200 px-4 py-3">{{ $affectations->links() }}</div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
