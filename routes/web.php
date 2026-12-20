<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Page d'accueil : tout le monde passe par la connexion, puis par son espace.
Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'));

// Redirection selon le rôle
Route::get('/dashboard', [DashboardController::class, 'redirection'])
    ->middleware('auth')
    ->name('dashboard');

// Les demandes d'inscription ne concernent que des conducteurs en attente.
Route::bind('utilisateur', fn (string $id) => \App\Models\User::where('role', 'conducteur')
    ->where('inscription_en_attente', true)->findOrFail($id));

// Espace administrateur : tableau de bord et exports Excel
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
    Route::patch('/dashboard/preferences', [DashboardController::class, 'preferences'])->name('dashboard.preferences');

    // Validation des demandes d'inscription des nouveaux conducteurs
    Route::patch('/inscriptions/{utilisateur}/approuver', [InscriptionController::class, 'approuver'])->name('inscriptions.approuver');
    Route::delete('/inscriptions/{utilisateur}/refuser', [InscriptionController::class, 'refuser'])->name('inscriptions.refuser');

    Route::prefix('export')->name('export.')->group(function () {
        Route::get('vehicules', [ExportController::class, 'vehicules'])->name('vehicules');
        Route::get('interventions', [ExportController::class, 'maintenances'])->name('maintenances');
        Route::get('affectations', [ExportController::class, 'affectations'])->name('affectations');
        Route::get('signalements', [ExportController::class, 'signalements'])->name('signalements');
    });
});

// Espace conducteur
Route::middleware(['auth', 'role:conducteur'])->prefix('conducteur')->name('conducteur.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'conducteur'])->name('dashboard');
    Route::get('/mon-vehicule', [\App\Http\Controllers\Conducteur\VehiculeController::class, 'show'])->name('vehicule');
    Route::get('/maintenances', [\App\Http\Controllers\Conducteur\MaintenanceController::class, 'index'])->name('maintenances');

    Route::get('/signalements', [\App\Http\Controllers\Conducteur\SignalementController::class, 'index'])->name('signalements.index');
    Route::get('/signalements/nouveau', [\App\Http\Controllers\Conducteur\SignalementController::class, 'create'])->name('signalements.create');
    Route::post('/signalements', [\App\Http\Controllers\Conducteur\SignalementController::class, 'store'])->name('signalements.store');
    Route::get('/signalements/{signalement}', [\App\Http\Controllers\Conducteur\SignalementController::class, 'show'])->name('signalements.show');
});

// Notifications internes (les deux rôles)
Route::middleware('auth')->prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::post('/tout-lire', [NotificationController::class, 'toutLire'])->name('tout-lire');
    Route::get('/{notification}/lire', [NotificationController::class, 'lire'])->name('lire');
    Route::delete('/{notification}', [NotificationController::class, 'destroy'])->name('destroy');
});

// Profil (les deux rôles)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Gestion du parc (véhicules, conducteurs, affectations, maintenances, signalements) : administrateur
require __DIR__.'/parc.php';
require __DIR__.'/auth.php';
