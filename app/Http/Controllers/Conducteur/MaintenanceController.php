<?php

namespace App\Http\Controllers\Conducteur;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Maintenances programmées sur le véhicule du conducteur (consultation seule). */
class MaintenanceController extends Controller
{
    public function index(Request $request): View
    {
        $vehicule = $request->user()->vehiculeActuel();

        $programmees = $vehicule
            ? $vehicule->maintenances()->actives()->orderBy('date_prevue')->get()
            : collect();

        $historique = $vehicule
            ? $vehicule->maintenances()->whereIn('statut', ['terminee', 'annulee'])->orderByDesc('date_prevue')->limit(10)->get()
            : collect();

        return view('conducteur.maintenances', compact('vehicule', 'programmees', 'historique'));
    }
}
