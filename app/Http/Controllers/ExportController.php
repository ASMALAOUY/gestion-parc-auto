<?php

namespace App\Http\Controllers;

use App\Models\Affectation;
use App\Models\Signalement;
use App\Models\Vehicule;
use App\Services\AffectationService;
use App\Services\VehiculeFiltre;
use App\Support\XlsxWriter;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/** Exports Excel (.xlsx) : respectent les filtres actifs de chaque liste. */
class ExportController extends Controller
{
    private const ETATS = [
        'disponible' => 'Disponible',
        'en_maintenance' => 'En maintenance',
        'hors_service' => 'Hors service',
    ];

    public function vehicules(Request $request): BinaryFileResponse
    {
        $vehicules = VehiculeFiltre::appliquer(
            Vehicule::query()->with(['affectations' => fn ($q) => AffectationService::enCours($q)->with('conducteur:id,name')]),
            $request->query('q'), $request->query('etat'), $request->query('marque')
        )->orderBy('immatriculation')->get();

        $lignes = $vehicules->map(function ($v) {
            $enCours = $v->affectations->first();

            return [
                $v->immatriculation,
                $v->marque,
                $v->modele,
                $v->kilometrage,
                $v->etat === 'disponible' && $enCours ? 'Affecté' : (self::ETATS[$v->etat] ?? $v->etat),
                $enCours?->conducteur?->name,
                $v->created_at,
            ];
        })->all();

        return $this->telecharger('Véhicules', 'vehicules', [
            ['titre' => 'Immatriculation', 'largeur' => 18],
            ['titre' => 'Marque', 'largeur' => 16],
            ['titre' => 'Modèle', 'largeur' => 16],
            ['titre' => 'Kilométrage (km)', 'type' => 'entier', 'largeur' => 18],
            ['titre' => 'État', 'largeur' => 16],
            ['titre' => 'Conducteur actuel', 'largeur' => 24],
            ['titre' => 'Ajouté le', 'type' => 'date', 'largeur' => 14],
        ], $lignes);
    }

    public function maintenances(Request $request): BinaryFileResponse
    {
        $maintenances = MaintenanceController::requeteFiltree($request)
            ->orderByDesc('date_prevue')->get();

        $lignes = $maintenances->map(fn ($m) => [
            $m->vehicule->immatriculation,
            $m->vehicule->nomComplet(),
            $m->type,
            $m->libelleStatut(),
            $m->date_prevue,
            $m->date_realisation,
            (float) $m->cout,
            $m->description,
            $m->administrateur?->name,
        ])->all();

        return $this->telecharger('Interventions', 'interventions', [
            ['titre' => 'Immatriculation', 'largeur' => 18],
            ['titre' => 'Véhicule', 'largeur' => 22],
            ['titre' => 'Type d\'intervention', 'largeur' => 26],
            ['titre' => 'Statut', 'largeur' => 14],
            ['titre' => 'Date prévue', 'type' => 'date', 'largeur' => 14],
            ['titre' => 'Date de réalisation', 'type' => 'date', 'largeur' => 20],
            ['titre' => 'Coût (MAD)', 'type' => 'montant', 'largeur' => 14],
            ['titre' => 'Description', 'largeur' => 46],
            ['titre' => 'Enregistrée par', 'largeur' => 20],
        ], $lignes);
    }

    public function affectations(Request $request): BinaryFileResponse
    {
        $affectations = Affectation::with(['vehicule:id,immatriculation,marque,modele', 'conducteur:id,name'])
            ->orderByDesc('date_debut')->get();

        $lignes = $affectations->map(fn ($a) => [
            $a->vehicule->immatriculation,
            $a->vehicule->nomComplet(),
            $a->conducteur->name,
            $a->date_debut,
            $a->date_fin,
        ])->all();

        return $this->telecharger('Affectations', 'affectations', [
            ['titre' => 'Immatriculation', 'largeur' => 18],
            ['titre' => 'Véhicule', 'largeur' => 22],
            ['titre' => 'Conducteur', 'largeur' => 24],
            ['titre' => 'Début', 'type' => 'date', 'largeur' => 14],
            ['titre' => 'Fin', 'type' => 'date', 'largeur' => 14],
        ], $lignes);
    }

    public function signalements(Request $request): BinaryFileResponse
    {
        $signalements = SignalementController::requeteFiltree($request)->orderByDesc('date_signalement')->get();

        $lignes = $signalements->map(fn ($s) => [
            $s->date_signalement,
            $s->vehicule->immatriculation,
            $s->conducteur->name,
            $s->libelleStatut(),
            $s->description,
            $s->commentaire_admin,
        ])->all();

        return $this->telecharger('Signalements', 'signalements', [
            ['titre' => 'Date', 'type' => 'date', 'largeur' => 14],
            ['titre' => 'Immatriculation', 'largeur' => 18],
            ['titre' => 'Conducteur', 'largeur' => 24],
            ['titre' => 'Statut', 'largeur' => 16],
            ['titre' => 'Description', 'largeur' => 50],
            ['titre' => 'Réponse', 'largeur' => 40],
        ], $lignes);
    }

    private function telecharger(string $feuille, string $prefixe, array $colonnes, array $lignes): BinaryFileResponse
    {
        return (new XlsxWriter($feuille, $colonnes, $lignes))
            ->telecharger($prefixe.'-'.now()->format('Y-m-d').'.xlsx');
    }
}
