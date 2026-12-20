<?php

namespace App\Http\Controllers;

use App\Http\Requests\AffectationRequest;
use App\Models\Affectation;
use App\Models\User;
use App\Models\Vehicule;
use App\Services\AffectationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AffectationController extends Controller
{
    public function index(Request $request): View
    {
        $recherche = trim((string) $request->query('q'));
        $statut = $request->query('statut');

        $affectations = Affectation::query()
            ->with(['vehicule:id,immatriculation,marque,modele', 'conducteur:id,name'])
            ->when($recherche !== '', function ($q) use ($recherche) {
                $q->where(function ($q) use ($recherche) {
                    $q->whereHas('vehicule', fn ($v) => $v
                        ->where('immatriculation', 'like', "%{$recherche}%")
                        ->orWhere('marque', 'like', "%{$recherche}%")
                        ->orWhere('modele', 'like', "%{$recherche}%"))
                        ->orWhereHas('conducteur', fn ($c) => $c->where('name', 'like', "%{$recherche}%"));
                });
            })
            ->when($statut === 'en_cours', fn ($q) => AffectationService::enCours($q))
            ->when($statut === 'a_venir', fn ($q) => $q->whereDate('date_debut', '>', today()))
            ->when($statut === 'terminee', fn ($q) => $q->whereDate('date_fin', '<', today()))
            ->orderByDesc('date_debut')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'en_cours' => AffectationService::enCours(Affectation::query())->count(),
            'a_venir' => Affectation::whereDate('date_debut', '>', today())->count(),
            'terminees' => Affectation::whereDate('date_fin', '<', today())->count(),
        ];

        return view('affectations.index', compact('affectations', 'stats', 'recherche', 'statut'));
    }

    public function create(Request $request): View
    {
        $affectation = new Affectation([
            'vehicule_id' => $request->integer('vehicule_id') ?: null,
            'conducteur_id' => $request->integer('conducteur_id') ?: null,
            'date_debut' => today(),
        ]);

        return view('affectations.create', [
            'affectation' => $affectation,
            ...$this->choix(),
        ]);
    }

    public function store(AffectationRequest $request): RedirectResponse
    {
        $affectation = Affectation::create($request->validated());
        $affectation->load(['vehicule', 'conducteur']);

        return redirect()
            ->route('admin.affectations.index')
            ->with('success', "{$affectation->vehicule->immatriculation} est affecté à {$affectation->conducteur->name}.");
    }

    public function edit(Affectation $affectation): View
    {
        return view('affectations.edit', [
            'affectation' => $affectation,
            ...$this->choix($affectation),
        ]);
    }

    public function update(AffectationRequest $request, Affectation $affectation): RedirectResponse
    {
        $affectation->update($request->validated());

        return redirect()
            ->route('admin.affectations.index')
            ->with('success', "L'affectation a été mise à jour.");
    }

    /**
     * Clôture une affectation en cours : la date de fin devient aujourd'hui.
     */
    public function terminer(Affectation $affectation): RedirectResponse
    {
        if ($affectation->date_debut->gt(today())) {
            return back()->with('error', "Cette affectation n'a pas encore commencé : modifiez-la ou supprimez-la.");
        }

        if ($affectation->date_fin && $affectation->date_fin->lte(today())) {
            return back()->with('error', 'Cette affectation est déjà terminée.');
        }

        $affectation->update(['date_fin' => today()]);

        return back()->with('success', 'Affectation terminée : le véhicule est de nouveau libre.');
    }

    public function destroy(Affectation $affectation): RedirectResponse
    {
        $affectation->delete();

        return redirect()
            ->route('admin.affectations.index')
            ->with('success', "L'affectation a été supprimée.");
    }

    /**
     * Listes proposées dans le formulaire : seuls les véhicules disponibles et
     * les conducteurs actifs (plus ceux déjà choisis lors d'une modification).
     */
    private function choix(?Affectation $affectation = null): array
    {
        $vehicules = Vehicule::query()
            ->where(fn ($q) => $q->where('etat', 'disponible')->when($affectation, fn ($q) => $q->orWhere('id', $affectation->vehicule_id)))
            ->orderBy('immatriculation')
            ->get(['id', 'immatriculation', 'marque', 'modele']);

        $conducteurs = User::query()
            ->where('role', 'conducteur')
            ->where(fn ($q) => $q->where('actif', true)->when($affectation, fn ($q) => $q->orWhere('id', $affectation->conducteur_id)))
            ->orderBy('name')
            ->get(['id', 'name']);

        return compact('vehicules', 'conducteurs');
    }
}
