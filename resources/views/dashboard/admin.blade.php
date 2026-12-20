@php
    $d = $donnees;
    $actif = fn (string $cle) => in_array($cle, $widgets, true);
    $etats = [
        ['disponible', 'Disponibles', '#10b981', 'bg-emerald-500'],
        ['affecte', 'Affectés', '#0ea5e9', 'bg-sky-500'],
        ['en_maintenance', 'En maintenance', '#f59e0b', 'bg-amber-500'],
        ['hors_service', 'Hors service', '#f43f5e', 'bg-rose-500'],
    ];
    $statutsSignalement = [
        ['en_attente', 'En attente', '#f43f5e', 'bg-rose-500'],
        ['en_cours', 'Pris en charge', '#f59e0b', 'bg-amber-500'],
        ['resolu', 'Résolus', '#10b981', 'bg-emerald-500'],
    ];
    $totalSignalements = array_sum($d['signalements']);
    $mad = fn ($v) => number_format($v, 0, ',', "\u{00A0}").' MAD';
    $cfgEtat = ['type' => 'doughnut', 'labels' => array_column($etats, 1), 'colors' => array_column($etats, 2),
        'values' => array_map(fn ($e) => $d['etat_parc'][$e[0]], $etats)];
    $cfgSign = ['type' => 'doughnut', 'labels' => array_column($statutsSignalement, 1), 'colors' => array_column($statutsSignalement, 2),
        'values' => array_map(fn ($e) => $d['signalements'][$e[0]], $statutsSignalement)];
    $cfgCouts = ['type' => 'bar', 'money' => true, 'color' => '#2358af', 'labels' => $d['couts_par_mois']['labels'], 'values' => $d['couts_par_mois']['values']];
    $cfgTypes = ['type' => 'bar', 'horizontal' => true, 'color' => '#f59e0b', 'labels' => $d['types']['labels'], 'values' => $d['types']['values']];
@endphp
<x-app-layout title="Tableau de bord">
    <x-slot name="header">
        <x-parc.page-header title="Tableau de bord" :subtitle="ucfirst(now()->translatedFormat('l j F Y')).' · vue d\'ensemble du parc'">
            <button type="button" @click="$dispatch('basculer-personnalisation')"
                    class="inline-flex items-center gap-2 rounded-lg bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50">
                <x-parc.icon name="sliders" class="h-4 w-4" /> Personnaliser
            </button>
            <x-parc.btn :href="route('admin.maintenances.create')"><x-parc.icon name="plus" class="h-4 w-4" /> Planifier une intervention</x-parc.btn>
        </x-parc.page-header>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <x-parc.flash />

            {{-- Personnalisation de l'affichage --}}
            <form method="POST" action="{{ route('admin.dashboard.preferences') }}"
                  x-data="{ ouvert: false }" x-cloak x-show="ouvert" x-transition
                  @basculer-personnalisation.window="ouvert = !ouvert"
                  class="card p-5">
                @csrf @method('PATCH')
                <h2 class="card-title">Éléments affichés sur votre tableau de bord</h2>
                <p class="mt-1 text-sm text-slate-500">Cochez ce que vous voulez voir. Votre choix est enregistré sur votre compte.</p>
                <div class="mt-4 grid gap-x-6 gap-y-2 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($tousLesWidgets as $cle => $libelle)
                        <label class="flex items-center gap-2.5 rounded-lg px-2 py-1.5 text-sm text-slate-700 hover:bg-slate-50">
                            <input type="checkbox" name="widgets[]" value="{{ $cle }}" @checked($actif($cle))
                                   class="h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-600">
                            {{ $libelle }}
                        </label>
                    @endforeach
                </div>
                <div class="mt-4 flex items-center gap-3">
                    <x-primary-button>Enregistrer l'affichage</x-primary-button>
                    <button type="button" @click="ouvert = false" class="text-sm font-medium text-slate-500 hover:text-slate-800">Fermer</button>
                </div>
            </form>

            @if (empty($widgets))
                <div class="card"><x-parc.empty title="Votre tableau de bord est vide" text="Utilisez « Personnaliser » pour choisir les indicateurs et graphiques à afficher." /></div>
            @endif

            {{-- Indicateurs clés --}}
            @if ($actif('kpis'))
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <x-parc.stat-card label="Véhicules du parc" :value="$d['total']" icon="car" tone="brand"
                        :hint="($d['etat_parc']['disponible'] + $d['etat_parc']['affecte']).' en état de rouler'" :href="route('admin.vehicules.index')" />
                    <x-parc.stat-card label="Disponibilité du parc" :value="$d['taux_disponibilite'].' %'" icon="gauge" tone="emerald"
                        :hint="$d['affectations_en_cours'].' affectation(s) en cours'" :href="route('admin.affectations.index', ['statut' => 'en_cours'])" />
                    <x-parc.stat-card label="Pannes à traiter" :value="$d['signalements']['en_attente']" icon="alert" :tone="$d['signalements']['en_attente'] > 0 ? 'rose' : 'emerald'"
                        :hint="$d['signalements']['en_cours'].' en cours de prise en charge'" :href="route('admin.signalements.index', ['statut' => 'en_attente'])" />
                    <x-parc.stat-card label="Maintenances actives" :value="$d['maintenances_actives']" icon="wrench" tone="amber"
                        :hint="$d['maintenances_en_retard'] > 0 ? $d['maintenances_en_retard'].' en retard' : 'Aucun retard'" :href="route('admin.maintenances.index', ['statut' => 'en_cours'])" />
                    <x-parc.stat-card label="Conducteurs en service" :value="$d['conducteurs_en_service'].' / '.$d['conducteurs_actifs']" icon="users" tone="sky"
                        hint="avec un véhicule aujourd'hui" :href="route('admin.conducteurs.index')" />
                    <x-parc.stat-card label="Coût du mois en cours" :value="$mad($d['cout_mois'])" icon="coins" tone="violet"
                        hint="interventions terminées" :href="route('admin.maintenances.index', ['statut' => 'terminee'])" />
                    <x-parc.stat-card label="Coût total des interventions" :value="$mad($d['cout_total'])" icon="chart" tone="brand"
                        hint="depuis le début du suivi" />
                    <x-parc.stat-card label="Pannes résolues" :value="$d['signalements']['resolu']" icon="check-circle" tone="emerald"
                        :hint="$totalSignalements.' signalement(s) au total'" :href="route('admin.signalements.index', ['statut' => 'resolu'])" />
                </div>
            @endif

            {{-- Graphiques : état du parc + coûts --}}
            @if ($actif('etat_parc') || $actif('couts'))
                <div class="grid gap-6 lg:grid-cols-3">
                    @if ($actif('etat_parc'))
                        <section class="card p-5 {{ $actif('couts') ? '' : 'lg:col-span-3' }}" aria-labelledby="g-etat">
                            <h2 id="g-etat" class="card-title">État du parc</h2>
                            @if ($d['total'] > 0)
                                <div class="mt-4 flex items-center gap-5">
                                    <div class="relative h-40 w-40 shrink-0">
                                        <canvas role="img" aria-label="Répartition des véhicules par état"
                                                data-chart="{{ json_encode($cfgEtat) }}"></canvas>
                                        <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                                            <span class="font-display text-3xl font-semibold tabular-nums text-slate-900">{{ $d['total'] }}</span>
                                            <span class="text-xs text-slate-500">véhicules</span>
                                        </div>
                                    </div>
                                    <ul class="flex-1 space-y-2 text-sm">
                                        @foreach ($etats as [$cle, $libelle, , $puce])
                                            <li class="flex items-center justify-between gap-2">
                                                <span class="flex items-center gap-2 text-slate-600"><span class="h-2.5 w-2.5 rounded-full {{ $puce }}"></span>{{ $libelle }}</span>
                                                <span class="font-semibold tabular-nums text-slate-900">{{ $d['etat_parc'][$cle] }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @else
                                <x-parc.empty title="Aucun véhicule" text="Ajoutez des véhicules pour voir leur répartition." />
                            @endif
                        </section>
                    @endif

                    @if ($actif('couts'))
                        <section class="card p-5 {{ $actif('etat_parc') ? 'lg:col-span-2' : 'lg:col-span-3' }}" aria-labelledby="g-couts">
                            <div class="flex items-baseline justify-between gap-3">
                                <h2 id="g-couts" class="card-title">Coûts de maintenance</h2>
                                <p class="text-xs text-slate-500">6 derniers mois · interventions terminées</p>
                            </div>
                            @if (array_sum($d['couts_par_mois']['values']) > 0)
                                <div class="relative mt-4 h-52">
                                    <canvas role="img" aria-label="Coûts de maintenance par mois"
                                            data-chart="{{ json_encode($cfgCouts) }}"></canvas>
                                </div>
                            @else
                                <x-parc.empty title="Pas encore de coûts" text="Les montants apparaissent dès qu'une intervention est terminée avec son coût." />
                            @endif
                        </section>
                    @endif
                </div>
            @endif

            {{-- Signalements, types, véhicules coûteux --}}
            @if ($actif('signalements') || $actif('types') || $actif('top_couts'))
                <div class="grid gap-6 lg:grid-cols-3">
                    @if ($actif('signalements'))
                        <section class="card p-5" aria-labelledby="g-sign">
                            <h2 id="g-sign" class="card-title">Signalements par statut</h2>
                            @if ($totalSignalements > 0)
                                <div class="mt-4 flex items-center gap-5">
                                    <div class="relative h-32 w-32 shrink-0">
                                        <canvas role="img" aria-label="Signalements par statut"
                                                data-chart="{{ json_encode($cfgSign) }}"></canvas>
                                        <div class="pointer-events-none absolute inset-0 flex items-center justify-center font-display text-2xl font-semibold tabular-nums text-slate-900">{{ $totalSignalements }}</div>
                                    </div>
                                    <ul class="flex-1 space-y-2 text-sm">
                                        @foreach ($statutsSignalement as [$cle, $libelle, , $puce])
                                            <li class="flex items-center justify-between gap-2">
                                                <span class="flex items-center gap-2 text-slate-600"><span class="h-2.5 w-2.5 rounded-full {{ $puce }}"></span>{{ $libelle }}</span>
                                                <span class="font-semibold tabular-nums text-slate-900">{{ $d['signalements'][$cle] }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @else
                                <x-parc.empty title="Aucun signalement" text="Les pannes déclarées par les conducteurs apparaîtront ici." />
                            @endif
                        </section>
                    @endif

                    @if ($actif('types'))
                        <section class="card p-5" aria-labelledby="g-types">
                            <h2 id="g-types" class="card-title">Interventions par type</h2>
                            @if (count($d['types']['values']) > 0)
                                <div class="relative mt-4 h-40">
                                    <canvas role="img" aria-label="Nombre d'interventions par type"
                                            data-chart="{{ json_encode($cfgTypes) }}"></canvas>
                                </div>
                            @else
                                <x-parc.empty title="Aucune intervention" text="Planifiez une première maintenance." />
                            @endif
                        </section>
                    @endif

                    @if ($actif('top_couts'))
                        <section class="card p-5" aria-labelledby="g-top">
                            <h2 id="g-top" class="card-title">Véhicules les plus coûteux</h2>
                            @forelse ($d['top_couts'] as $ligne)
                                <a href="{{ route('admin.vehicules.show', $ligne['vehicule']) }}" class="mt-3 flex items-center justify-between gap-3 rounded-lg p-1.5 -mx-1.5 hover:bg-slate-50">
                                    <div class="min-w-0">
                                        <x-parc.plate :value="$ligne['vehicule']->immatriculation" />
                                        <p class="mt-1 truncate text-xs text-slate-500">{{ $ligne['vehicule']->nomComplet() }} · {{ $ligne['nombre'] }} interv.</p>
                                    </div>
                                    <x-parc.money :value="$ligne['total']" class="text-sm font-semibold text-slate-900" />
                                </a>
                            @empty
                                <x-parc.empty title="Pas encore de coûts" text="Le classement apparaît avec les premières interventions terminées." />
                            @endforelse
                        </section>
                    @endif
                </div>
            @endif

            {{-- Échéances et signalements à traiter --}}
            @if ($actif('echeances') || $actif('a_traiter'))
                <div class="grid gap-6 lg:grid-cols-2">
                    @if ($actif('echeances'))
                        <section class="card overflow-hidden" aria-labelledby="l-ech">
                            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                                <h2 id="l-ech" class="card-title">Prochaines échéances</h2>
                                <a href="{{ route('admin.maintenances.index') }}" class="text-sm font-medium text-brand-700 hover:text-brand-900">Toutes les maintenances</a>
                            </div>
                            @forelse ($d['echeances'] as $m)
                                <a href="{{ route('admin.maintenances.show', $m) }}" class="flex items-center gap-4 border-b border-slate-100 px-5 py-3 last:border-0 hover:bg-slate-50">
                                    <div class="w-14 shrink-0 rounded-lg bg-slate-50 py-1.5 text-center ring-1 ring-slate-200">
                                        <p class="font-display text-lg font-semibold leading-none tabular-nums text-slate-900">{{ $m->date_prevue->format('d') }}</p>
                                        <p class="mt-0.5 text-[11px] text-slate-500">{{ $m->date_prevue->translatedFormat('M') }}</p>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-medium text-slate-900">{{ $m->type }}</p>
                                        <p class="truncate text-xs text-slate-500">{{ $m->vehicule->immatriculation }} · {{ $m->vehicule->nomComplet() }}</p>
                                    </div>
                                    <x-parc.statut-maintenance :maintenance="$m" />
                                </a>
                            @empty
                                <x-parc.empty title="Rien à signaler" text="Aucune intervention prévue dans les 14 prochains jours." />
                            @endforelse
                        </section>
                    @endif

                    @if ($actif('a_traiter'))
                        <section class="card overflow-hidden" aria-labelledby="l-sig">
                            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                                <h2 id="l-sig" class="card-title">Signalements à traiter</h2>
                                <a href="{{ route('admin.signalements.index') }}" class="text-sm font-medium text-brand-700 hover:text-brand-900">Tous les signalements</a>
                            </div>
                            @forelse ($d['a_traiter'] as $s)
                                <a href="{{ route('admin.signalements.show', $s) }}" class="flex items-center gap-4 border-b border-slate-100 px-5 py-3 last:border-0 hover:bg-slate-50">
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-medium text-slate-900">{{ \Illuminate\Support\Str::limit($s->description, 60) }}</p>
                                        <p class="truncate text-xs text-slate-500">{{ $s->vehicule->immatriculation }} · {{ $s->conducteur->name }} · {{ $s->date_signalement->diffForHumans() }}</p>
                                    </div>
                                    <x-parc.statut-signalement :signalement="$s" />
                                </a>
                            @empty
                                <x-parc.empty title="Tout est traité" text="Aucune panne n'attend de réponse." />
                            @endforelse
                        </section>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
