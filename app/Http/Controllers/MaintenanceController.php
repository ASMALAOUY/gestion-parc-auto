<?php

namespace App\Http\Controllers;

use App\Http\Requests\MaintenanceRequest;
use App\Models\Maintenance;
use App\Models\Signalement;
use App\Models\Vehicule;
use App\Services\MaintenanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MaintenanceController extends Controller
{
    /** Requête filtrée, partagée avec l'export Excel. */
    public static function requeteFiltree(Request $request)
    {
        $recherche = trim((string) $request->query('q'));
        $statut = $request->query('statut');

        return Maintenance::query()
            ->with(['vehicule:id,immatriculation,marque,modele', 'administrateur:id,name'])
            ->when($recherche !== '', function ($q) use ($recherche) {
                $q->where(function ($q) use ($recherche) {
                    $q->where('type', 'like', "%{$recherche}%")
                        ->orWhereHas('vehicule', fn ($v) => $v
                            ->where('immatriculation', 'like', "%{$recherche}%")
                            ->orWhere('marque', 'like', "%{$recherche}%")
                            ->orWhere('modele', 'like', "%{$recherche}%"));
                });
            })
            ->when($statut === 'en_retard', fn ($q) => $q->where('statut', 'planifiee')->whereDate('date_prevue', '<', today()))
            ->when(array_key_exists((string) $statut, Maintenance::STATUTS), fn ($q) => $q->where('statut', $statut))
            ->when($request->integer('vehicule_id'), fn ($q, $id) => $q->where('vehicule_id', $id))
            ->when($request->query('du'), fn ($q, $d) => $q->whereDate('date_prevue', '>=', $d))
            ->when($request->query('au'), fn ($q, $d) => $q->whereDate('date_prevue', '<=', $d));
    }

    public function index(Request $request): View
    {
        $recherche = trim((string) $request->query('q'));
        $statut = $request->query('statut');
        $vehiculeId = $request->integer('vehicule_id') ?: null;

        $maintenances = self::requeteFiltree($request)
            ->orderByRaw("case statut when 'en_cours' then 0 when 'planifiee' then 1 else 2 end")
            ->orderBy('date_prevue', 'desc')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'planifiees' => Maintenance::where('statut', 'planifiee')->count(),
            'en_cours' => Maintenance::where('statut', 'en_cours')->count(),
            'en_retard' => Maintenance::where('statut', 'planifiee')->whereDate('date_prevue', '<', today())->count(),
            'cout_total' => (float) Maintenance::where('statut', 'terminee')->sum('cout'),
        ];

        $vehicules = Vehicule::orderBy('immatriculation')->get(['id', 'immatriculation', 'marque', 'modele']);
        $vehicule = $vehiculeId ? $vehicules->firstWhere('id', $vehiculeId) : null;

        return view('maintenances.index', compact('maintenances', 'stats', 'recherche', 'statut', 'vehicules', 'vehiculeId', 'vehicule'));
    }

    public function create(Request $request): View
    {
        $maintenance = new Maintenance([
            'vehicule_id' => $request->integer('vehicule_id') ?: null,
            'date_prevue' => today()->addDays(7),
            'statut' => 'planifiee',
            'cout' => 0,
        ]);

        // Création à partir d'un signalement : on reprend le véhicule et la description.
        $signalement = null;
        if ($id = $request->integer('signalement_id')) {
            $signalement = Signalement::with('vehicule')->findOrFail($id);
            $maintenance->signalement_id = $signalement->id;
            $maintenance->vehicule_id = $signalement->vehicule_id;
            $maintenance->description = $signalement->description;
            $maintenance->type = 'Réparation';
            $maintenance->date_prevue = today()->addDays(2);
        }

        return view('maintenances.create', [
            'maintenance' => $maintenance,
            'signalement' => $signalement,
            'vehicules' => $this->vehicules(),
        ]);
    }

    public function store(MaintenanceRequest $request): RedirectResponse
    {
        $maintenance = new Maintenance($request->validated());
        $maintenance->admin_id = $request->user()->id;
        $maintenance->save();

        MaintenanceService::apresEnregistrement($maintenance, true, null);

        return redirect()
            ->route('admin.maintenances.show', $maintenance)
            ->with('success', "L'intervention « {$maintenance->type} » a été enregistrée.");
    }

    public function show(Maintenance $maintenance): View
    {
        $maintenance->load(['vehicule', 'administrateur:id,name', 'signalement.conducteur:id,name']);

        return view('maintenances.show', compact('maintenance'));
    }

    public function edit(Maintenance $maintenance): View
    {
        return view('maintenances.edit', [
            'maintenance' => $maintenance,
            'signalement' => $maintenance->signalement,
            'vehicules' => $this->vehicules(),
        ]);
    }

    public function update(MaintenanceRequest $request, Maintenance $maintenance): RedirectResponse
    {
        $ancienStatut = $maintenance->statut;
        $ancienVehicule = $maintenance->vehicule_id;

        $maintenance->update($request->validated());

        // Si l'intervention change de véhicule, l'ancien doit être resynchronisé aussi.
        if ($ancienVehicule !== $maintenance->vehicule_id && ($ancien = Vehicule::find($ancienVehicule))) {
            MaintenanceService::synchroniserVehicule($ancien);
        }

        MaintenanceService::apresEnregistrement($maintenance, false, $ancienStatut);

        return redirect()
            ->route('admin.maintenances.show', $maintenance)
            ->with('success', "L'intervention a été mise à jour.");
    }

    /**
     * Changement rapide de statut : démarrer, terminer (avec coût) ou annuler.
     */
    public function statut(Request $request, Maintenance $maintenance): RedirectResponse
    {
        $donnees = $request->validate([
            'statut' => ['required', 'in:en_cours,terminee,annulee'],
            'cout' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'date_realisation' => ['nullable', 'date', 'before_or_equal:today'],
        ], [
            'cout.numeric' => 'Le coût doit être un montant (ex. 1250,50).',
            'cout.min' => 'Le coût ne peut pas être négatif.',
            'date_realisation.before_or_equal' => 'La date de réalisation ne peut pas être dans le futur.',
        ]);

        if (in_array($maintenance->statut, ['terminee', 'annulee'], true)) {
            return back()->with('error', 'Cette intervention est clôturée : utilisez « Modifier » pour la corriger.');
        }

        if ($donnees['statut'] === 'en_cours' && $maintenance->statut === 'en_cours') {
            return back()->with('error', 'Cette intervention est déjà en cours.');
        }

        $ancienStatut = $maintenance->statut;
        $maintenance->statut = $donnees['statut'];

        if ($donnees['statut'] === 'terminee') {
            $maintenance->date_realisation = $donnees['date_realisation'] ?? today();
            if (isset($donnees['cout'])) {
                $maintenance->cout = $donnees['cout'];
            }
        }

        $maintenance->save();
        MaintenanceService::apresEnregistrement($maintenance, false, $ancienStatut);

        return back()->with('success', match ($donnees['statut']) {
            'en_cours' => 'Intervention démarrée : le véhicule est en maintenance.',
            'terminee' => 'Intervention terminée et enregistrée dans l\'historique.',
            default => 'Intervention annulée.',
        });
    }

    public function destroy(Maintenance $maintenance): RedirectResponse
    {
        // Traçabilité : l'historique des interventions réalisées est conservé.
        if ($maintenance->statut === 'terminee') {
            return back()->with('error', "Une intervention terminée fait partie de l'historique du véhicule et ne peut pas être supprimée.");
        }

        $vehicule = $maintenance->vehicule;
        $maintenance->delete();
        MaintenanceService::synchroniserVehicule($vehicule);

        return redirect()
            ->route('admin.maintenances.index')
            ->with('success', "L'intervention a été supprimée.");
    }

    private function vehicules()
    {
        return Vehicule::orderBy('immatriculation')->get(['id', 'immatriculation', 'marque', 'modele']);
    }
}
