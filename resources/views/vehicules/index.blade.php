<x-app-layout>
    <x-slot name="header">
        <x-parc.page-header title="Véhicules" subtitle="Tous les véhicules du parc, leur état et leur conducteur actuel.">
            <x-parc.export-btn :href="route('admin.export.vehicules', request()->query())" />
            <x-parc.btn :href="route('admin.vehicules.create')">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z"/></svg>
                Ajouter un véhicule
            </x-parc.btn>
        </x-parc.page-header>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <x-parc.flash />

            <x-parc.stats :items="[
                ['label' => 'Véhicules',      'value' => $stats['total'],          'tone' => 'slate'],
                ['label' => 'Disponibles',    'value' => $stats['disponible'],     'tone' => 'emerald'],
                ['label' => 'Affectés',       'value' => $stats['affectes'],       'tone' => 'sky'],
                ['label' => 'En maintenance', 'value' => $stats['en_maintenance'], 'tone' => 'amber'],
                ['label' => 'Hors service',   'value' => $stats['hors_service'],   'tone' => 'rose'],
            ]" />

            <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
                {{-- Recherche et filtres --}}
                <form method="GET" action="{{ route('admin.vehicules.index') }}" class="flex flex-col gap-3 border-b border-slate-200 p-4 sm:flex-row sm:items-center">
                    <div class="relative flex-1">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd"/></svg>
                        <label for="q" class="sr-only">Rechercher un véhicule</label>
                        <input id="q" type="search" name="q" value="{{ $recherche }}" placeholder="Immatriculation, marque ou modèle"
                               class="block w-full rounded-lg border-slate-300 pl-9 text-sm focus:border-brand-600 focus:ring-brand-600">
                    </div>
                    <div>
                        <label for="marque" class="sr-only">Filtrer par marque</label>
                        <select id="marque" name="marque" class="block w-full rounded-lg border-slate-300 text-sm focus:border-brand-600 focus:ring-brand-600 sm:w-44">
                            <option value="">Toutes les marques</option>
                            @foreach ($marques as $m)
                                <option value="{{ $m }}" @selected($marque === $m)>{{ $m }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="etat" class="sr-only">Filtrer par état</label>
                        <select id="etat" name="etat" class="block w-full rounded-lg border-slate-300 text-sm focus:border-brand-600 focus:ring-brand-600 sm:w-48">
                            <option value="">Tous les états</option>
                            <option value="disponible" @selected($etat === 'disponible')>Disponible</option>
                            <option value="affecte" @selected($etat === 'affecte')>Affecté</option>
                            <option value="en_maintenance" @selected($etat === 'en_maintenance')>En maintenance</option>
                            <option value="hors_service" @selected($etat === 'hors_service')>Hors service</option>
                        </select>
                    </div>
                    <div class="flex items-center gap-3">
                        <x-parc.btn type="submit" variant="secondary">Filtrer</x-parc.btn>
                        @if ($recherche !== '' || $etat || $marque)
                            <a href="{{ route('admin.vehicules.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800">Réinitialiser</a>
                        @endif
                    </div>
                </form>

                @if ($vehicules->isEmpty())
                    @if ($recherche !== '' || $etat || $marque)
                        <x-parc.empty title="Aucun véhicule trouvé" text="Aucun véhicule ne correspond à votre recherche. Essayez un autre mot-clé ou retirez un filtre." />
                    @else
                        <x-parc.empty title="Le parc est vide" text="Ajoutez votre premier véhicule pour pouvoir l'affecter à un conducteur.">
                            <x-parc.btn :href="route('admin.vehicules.create')">Ajouter un véhicule</x-parc.btn>
                        </x-parc.empty>
                    @endif
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-600">
                                <tr>
                                    <th scope="col" class="px-4 py-3">Immatriculation</th>
                                    <th scope="col" class="px-4 py-3">Véhicule</th>
                                    <th scope="col" class="px-4 py-3 text-right">Kilométrage</th>
                                    <th scope="col" class="px-4 py-3">État</th>
                                    <th scope="col" class="px-4 py-3">Conducteur actuel</th>
                                    <th scope="col" class="px-4 py-3 text-right"><span class="sr-only">Actions</span></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @foreach ($vehicules as $vehicule)
                                    @php($enCours = $vehicule->affectations->first())
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="whitespace-nowrap px-4 py-3">
                                            <a href="{{ route('admin.vehicules.show', $vehicule) }}" class="focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 rounded-md">
                                                <x-parc.plate :value="$vehicule->immatriculation" />
                                            </a>
                                        </td>
                                        <td class="px-4 py-3 text-sm font-medium text-slate-900">{{ $vehicule->marque }} {{ $vehicule->modele }}</td>
                                        <td class="whitespace-nowrap px-4 py-3 text-right text-sm tabular-nums text-slate-600">{{ number_format($vehicule->kilometrage, 0, ',', "\u{00A0}") }}&nbsp;km</td>
                                        <td class="whitespace-nowrap px-4 py-3"><x-parc.etat-vehicule :etat="$vehicule->etat" :affecte="(bool) $enCours" /></td>
                                        <td class="px-4 py-3 text-sm text-slate-600">{{ $enCours?->conducteur?->name ?? '—' }}</td>
                                        <td class="whitespace-nowrap px-4 py-3 text-right">
                                            <div class="flex items-center justify-end gap-4">
                                                <a href="{{ route('admin.vehicules.show', $vehicule) }}" class="text-sm font-medium text-brand-700 hover:text-brand-900">Voir</a>
                                                <a href="{{ route('admin.vehicules.edit', $vehicule) }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">Modifier</a>
                                                <x-parc.confirm-delete :action="route('admin.vehicules.destroy', $vehicule)" :message="'Supprimer définitivement le véhicule '.$vehicule->immatriculation.' ?'" />
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($vehicules->hasPages())
                        <div class="border-t border-slate-200 px-4 py-3">{{ $vehicules->links() }}</div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
