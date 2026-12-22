<x-app-layout>
    <x-slot name="header">
        <x-parc.page-header :title="$vehicule->marque.' '.$vehicule->modele"
                            :back="route('admin.vehicules.index')" back-label="Véhicules">
            <x-slot name="lead"><x-parc.plate :value="$vehicule->immatriculation" size="lg" /></x-slot>
            <x-slot name="badge"><x-parc.etat-vehicule :etat="$vehicule->etat" :affecte="(bool) $enCours" /></x-slot>

            @if ($vehicule->etat === 'disponible' && ! $enCours)
                <x-parc.btn :href="route('admin.affectations.create', ['vehicule_id' => $vehicule->id])">Affecter à un conducteur</x-parc.btn>
            @endif
            <x-parc.btn variant="secondary" :href="route('admin.vehicules.edit', $vehicule)">Modifier</x-parc.btn>
        </x-parc.page-header>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <x-parc.flash />

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                {{-- Colonne de gauche : informations --}}
                <div class="space-y-6 lg:col-span-1">
                    <section class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200" aria-labelledby="infos">
                        <h2 id="infos" class="text-base font-semibold text-slate-900">Informations</h2>
                        <dl class="mt-4 divide-y divide-slate-100 text-sm">
                            <div class="flex justify-between gap-4 py-2.5"><dt class="text-slate-500">Marque</dt><dd class="font-medium text-slate-900">{{ $vehicule->marque }}</dd></div>
                            <div class="flex justify-between gap-4 py-2.5"><dt class="text-slate-500">Modèle</dt><dd class="font-medium text-slate-900">{{ $vehicule->modele }}</dd></div>
                            <div class="flex justify-between gap-4 py-2.5"><dt class="text-slate-500">Kilométrage</dt><dd class="font-medium tabular-nums text-slate-900">{{ number_format($vehicule->kilometrage, 0, ',', "\u{00A0}") }}&nbsp;km</dd></div>
                            <div class="flex justify-between gap-4 py-2.5"><dt class="text-slate-500">Ajouté le</dt><dd class="font-medium text-slate-900">{{ $vehicule->created_at->format('d/m/Y') }}</dd></div>
                        </dl>
                    </section>

                    <section class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200" aria-labelledby="actuel">
                        <h2 id="actuel" class="text-base font-semibold text-slate-900">Conducteur actuel</h2>
                        @if ($enCours)
                            <div class="mt-4 flex items-center gap-3">
                                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-teal-100 text-sm font-semibold text-teal-800" aria-hidden="true">{{ mb_strtoupper(mb_substr($enCours->conducteur->name, 0, 1)) }}</span>
                                <div class="min-w-0">
                                    <a href="{{ route('admin.conducteurs.show', $enCours->conducteur_id) }}" class="block truncate text-sm font-semibold text-slate-900 hover:text-teal-700">{{ $enCours->conducteur->name }}</a>
                                    <p class="text-xs text-slate-500">depuis le {{ $enCours->date_debut->format('d/m/Y') }}{{ $enCours->date_fin ? ' · jusqu\'au '.$enCours->date_fin->format('d/m/Y') : '' }}</p>
                                </div>
                            </div>
                            <form method="POST" action="{{ route('admin.affectations.terminer', $enCours) }}" class="mt-4">
                                @csrf @method('PATCH')
                                <x-parc.btn type="submit" variant="secondary" class="w-full">Terminer l'affectation</x-parc.btn>
                            </form>
                        @else
                            <p class="mt-3 text-sm text-slate-500">Ce véhicule n'a pas de conducteur pour le moment.</p>
                        @endif
                    </section>
                </div>

                {{-- Colonne de droite : historiques --}}
                <div class="space-y-6 lg:col-span-2">
                    <section class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200" aria-labelledby="histo">
                        <div class="border-b border-slate-200 px-6 py-4">
                            <h2 id="histo" class="text-base font-semibold text-slate-900">Historique des affectations</h2>
                        </div>
                        @if ($vehicule->affectations->isEmpty())
                            <x-parc.empty title="Aucune affectation" text="Ce véhicule n'a encore jamais été confié à un conducteur." />
                        @else
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-slate-200">
                                    <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-600">
                                        <tr>
                                            <th scope="col" class="px-6 py-3">Conducteur</th>
                                            <th scope="col" class="px-6 py-3">Du</th>
                                            <th scope="col" class="px-6 py-3">Au</th>
                                            <th scope="col" class="px-6 py-3">Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach ($vehicule->affectations as $a)
                                            <tr>
                                                <td class="px-6 py-3 text-sm font-medium text-slate-900">
                                                    <a href="{{ route('admin.conducteurs.show', $a->conducteur_id) }}" class="hover:text-teal-700">{{ $a->conducteur->name }}</a>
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

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <section class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200" aria-labelledby="maint">
                            <h2 id="maint" class="text-base font-semibold text-slate-900">Dernières maintenances</h2>
                            @forelse ($vehicule->maintenances as $m)
                                <div class="mt-3 flex items-start justify-between gap-3 text-sm">
                                    <div>
                                        <p class="font-medium text-slate-900">{{ $m->type }}</p>
                                        <p class="text-xs text-slate-500">prévue le {{ $m->date_prevue->format('d/m/Y') }}</p>
                                    </div>
                                    <x-parc.badge :tone="['planifiee' => 'violet', 'en_cours' => 'amber', 'terminee' => 'emerald', 'annulee' => 'slate'][$m->statut] ?? 'slate'">{{ ['planifiee' => 'Planifiée', 'en_cours' => 'En cours', 'terminee' => 'Terminée', 'annulee' => 'Annulée'][$m->statut] ?? $m->statut }}</x-parc.badge>
                                </div>
                            @empty
                                <p class="mt-3 text-sm text-slate-500">Aucune maintenance enregistrée.</p>
                            @endforelse
                        </section>

                        <section class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200" aria-labelledby="sign">
                            <h2 id="sign" class="text-base font-semibold text-slate-900">Derniers signalements</h2>
                            @forelse ($vehicule->signalements as $s)
                                <div class="mt-3 flex items-start justify-between gap-3 text-sm">
                                    <div class="min-w-0">
                                        <p class="truncate font-medium text-slate-900">{{ \Illuminate\Support\Str::limit($s->description, 48) }}</p>
                                        <p class="text-xs text-slate-500">{{ $s->date_signalement->format('d/m/Y') }}</p>
                                    </div>
                                    <x-parc.badge :tone="['en_attente' => 'amber', 'en_cours' => 'sky', 'resolu' => 'emerald'][$s->statut] ?? 'slate'">{{ ['en_attente' => 'En attente', 'en_cours' => 'En cours', 'resolu' => 'Résolu'][$s->statut] ?? $s->statut }}</x-parc.badge>
                                </div>
                            @empty
                                <p class="mt-3 text-sm text-slate-500">Aucun signalement.</p>
                            @endforelse
                        </section>
                    </div>

                    <div class="flex justify-end">
                        <x-parc.confirm-delete :action="route('admin.vehicules.destroy', $vehicule)" :message="'Supprimer définitivement le véhicule '.$vehicule->immatriculation.' ?'" label="Supprimer ce véhicule" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
