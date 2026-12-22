<x-app-layout title="Maintenances">
    <x-slot name="header">
        <x-parc.page-header title="Maintenances" :subtitle="$vehicule ? 'Entretiens de '.$vehicule->nomComplet().' ('.$vehicule->immatriculation.')' : 'Entretiens de votre véhicule'" />
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (! $vehicule)
                <section class="card"><x-parc.empty title="Aucun véhicule affecté" text="Les maintenances s'affichent dès qu'un véhicule vous est confié." /></section>
            @else
                <section class="card overflow-hidden" aria-labelledby="prog">
                    <h2 id="prog" class="card-title border-b border-slate-100 px-5 py-4">Programmées</h2>
                    @forelse ($programmees as $m)
                        <div class="flex items-start gap-4 border-b border-slate-100 px-5 py-4 last:border-0">
                            <div class="w-14 shrink-0 rounded-lg bg-slate-50 py-1.5 text-center ring-1 ring-slate-200">
                                <p class="font-display text-lg font-semibold leading-none tabular-nums text-slate-900">{{ $m->date_prevue->format('d') }}</p>
                                <p class="mt-0.5 text-[11px] text-slate-500">{{ $m->date_prevue->translatedFormat('M Y') }}</p>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-slate-900">{{ $m->type }}</p>
                                @if ($m->description)<p class="mt-0.5 text-sm text-slate-600">{{ \Illuminate\Support\Str::limit($m->description, 140) }}</p>@endif
                                <p class="mt-1 text-xs text-slate-500">{{ $m->date_prevue->diffForHumans() }}</p>
                            </div>
                            <x-parc.statut-maintenance :maintenance="$m" />
                        </div>
                    @empty
                        <x-parc.empty title="Aucune maintenance programmée" text="Vous serez notifié(e) dès qu'une intervention est planifiée." />
                    @endforelse
                </section>

                <section class="card overflow-hidden" aria-labelledby="hist">
                    <h2 id="hist" class="card-title border-b border-slate-100 px-5 py-4">Historique</h2>
                    @forelse ($historique as $m)
                        <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-3 last:border-0">
                            <div class="min-w-0"><p class="truncate text-sm font-medium text-slate-900">{{ $m->type }}</p><p class="text-xs tabular-nums text-slate-500">{{ ($m->date_realisation ?? $m->date_prevue)->format('d/m/Y') }}</p></div>
                            <x-parc.statut-maintenance :maintenance="$m" />
                        </div>
                    @empty
                        <x-parc.empty title="Pas d'historique" text="Les interventions terminées apparaîtront ici." />
                    @endforelse
                </section>
            @endif
        </div>
    </div>
</x-app-layout>
