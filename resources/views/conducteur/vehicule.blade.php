<x-app-layout title="Mon véhicule">
    <x-slot name="header">
        <x-parc.page-header title="Mon véhicule" subtitle="Caractéristiques et état du véhicule qui vous est affecté." />
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <x-parc.flash />

            @if ($vehicule)
                <div class="grid gap-6 lg:grid-cols-3">
                    <section class="card p-6 lg:col-span-2" aria-labelledby="fiche">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <h2 id="fiche" class="font-display text-2xl font-semibold tracking-tight text-slate-900">{{ $vehicule->nomComplet() }}</h2>
                                <div class="mt-2"><x-parc.plate :value="$vehicule->immatriculation" size="lg" /></div>
                            </div>
                            <x-parc.etat-vehicule :etat="$vehicule->etat" :affecte="true" />
                        </div>
                        <dl class="mt-6 divide-y divide-slate-100 text-sm">
                            <div class="flex justify-between gap-4 py-2.5"><dt class="text-slate-500">Marque</dt><dd class="font-medium text-slate-900">{{ $vehicule->marque }}</dd></div>
                            <div class="flex justify-between gap-4 py-2.5"><dt class="text-slate-500">Modèle</dt><dd class="font-medium text-slate-900">{{ $vehicule->modele }}</dd></div>
                            <div class="flex justify-between gap-4 py-2.5"><dt class="text-slate-500">Kilométrage</dt><dd class="font-medium tabular-nums text-slate-900">{{ number_format($vehicule->kilometrage, 0, ',', "\u{00A0}") }}&nbsp;km</dd></div>
                            <div class="flex justify-between gap-4 py-2.5"><dt class="text-slate-500">Affecté depuis le</dt><dd class="font-medium tabular-nums text-slate-900">{{ $affectation->date_debut->format('d/m/Y') }}</dd></div>
                            <div class="flex justify-between gap-4 py-2.5"><dt class="text-slate-500">Jusqu'au</dt><dd class="font-medium tabular-nums text-slate-900">{{ $affectation->date_fin?->format('d/m/Y') ?? 'Sans date de fin' }}</dd></div>
                            <div class="flex justify-between gap-4 py-2.5"><dt class="text-slate-500">Dernier entretien</dt><dd class="font-medium text-slate-900">{{ $derniereMaintenance ? $derniereMaintenance->type.' ('.($derniereMaintenance->date_realisation ?? $derniereMaintenance->date_prevue)->format('d/m/Y').')' : '—' }}</dd></div>
                        </dl>
                        <div class="mt-6">
                            <x-parc.btn :href="route('conducteur.signalements.create')" variant="warning"><x-parc.icon name="alert" class="h-4 w-4" /> Signaler un problème</x-parc.btn>
                        </div>
                    </section>

                    <section class="card p-6" aria-labelledby="prochaine">
                        <h2 id="prochaine" class="card-title">Prochaine affectation</h2>
                        @if ($prochaine)
                            <p class="mt-3 text-sm text-slate-700">{{ $prochaine->vehicule->nomComplet() }} ({{ $prochaine->vehicule->immatriculation }})<br><span class="text-slate-500">à partir du {{ $prochaine->date_debut->format('d/m/Y') }}</span></p>
                        @else
                            <p class="mt-3 text-sm text-slate-500">Aucune autre affectation programmée.</p>
                        @endif
                    </section>
                </div>
            @else
                <section class="card"><x-parc.empty title="Aucun véhicule affecté" text="Le responsable du parc ne vous a pas encore confié de véhicule.">
                    @if ($prochaine)<p class="text-sm text-slate-600">Prochaine affectation : {{ $prochaine->vehicule->nomComplet() }} dès le {{ $prochaine->date_debut->format('d/m/Y') }}.</p>@endif
                </x-parc.empty></section>
            @endif

            <section class="card overflow-hidden" aria-labelledby="histo">
                <h2 id="histo" class="card-title border-b border-slate-100 px-6 py-4">Mes affectations</h2>
                @forelse ($historique as $a)
                    <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-6 py-3 last:border-0">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium text-slate-900">{{ $a->vehicule->nomComplet() }} · {{ $a->vehicule->immatriculation }}</p>
                            <p class="text-xs tabular-nums text-slate-500">du {{ $a->date_debut->format('d/m/Y') }} {{ $a->date_fin ? 'au '.$a->date_fin->format('d/m/Y') : '(sans fin)' }}</p>
                        </div>
                        <x-parc.statut-affectation :affectation="$a" />
                    </div>
                @empty
                    <x-parc.empty title="Aucune affectation" text="Votre historique apparaîtra ici." />
                @endforelse
            </section>
        </div>
    </div>
</x-app-layout>
