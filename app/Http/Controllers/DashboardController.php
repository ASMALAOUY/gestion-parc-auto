<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use App\Services\RappelService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /** /dashboard : redirige vers l'espace correspondant au rôle. */
    public function redirection(Request $request): RedirectResponse
    {
        return redirect()->route($request->user()->isAdmin() ? 'admin.dashboard' : 'conducteur.dashboard');
    }

    public function admin(Request $request): View
    {
        RappelService::executer(); // échéances et retards (sans doublon)

        $utilisateur = $request->user();

        return view('dashboard.admin', [
            'donnees' => DashboardService::admin(),
            'widgets' => DashboardService::widgetsActifs($utilisateur),
            'tousLesWidgets' => DashboardService::WIDGETS,
        ]);
    }

    public function preferences(Request $request): RedirectResponse
    {
        $request->validate(['widgets' => ['nullable', 'array'], 'widgets.*' => ['string']]);

        DashboardService::enregistrerWidgets($request->user(), $request->input('widgets', []));

        return redirect()->route('admin.dashboard')->with('success', 'Votre tableau de bord a été personnalisé.');
    }

    public function conducteur(Request $request): View
    {
        RappelService::executer();

        return view('dashboard.conducteur', [
            'donnees' => DashboardService::conducteur($request->user()),
            'notifications' => $request->user()->notificationsInternes()
                ->orderByDesc('date_creation')->orderByDesc('id')->limit(3)->get(),
        ]);
    }
}
