<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConducteurRequest;
use App\Models\User;
use App\Services\AffectationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Les conducteurs sont des comptes « users » dont le rôle vaut « conducteur ».
 * Le binding de la route {conducteur} (voir routes/parc.php) garantit qu'on ne
 * peut jamais modifier un administrateur depuis ces écrans.
 */
class ConducteurController extends Controller
{
    public function index(Request $request): View
    {
        $recherche = trim((string) $request->query('q'));
        $statut = $request->query('statut');

        $conducteurs = User::query()
            ->where('role', 'conducteur')
            ->withCount('affectations')
            ->with(['affectations' => fn ($q) => AffectationService::enCours($q)->with('vehicule:id,immatriculation,marque,modele')])
            ->when($recherche !== '', function ($q) use ($recherche) {
                $q->where(function ($q) use ($recherche) {
                    $q->where('name', 'like', "%{$recherche}%")
                        ->orWhere('email', 'like', "%{$recherche}%")
                        ->orWhere('telephone', 'like', "%{$recherche}%");
                });
            })
            ->when($statut === 'actif', fn ($q) => $q->where('actif', true))
            ->when($statut === 'inactif', fn ($q) => $q->where('actif', false))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => User::where('role', 'conducteur')->count(),
            'actifs' => User::where('role', 'conducteur')->where('actif', true)->count(),
            'en_service' => User::where('role', 'conducteur')
                ->whereHas('affectations', fn ($q) => AffectationService::enCours($q))->count(),
        ];

        return view('conducteurs.index', compact('conducteurs', 'stats', 'recherche', 'statut'));
    }

    public function create(): View
    {
        $conducteur = new User();
        $conducteur->actif = true; // « actif » n'est pas fillable : on le fixe à la main

        return view('conducteurs.create', compact('conducteur'));
    }

    public function store(ConducteurRequest $request): RedirectResponse
    {
        $conducteur = new User($request->safe()->only(['name', 'email', 'telephone', 'password']));

        // Ces champs ne sont pas « fillable » : on les fixe explicitement.
        $conducteur->role = 'conducteur';
        $conducteur->actif = $request->boolean('actif');
        $conducteur->email_verified_at = now();
        $conducteur->save();

        return redirect()
            ->route('admin.conducteurs.show', $conducteur)
            ->with('success', "Le compte de {$conducteur->name} a été créé.");
    }

    public function show(User $conducteur): View
    {
        $conducteur->load([
            'affectations' => fn ($q) => $q->with('vehicule:id,immatriculation,marque,modele')->orderByDesc('date_debut'),
        ]);
        $conducteur->loadCount('signalements');

        $enCours = $conducteur->affectations->first(
            fn ($a) => $a->date_debut->lte(today()) && (! $a->date_fin || $a->date_fin->gte(today()))
        );

        return view('conducteurs.show', compact('conducteur', 'enCours'));
    }

    public function edit(User $conducteur): View
    {
        return view('conducteurs.edit', compact('conducteur'));
    }

    public function update(ConducteurRequest $request, User $conducteur): RedirectResponse
    {
        $donnees = $request->safe()->only(['name', 'email', 'telephone']);

        // Mot de passe vide = on garde l'ancien.
        if ($request->filled('password')) {
            $donnees['password'] = $request->input('password');
        }

        $actif = $request->boolean('actif');

        if (! $actif && $conducteur->actif && $this->aUneAffectationEnCours($conducteur)) {
            return back()->withInput()->with('error', 'Ce conducteur a une affectation en cours : terminez-la avant de désactiver son compte.');
        }

        $conducteur->fill($donnees);
        $conducteur->actif = $actif;
        $conducteur->save();

        return redirect()
            ->route('admin.conducteurs.show', $conducteur)
            ->with('success', 'Les informations du conducteur ont été mises à jour.');
    }

    /**
     * Active ou désactive le compte (bouton rapide de la liste).
     */
    public function statut(User $conducteur): RedirectResponse
    {
        if ($conducteur->actif && $this->aUneAffectationEnCours($conducteur)) {
            return back()->with('error', "{$conducteur->name} a une affectation en cours : terminez-la avant de désactiver son compte.");
        }

        $conducteur->actif = ! $conducteur->actif;
        $conducteur->save();

        return back()->with('success', $conducteur->actif
            ? "Le compte de {$conducteur->name} est de nouveau actif."
            : "Le compte de {$conducteur->name} a été désactivé.");
    }

    public function destroy(User $conducteur): RedirectResponse
    {
        if ($conducteur->affectations()->exists() || $conducteur->signalements()->exists()) {
            return back()->with('error', "{$conducteur->name} a un historique (affectations ou signalements) et ne peut pas être supprimé. Désactivez son compte à la place.");
        }

        $conducteur->delete();

        return redirect()
            ->route('admin.conducteurs.index')
            ->with('success', "Le conducteur {$conducteur->name} a été supprimé.");
    }

    private function aUneAffectationEnCours(User $conducteur): bool
    {
        return AffectationService::enCours($conducteur->affectations())->exists();
    }
}
