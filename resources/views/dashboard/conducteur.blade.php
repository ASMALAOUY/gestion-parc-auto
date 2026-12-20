@php
    $d = $donnees;
    $vehicule = $d['vehicule'];
    $prenom = explode(' ', trim(auth()->user()->name))[0];
    $heure = now()->hour;
    $salut = $heure < 18 ? 'Bonjour' : 'Bonsoir';
@endphp
<x-app-layout title="Accueil">
    <x-slot name="header">
        <x-parc.page-header :title="$salut.', '.$prenom" :subtitle="ucfirst(now()->translatedFormat('l j F Y'))" />
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <x-parc.flash />

            {{-- Mon véhicule --}}
            @if ($vehicule)
                <section class="overflow-hidden rounded-2xl bg-brand-950 text-white shadow-card" aria-labelledby="mon-vehicule">
                    <div class="relative p-6 sm:p-8">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <h2 id="mon-vehicule" class="text-sm font-medium text-brand-300">Votre véhicule</h2>
                                <p class="mt-2 font-display text-3xl font-semibold tracking-tight">{{ $vehicule->nomComplet() }}</p>
                                <div class="mt-3"><x-parc.plate :value="$vehicule->immatriculation" size="lg" /></div>
                            </div>
                            <x-parc.etat-vehicule :etat="$vehicule->etat" :affecte="true" class="!ring-0" />
                        </div>

                        <dl class="mt-6 grid grid-cols-2 gap-4 border-t border-white/10 pt-5 text-sm sm:grid-cols-3">
                            <div><dt class="text-brand-300">Kilométrage</dt><dd class="mt-0.5 font-semibold tabular-nums">{{ number_format($vehicule->kilometrage, 0, ',', "\u{00A0}") }}&nbsp;km</dd></div>
                            <div><dt class="text-brand-300">Affecté depuis</dt><dd class="mt-0.5 font-semibold tabular-nums">{{ $d['affectation']->date_debut->format('d/m/Y') }}</dd></div>
                            <div class="col-span-2 sm:col-span-1"><dt class="text-brand-300">Jusqu'au</dt><dd class="mt-0.5 font-semibold tabular-nums">{{ $d['affectation']->date_fin?->format('d/m/Y') ?? 'Sans date de fin' }}</dd></div>
                        </dl>

                        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                            <a href="{{ route('conducteur.signalements.create') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-amber-400 px-5 py-3 text-sm font-semibold text-amber-950 shadow-sm hover:bg-amber-300">
                                <x-parc.icon name="alert" class="h-5 w-5" /> Signaler un problème
                            </a>
                            <a href="{{ route('conducteur.vehicule') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-white/10 px-5 py-3 text-sm font-semibold text-white ring-1 ring-inset ring-white/20 hover:bg-white/15">
                                Détails du véhicule
                            </a>
                        </div>
                    </div>
                </section>
            @else
                <section class="card"><x-parc.empty title="Aucun véhicule affecté" text="Le responsable du parc ne vous a pas encore confié de véhicule. Vous serez prévenu(e) ici dès que ce sera fait." /></section>
            @endif

            <div class="grid gap-6 lg:grid-cols-2">
                {{-- Prochaines maintenances --}}
                <section class="card overflow-hidden" aria-labelledby="prochaines">
                    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                        <h2 id="prochaines" class="card-title">Prochaines maintenances</h2>
                        <a href="{{ route('conducteur.maintenances') }}" class="text-sm font-medium text-brand-700 hover:text-brand-900">Voir tout</a>
                    </div>
                    @forelse ($d['maintenances'] as $m)
                        <div class="flex items-center gap-4 border-b border-slate-100 px-5 py-3 last:border-0">
                            <div class="w-14 shrink-0 rounded-lg bg-slate-50 py-1.5 text-center ring-1 ring-slate-200">
                                <p class="font-display text-lg font-semibold leading-none tabular-nums text-slate-900">{{ $m->date_prevue->format('d') }}</p>
                                <p class="mt-0.5 text-[11px] text-slate-500">{{ $m->date_prevue->translatedFormat('M') }}</p>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-slate-900">{{ $m->type }}</p>
                                <p class="text-xs text-slate-500">{{ $m->date_prevue->diffForHumans() }}</p>
                            </div>
                            <x-parc.statut-maintenance :maintenance="$m" />
                        </div>
                    @empty
                        <x-parc.empty title="Aucune maintenance prévue" text="Rien n'est programmé sur votre véhicule pour le moment." />
                    @endforelse
                </section>

                {{-- Mes signalements --}}
                <section class="card overflow-hidden" aria-labelledby="mes-sign">
                    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                        <h2 id="mes-sign" class="card-title">Mes signalements</h2>
                        <a href="{{ route('conducteur.signalements.index') }}" class="text-sm font-medium text-brand-700 hover:text-brand-900">Voir tout</a>
                    </div>
                    <div class="grid grid-cols-3 divide-x divide-slate-100 border-b border-slate-100 text-center">
                        @foreach ([['en_attente', 'En attente', 'text-rose-600'], ['en_cours', 'Pris en charge', 'text-amber-600'], ['resolu', 'Résolus', 'text-emerald-600']] as [$cle, $libelle, $couleur])
                            <a href="{{ route('conducteur.signalements.index', ['statut' => $cle]) }}" class="px-2 py-3 hover:bg-slate-50">
                                <p class="font-display text-2xl font-semibold tabular-nums {{ $couleur }}">{{ $d['signalements'][$cle] }}</p>
                                <p class="text-xs text-slate-500">{{ $libelle }}</p>
                            </a>
                        @endforeach
                    </div>
                    @forelse ($d['derniers_signalements'] as $s)
                        <a href="{{ route('conducteur.signalements.show', $s) }}" class="flex items-center gap-4 border-b border-slate-100 px-5 py-3 last:border-0 hover:bg-slate-50">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-slate-900">{{ \Illuminate\Support\Str::limit($s->description, 52) }}</p>
                                <p class="text-xs text-slate-500">{{ $s->date_signalement->diffForHumans() }}</p>
                            </div>
                            <x-parc.statut-signalement :signalement="$s" />
                        </a>
                    @empty
                        <x-parc.empty title="Aucun signalement" text="Une panne ou un voyant allumé ? Signalez-le en deux minutes." />
                    @endforelse
                </section>
            </div>

            {{-- Notifications récentes --}}
            <section class="card overflow-hidden" aria-labelledby="notifs">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <h2 id="notifs" class="card-title">Dernières notifications</h2>
                    <a href="{{ route('notifications.index') }}" class="text-sm font-medium text-brand-700 hover:text-brand-900">Voir tout</a>
                </div>
                @forelse ($notifications as $n)
                    <a href="{{ route('notifications.lire', $n) }}" class="flex gap-3 border-b border-slate-100 px-5 py-3 last:border-0 hover:bg-slate-50">
                        <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $n->est_lue ? 'bg-slate-200' : 'bg-brand-500' }}" aria-hidden="true"></span>
                        <span class="min-w-0">
                            <span class="block text-sm {{ $n->est_lue ? 'text-slate-600' : 'font-medium text-slate-900' }}">{{ $n->message }}</span>
                            <span class="mt-0.5 block text-xs text-slate-400">{{ $n->date_creation->diffForHumans() }}</span>
                        </span>
                    </a>
                @empty
                    <x-parc.empty title="Aucune notification" text="Vous serez prévenu(e) des maintenances et des réponses à vos signalements." />
                @endforelse
            </section>
        </div>
    </div>
</x-app-layout>
