<?php

namespace App\Http\Controllers\Conducteur;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Le véhicule actuellement confié au conducteur connecté. */
class VehiculeController extends Controller
{
    public function show(Request $request): View
    {
        $utilisateur = $request->user();
        $affectation = $utilisateur->affectationEnCours();
        $vehicule = $affectation?->vehicule;

        // Prochaine affectation déjà programmée (utile si aucun véhicule n'est confié aujourd'hui).
        $prochaine = $utilisateur->affectations()->whereDate('date_debut', '>', today())
            ->orderBy('date_debut')->with('vehicule')->first();

        $historique = $utilisateur->affectations()->with('vehicule')->orderByDesc('date_debut')->limit(8)->get();

        $derniereMaintenance = $vehicule
            ? $vehicule->maintenances()->where('statut', 'terminee')->orderByDesc('date_realisation')->first()
            : null;

        return view('conducteur.vehicule', compact('affectation', 'vehicule', 'prochaine', 'historique', 'derniereMaintenance'));
    }
}
