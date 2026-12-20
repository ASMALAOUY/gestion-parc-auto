<?php

namespace App\Services;

use App\Models\Affectation;
use App\Models\Maintenance;
use App\Models\Signalement;
use App\Models\User;
use App\Models\Vehicule;
use Carbon\Carbon;

/**
 * Indicateurs du tableau de bord administrateur et de l'accueil conducteur.
 */
class DashboardService
{
    /** Widgets que l'administrateur peut afficher ou masquer. */
    public const WIDGETS = [
        'kpis' => 'Indicateurs clés',
        'etat_parc' => 'État du parc (graphique)',
        'couts' => 'Coûts de maintenance par mois (graphique)',
        'signalements' => 'Signalements par statut (graphique)',
        'types' => 'Interventions par type (graphique)',
        'echeances' => 'Prochaines échéances de maintenance',
        'a_traiter' => 'Signalements à traiter',
        'top_couts' => 'Véhicules les plus coûteux',
    ];

    /** Widgets actifs pour cet utilisateur (tous par défaut). */
    public static function widgetsActifs(User $user): array
    {
        $prefs = $user->dashboard_prefs['widgets'] ?? null;

        if (! is_array($prefs)) {
            return array_keys(self::WIDGETS);
        }

        return array_values(array_intersect(array_keys(self::WIDGETS), $prefs));
    }

    public static function enregistrerWidgets(User $user, array $widgets): void
    {
        $user->dashboard_prefs = ['widgets' => array_values(array_intersect(array_keys(self::WIDGETS), $widgets))];
        $user->save();
    }

    // ------------------------------------------------------------ Administrateur

    public static function admin(): array
    {
        $parEtat = Vehicule::selectRaw('etat, count(*) as total')->groupBy('etat')->pluck('total', 'etat');
        $affectes = Vehicule::where('etat', 'disponible')
            ->whereHas('affectations', fn ($q) => AffectationService::enCours($q))
            ->count();
        $total = (int) $parEtat->sum();

        $etatParc = [
            'disponible' => ($parEtat['disponible'] ?? 0) - $affectes,
            'affecte' => $affectes,
            'en_maintenance' => (int) ($parEtat['en_maintenance'] ?? 0),
            'hors_service' => (int) ($parEtat['hors_service'] ?? 0),
        ];

        $signalements = Signalement::selectRaw('statut, count(*) as total')->groupBy('statut')->pluck('total', 'statut');

        $couts = self::coutsParMois(6);
        $moisCourant = today()->startOfMonth();
        $coutMois = self::maintenancesTerminees()
            ->filter(fn ($m) => self::dateEffective($m)->gte($moisCourant))
            ->sum('cout');

        return [
            'total' => $total,
            'etat_parc' => $etatParc,
            'taux_disponibilite' => $total > 0
                ? (int) round((($etatParc['disponible'] + $etatParc['affecte']) / $total) * 100)
                : 0,
            'conducteurs_actifs' => User::where('role', 'conducteur')->where('actif', true)->count(),
            'conducteurs_en_service' => User::where('role', 'conducteur')
                ->whereHas('affectations', fn ($q) => AffectationService::enCours($q))->count(),
            'affectations_en_cours' => AffectationService::enCours(Affectation::query())->count(),

            'signalements' => [
                'en_attente' => (int) ($signalements['en_attente'] ?? 0),
                'en_cours' => (int) ($signalements['en_cours'] ?? 0),
                'resolu' => (int) ($signalements['resolu'] ?? 0),
            ],
            'a_traiter' => Signalement::with(['vehicule:id,immatriculation,marque,modele', 'conducteur:id,name'])
                ->whereIn('statut', ['en_attente', 'en_cours'])
                ->orderByRaw("case statut when 'en_attente' then 0 else 1 end")
                ->orderBy('date_signalement')
                ->limit(5)->get(),

            'maintenances_actives' => Maintenance::actives()->count(),
            'maintenances_en_retard' => Maintenance::where('statut', 'planifiee')->whereDate('date_prevue', '<', today())->count(),
            'echeances' => Maintenance::with('vehicule:id,immatriculation,marque,modele')
                ->actives()
                ->whereDate('date_prevue', '<=', today()->addDays(14))
                ->orderBy('date_prevue')
                ->limit(6)->get(),
            'cout_mois' => (float) $coutMois,
            'cout_total' => (float) self::maintenancesTerminees()->sum('cout'),
            'couts_par_mois' => $couts,
            'types' => self::parType(),
            'top_couts' => self::topVehiculesCouteux(),
        ];
    }

    // ------------------------------------------------------------ Conducteur

    public static function conducteur(User $user): array
    {
        $affectation = $user->affectationEnCours();
        $vehicule = $affectation?->vehicule;

        $maintenances = $vehicule
            ? $vehicule->maintenances()->actives()->orderBy('date_prevue')->limit(4)->get()
            : collect();

        $parStatut = $user->signalements()->selectRaw('statut, count(*) as total')->groupBy('statut')->pluck('total', 'statut');

        return [
            'affectation' => $affectation,
            'vehicule' => $vehicule,
            'maintenances' => $maintenances,
            'signalements' => [
                'en_attente' => (int) ($parStatut['en_attente'] ?? 0),
                'en_cours' => (int) ($parStatut['en_cours'] ?? 0),
                'resolu' => (int) ($parStatut['resolu'] ?? 0),
            ],
            'derniers_signalements' => $user->signalements()->with('vehicule:id,immatriculation,marque,modele')
                ->orderByDesc('date_signalement')->limit(3)->get(),
        ];
    }

    // ------------------------------------------------------------ Calculs

    private static function maintenancesTerminees()
    {
        return Maintenance::with('vehicule:id,immatriculation,marque,modele')->where('statut', 'terminee')->get();
    }

    private static function dateEffective(Maintenance $m): Carbon
    {
        return ($m->date_realisation ?? $m->date_prevue)->copy();
    }

    /** @return array{labels: array<int,string>, values: array<int,float>} */
    private static function coutsParMois(int $nombre): array
    {
        $terminees = self::maintenancesTerminees();
        $labels = [];
        $values = [];

        for ($i = $nombre - 1; $i >= 0; $i--) {
            $debut = today()->startOfMonth()->subMonths($i);
            $fin = $debut->copy()->endOfMonth();

            $labels[] = $debut->translatedFormat('M Y');
            $values[] = round((float) $terminees
                ->filter(fn ($m) => self::dateEffective($m)->between($debut, $fin))
                ->sum('cout'), 2);
        }

        return compact('labels', 'values');
    }

    /** @return array{labels: array<int,string>, values: array<int,int>} */
    private static function parType(): array
    {
        $types = Maintenance::where('statut', '!=', 'annulee')->get()
            ->groupBy(fn ($m) => self::mbUcfirst(trim($m->type)))
            ->map->count()
            ->sortDesc()
            ->take(6);

        return ['labels' => $types->keys()->values()->all(), 'values' => $types->values()->all()];
    }

    private static function mbUcfirst(string $texte): string
    {
        $texte = mb_strtolower($texte);

        return mb_strtoupper(mb_substr($texte, 0, 1)).mb_substr($texte, 1);
    }

    private static function topVehiculesCouteux()
    {
        return self::maintenancesTerminees()
            ->groupBy('vehicule_id')
            ->map(fn ($groupe) => [
                'vehicule' => $groupe->first()->vehicule,
                'total' => (float) $groupe->sum('cout'),
                'nombre' => $groupe->count(),
            ])
            ->sortByDesc('total')
            ->take(5)
            ->values();
    }
}
