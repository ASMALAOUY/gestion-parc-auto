<?php

namespace App\Providers;

use App\Models\Maintenance;
use App\Models\Signalement;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Données communes à la mise en page : notifications et compteurs du menu.
        View::composer('layouts.app', function ($view) {
            $utilisateur = auth()->user();

            if (! $utilisateur) {
                return;
            }

            $view->with([
                'notificationsNonLues' => $utilisateur->notificationsInternes()->nonLues()->count(),
                'notificationsRecentes' => $utilisateur->notificationsInternes()
                    ->orderByDesc('date_creation')->orderByDesc('id')->limit(5)->get(),
                'signalementsEnAttente' => $utilisateur->isAdmin() ? Signalement::where('statut', 'en_attente')->count() : 0,
                'maintenancesEnRetard' => $utilisateur->isAdmin()
                    ? Maintenance::where('statut', 'planifiee')->whereDate('date_prevue', '<', today())->count()
                    : 0,
            ]);
        });
    }
}
