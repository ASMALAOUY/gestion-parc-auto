<?php

namespace App\Http\Controllers;

use App\Http\Requests\VehiculeRequest;
use App\Models\Vehicule;
use App\Services\AffectationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehiculeController extends Controller
{
    public function index(Request $request): View
    {
        $recherche = trim((string) $request->query('q'));
        $etat = $request->query('etat');

        $vehicules = Vehicule::query()
            // Affectation en cours (au plus une grâce à la règle anti-chevauchement)
            ->with(['affectations' => fn ($q) => AffectationService::enCours($q)->with('conducteur:id,name')])
            ->when($recherche !== '', function ($q) use ($recherche) {
                $q->where(function ($q) use ($recherche) {
                    $q->where('immatriculation', 'like', "%{$recherche}%")
                        ->orWhere('marque', 'like', "%{$recherche}%")
                        ->orWhere('modele', 'like', "%{$recherche}%");
                });
            })
            // « Disponible » = libre, « Affecté » = a une affectation en cours (déduit, pas stocké en base).
            ->when($etat === 'disponible', fn ($q) => $q->where('etat', 'disponible')
                ->whereDoesntHave('affectations', fn ($a) => AffectationService::enCours($a)))
            ->when($etat === 'affecte', fn ($q) => $q->where('etat', 'disponible')
                ->whereHas('affectations', fn ($a) => AffectationService::enCours($a)))
            ->when(in_array($etat, ['en_maintenance', 'hors_service'], true), fn ($q) => $q->where('etat', $etat))
            ->orderBy('immatriculation')
            ->paginate(10)
            ->withQueryString();

        $parEtat = Vehicule::selectRaw('etat, count(*) as total')->groupBy('etat')->pluck('total', 'etat');

        $affectes = Vehicule::where('etat', 'disponible')
            ->whereHas('affectations', fn ($q) => AffectationService::enCours($q))
            ->count();

        // Les 4 compteurs additionnés donnent toujours le total du parc.
        $stats = [
            'total' => $parEtat->sum(),
            'disponible' => ($parEtat['disponible'] ?? 0) - $affectes,
            'affectes' => $affectes,
            'en_maintenance' => $parEtat['en_maintenance'] ?? 0,
            'hors_service' => $parEtat['hors_service'] ?? 0,
        ];

        return view('vehicules.index', compact('vehicules', 'stats', 'recherche', 'etat'));
    }

    public function create(): View
    {
        return view('vehicules.create', ['vehicule' => new Vehicule(['kilometrage' => 0, 'etat' => 'disponible'])]);
    }

    public function store(VehiculeRequest $request): RedirectResponse
    {
        $vehicule = Vehicule::create($request->validated());

        return redirect()
            ->route('admin.vehicules.show', $vehicule)
            ->with('success', "Le véhicule {$vehicule->immatriculation} a été ajouté au parc.");
    }

    public function show(Vehicule $vehicule): View
    {
        $vehicule->load([
            'affectations' => fn ($q) => $q->with('conducteur:id,name,telephone')->orderByDesc('date_debut'),
            'maintenances' => fn ($q) => $q->orderByDesc('date_prevue')->limit(5),
            'signalements' => fn ($q) => $q->orderByDesc('date_signalement')->limit(5),
        ]);

        $enCours = $vehicule->affectations->first(
            fn ($a) => $a->date_debut->lte(today()) && (! $a->date_fin || $a->date_fin->gte(today()))
        );

        return view('vehicules.show', compact('vehicule', 'enCours'));
    }

    public function edit(Vehicule $vehicule): View
    {
        return view('vehicules.edit', compact('vehicule'));
    }

    public function update(VehiculeRequest $request, Vehicule $vehicule): RedirectResponse
    {
        $vehicule->update($request->validated());

        return redirect()
            ->route('admin.vehicules.show', $vehicule)
            ->with('success', 'Les informations du véhicule ont été mises à jour.');
    }

    public function destroy(Vehicule $vehicule): RedirectResponse
    {
        // Les clés étrangères sont en RESTRICT : on explique plutôt que d'afficher une erreur SQL.
        if ($vehicule->affectations()->exists() || $vehicule->maintenances()->exists() || $vehicule->signalements()->exists()) {
            return back()->with('error', "Le véhicule {$vehicule->immatriculation} a un historique (affectations, maintenances ou signalements) et ne peut pas être supprimé. Passez-le à l'état « hors service » pour le retirer de la circulation.");
        }

        $vehicule->delete();

        return redirect()
            ->route('admin.vehicules.index')
            ->with('success', "Le véhicule {$vehicule->immatriculation} a été supprimé.");
    }
}
