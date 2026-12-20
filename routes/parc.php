<?php

use App\Http\Controllers\AffectationController;
use App\Http\Controllers\ConducteurController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\SignalementController;
use App\Http\Controllers\VehiculeController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Gestion du parc : véhicules, conducteurs, affectations, maintenances, signalements
|--------------------------------------------------------------------------
| Réservé aux administrateurs. Fichier chargé depuis routes/web.php.
*/

// {conducteur} ne désigne que des comptes ayant le rôle « conducteur ».
Route::bind('conducteur', fn (string $id) => User::where('role', 'conducteur')->findOrFail($id));

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::resource('vehicules', VehiculeController::class)
        ->parameters(['vehicules' => 'vehicule']);

    Route::resource('conducteurs', ConducteurController::class)
        ->parameters(['conducteurs' => 'conducteur']);
    Route::patch('conducteurs/{conducteur}/statut', [ConducteurController::class, 'statut'])
        ->name('conducteurs.statut');

    Route::resource('affectations', AffectationController::class)
        ->parameters(['affectations' => 'affectation'])
        ->except('show');
    Route::patch('affectations/{affectation}/terminer', [AffectationController::class, 'terminer'])
        ->name('affectations.terminer');

    Route::resource('maintenances', MaintenanceController::class)
        ->parameters(['maintenances' => 'maintenance']);
    Route::patch('maintenances/{maintenance}/statut', [MaintenanceController::class, 'statut'])
        ->name('maintenances.statut');

    Route::resource('signalements', SignalementController::class)
        ->parameters(['signalements' => 'signalement'])
        ->only(['index', 'show', 'update']);
});
