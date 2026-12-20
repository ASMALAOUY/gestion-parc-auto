<x-app-layout title="Maintenances">
    <x-slot name="header">
        <x-parc.page-header title="Maintenances" :subtitle="$vehicule ? 'Historique de '.$vehicule->immatriculation.' · '.$vehicule->nomComplet() : 'Entretiens planifiés, en cours et historique des interventions.'">
            <x-parc.export-btn :href="route('admin.export.maintenances', request()->query())" />
            <x-parc.btn :href="route('admin.maintenances.create', array_filter(['vehicule_id' => $vehiculeId]))"><x-parc.icon name="plus" class="h-4 w-4" /> Planifier</x-parc.btn>
        </x-parc.page-header>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <x-parc.flash />

            <x-parc.stats :items="[
                ['label' => 'Planifiées', 'value' => $stats['planifiees'], 'tone' => 'violet'],
                ['label' => 'En cours', 'value' => $stats['en_cours'], 'tone' => 'amber'],
                ['label' => 'En retard', 'value' => $stats['en_retard'], 'tone' => 'rose'],
                ['label' => 'Coût cumulé (terminées)', 'value' => number_format($stats['cout_total'], 0, ',', ' ').' MAD', 'tone' => 'emerald'],
            ]" />

            <div class="card overflow-hidden">
                <form method="GET" action="{{ route('admin.maintenances.index') }}" class="grid gap-3 border-b border-slate-200 p-4 sm:grid-cols-2 lg:grid-cols-[1fr_11rem_13rem_9rem_9rem_auto] lg:items-end">
                    <div>
                        <label for="q" class="sr-only">Rechercher</label>
                        <input id="q" type="search" name="q" value="{{ $recherche }}" placeholder="Type, immatriculation, marque…" class="field">
                    </div>
                    <div>
                        <label for="statut" class="sr-only">Statut</label>
                        <select id="statut" name="statut" class="field">
                            <option value="">Tous les statuts</option>
                            @foreach (\App\Models\Maintenance::STATUTS as $cle => [$libelle])
                                <option value="{{ $cle }}" @selected($statut === $cle)>{{ $libelle }}</option>
                            @endforeach
                            <option value="en_retard" @selected($statut === 'en_retard')>En retard</option>
                        </select>
                    </div>
                    <div>
                        <label for="vehicule_id" class="sr-only">Véhicule</label>
                        <select id="vehicule_id" name="vehicule_id" class="field">
                            <option value="">Tous les véhicules</option>
                            @foreach ($vehicules as $v)
                                <option value="{{ $v->id }}" @selected($vehiculeId === $v->id)>{{ $v->immatriculation }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div><label for="du" class="sr-only">Du</label><input id="du" type="date" name="du" value="{{ request('du') }}" class="field" title="Prévue à partir du"></div>
                    <div><label for="au" class="sr-only">Au</label><input id="au" type="date" name="au" value="{{ request('au') }}" class="field" title="Prévue jusqu'au"></div>
                    <div class="flex items-center gap-3">
                        <x-parc.btn type="submit" variant="secondary">Filtrer</x-parc.btn>
                        @if ($recherche !== '' || $statut || $vehiculeId || request('du') || request('au'))
                            <a href="{{ route('admin.maintenances.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800">Réinitialiser</a>
                        @endif
                    </div>
                </form>

                @if ($maintenances->isEmpty())
                    <x-parc.empty title="Aucune intervention" text="Aucune maintenance ne correspond à ces critères.">
                        <x-parc.btn :href="route('admin.maintenances.create')">Planifier une intervention</x-parc.btn>
                    </x-parc.empty>
                @else
                    <div class="overflow-x-auto">
                        <table class="table-parc min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-600">
                                <tr>
                                    <th class="px-4 py-3">Véhicule</th>
                                    <th class="px-4 py-3">Intervention</th>
                                    <th class="px-4 py-3">Date prévue</th>
                                    <th class="px-4 py-3">Statut</th>
                                    <th class="px-4 py-3 text-right">Coût</th>
                                    <th class="px-4 py-3 text-right"><span class="sr-only">Actions</span></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($maintenances as $m)
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="whitespace-nowrap px-4 py-3">
                                            <x-parc.plate :value="$m->vehicule->immatriculation" />
                                            <p class="mt-1 text-xs text-slate-500">{{ $m->vehicule->nomComplet() }}</p>
                                        </td>
                                        <td class="px-4 py-3 text-sm font-medium text-slate-900">{{ $m->type }}</td>
                                        <td class="whitespace-nowrap px-4 py-3 text-sm tabular-nums text-slate-600">{{ $m->date_prevue->format('d/m/Y') }}</td>
                                        <td class="whitespace-nowrap px-4 py-3"><x-parc.statut-maintenance :maintenance="$m" /></td>
                                        <td class="whitespace-nowrap px-4 py-3 text-right text-sm text-slate-600"><x-parc.money :value="$m->cout" /></td>
                                        <td class="whitespace-nowrap px-4 py-3 text-right">
                                            <div class="flex items-center justify-end gap-4">
                                                <a href="{{ route('admin.maintenances.show', $m) }}" class="text-sm font-medium text-brand-700 hover:text-brand-900">Voir</a>
                                                <a href="{{ route('admin.maintenances.edit', $m) }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">Modifier</a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if ($maintenances->hasPages())
                        <div class="border-t border-slate-200 px-4 py-3">{{ $maintenances->links() }}</div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
