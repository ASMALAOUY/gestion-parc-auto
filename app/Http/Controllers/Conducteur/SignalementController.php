<?php

namespace App\Http\Controllers\Conducteur;

use App\Http\Controllers\Controller;
use App\Http\Requests\SignalementRequest;
use App\Models\Signalement;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Déclaration et suivi des pannes par le conducteur. */
class SignalementController extends Controller
{
    public function index(Request $request): View
    {
        $statut = $request->query('statut');

        $signalements = $request->user()->signalements()
            ->with('vehicule:id,immatriculation,marque,modele')
            ->when(array_key_exists((string) $statut, Signalement::STATUTS), fn ($q) => $q->where('statut', $statut))
            ->orderByDesc('date_signalement')
            ->paginate(8)
            ->withQueryString();

        $vehicule = $request->user()->vehiculeActuel();

        return view('conducteur.signalements.index', compact('signalements', 'statut', 'vehicule'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        $vehicule = $request->user()->vehiculeActuel();

        if (! $vehicule) {
            return redirect()->route('conducteur.signalements.index')
                ->with('error', "Aucun véhicule ne vous est affecté pour le moment : vous ne pouvez pas déclarer de panne.");
        }

        return view('conducteur.signalements.create', compact('vehicule'));
    }

    public function store(SignalementRequest $request): RedirectResponse
    {
        $conducteur = $request->user();
        $vehicule = $conducteur->vehiculeActuel();

        if (! $vehicule) {
            return redirect()->route('conducteur.signalements.index')
                ->with('error', "Aucun véhicule ne vous est affecté pour le moment : vous ne pouvez pas déclarer de panne.");
        }

        // Le véhicule vient de l'affectation en cours, jamais du formulaire.
        $signalement = Signalement::create([
            'vehicule_id' => $vehicule->id,
            'conducteur_id' => $conducteur->id,
            'date_signalement' => now(),
            'description' => $request->validated('description'),
            'statut' => 'en_attente',
        ]);

        NotificationService::auxAdmins(
            "Nouvelle panne signalée par {$conducteur->name} sur {$vehicule->immatriculation}.",
            route('admin.signalements.show', $signalement)
        );

        return redirect()
            ->route('conducteur.signalements.show', $signalement)
            ->with('success', "Votre signalement a été transmis au responsable du parc.");
    }

    public function show(Request $request, Signalement $signalement): View
    {
        // Un conducteur ne voit que ses propres signalements.
        abort_unless($signalement->conducteur_id === $request->user()->id, 404);

        $signalement->load('vehicule');

        return view('conducteur.signalements.show', compact('signalement'));
    }
}
