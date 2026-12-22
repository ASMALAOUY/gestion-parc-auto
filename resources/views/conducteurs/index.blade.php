<x-app-layout>
    <x-slot name="header">
        <x-parc.page-header title="Conducteurs" subtitle="Les comptes des conducteurs et le véhicule qui leur est confié.">
            <x-parc.btn :href="route('admin.conducteurs.create')">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z"/></svg>
                Ajouter un conducteur
            </x-parc.btn>
        </x-parc.page-header>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <x-parc.flash />

            <x-parc.stats :items="[
                ['label' => 'Conducteurs',       'value' => $stats['total'],      'tone' => 'slate'],
                ['label' => 'Comptes actifs',    'value' => $stats['actifs'],     'tone' => 'emerald'],
                ['label' => 'Avec un véhicule',  'value' => $stats['en_service'], 'tone' => 'sky'],
            ]" />

            <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
                <form method="GET" action="{{ route('admin.conducteurs.index') }}" class="flex flex-col gap-3 border-b border-slate-200 p-4 sm:flex-row sm:items-center">
                    <div class="relative flex-1">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd"/></svg>
                        <label for="q" class="sr-only">Rechercher un conducteur</label>
                        <input id="q" type="search" name="q" value="{{ $recherche }}" placeholder="Nom, e-mail ou téléphone"
                               class="block w-full rounded-lg border-slate-300 pl-9 text-sm focus:border-brand-600 focus:ring-brand-600">
                    </div>
                    <div>
                        <label for="statut" class="sr-only">Filtrer par statut du compte</label>
                        <select id="statut" name="statut" class="block w-full rounded-lg border-slate-300 text-sm focus:border-brand-600 focus:ring-brand-600 sm:w-48">
                            <option value="">Tous les comptes</option>
                            <option value="actif" @selected($statut === 'actif')>Actifs</option>
                            <option value="inactif" @selected($statut === 'inactif')>Désactivés</option>
                        </select>
                    </div>
                    <div class="flex items-center gap-3">
                        <x-parc.btn type="submit" variant="secondary">Filtrer</x-parc.btn>
                        @if ($recherche !== '' || $statut)
                            <a href="{{ route('admin.conducteurs.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800">Réinitialiser</a>
                        @endif
                    </div>
                </form>

                @if ($conducteurs->isEmpty())
                    @if ($recherche !== '' || $statut)
                        <x-parc.empty title="Aucun conducteur trouvé" text="Aucun conducteur ne correspond à votre recherche." />
                    @else
                        <x-parc.empty title="Aucun conducteur" text="Créez le compte d'un conducteur pour pouvoir lui confier un véhicule.">
                            <x-parc.btn :href="route('admin.conducteurs.create')">Ajouter un conducteur</x-parc.btn>
                        </x-parc.empty>
                    @endif
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-600">
                                <tr>
                                    <th scope="col" class="px-4 py-3">Conducteur</th>
                                    <th scope="col" class="px-4 py-3">Téléphone</th>
                                    <th scope="col" class="px-4 py-3">Véhicule actuel</th>
                                    <th scope="col" class="px-4 py-3">Compte</th>
                                    <th scope="col" class="px-4 py-3 text-right"><span class="sr-only">Actions</span></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @foreach ($conducteurs as $c)
                                    @php($enCours = $c->affectations->first())
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="px-4 py-3">
                                            <a href="{{ route('admin.conducteurs.show', $c) }}" class="group flex items-center gap-3">
                                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-100 text-sm font-semibold text-brand-800" aria-hidden="true">{{ mb_strtoupper(mb_substr($c->name, 0, 1)) }}</span>
                                                <span class="min-w-0">
                                                    <span class="block truncate text-sm font-medium text-slate-900 group-hover:text-brand-700">{{ $c->name }}</span>
                                                    <span class="block truncate text-xs text-slate-500">{{ $c->email }}</span>
                                                </span>
                                            </a>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-600">{{ $c->telephone ?: '—' }}</td>
                                        <td class="px-4 py-3">
                                            @if ($enCours)
                                                <div class="flex items-center gap-2">
                                                    <x-parc.plate :value="$enCours->vehicule->immatriculation" />
                                                    <span class="hidden text-sm text-slate-600 xl:inline">{{ $enCours->vehicule->marque }} {{ $enCours->vehicule->modele }}</span>
                                                </div>
                                            @else
                                                <span class="text-sm text-slate-400">Aucun</span>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3">
                                            <x-parc.badge :tone="$c->actif ? 'emerald' : 'slate'">{{ $c->actif ? 'Actif' : 'Désactivé' }}</x-parc.badge>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3 text-right">
                                            <div class="flex items-center justify-end gap-4">
                                                <a href="{{ route('admin.conducteurs.show', $c) }}" class="text-sm font-medium text-brand-700 hover:text-brand-900">Voir</a>
                                                <a href="{{ route('admin.conducteurs.edit', $c) }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">Modifier</a>
                                                <form method="POST" action="{{ route('admin.conducteurs.statut', $c) }}" class="inline">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" class="text-sm font-medium text-slate-600 hover:text-slate-900 focus:outline-none focus-visible:underline">{{ $c->actif ? 'Désactiver' : 'Réactiver' }}</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($conducteurs->hasPages())
                        <div class="border-t border-slate-200 px-4 py-3">{{ $conducteurs->links() }}</div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
