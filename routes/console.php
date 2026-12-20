<?php

use App\Services\RappelService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// Notifications d'échéance de maintenance (rappels J-3 et retards).
Artisan::command('parc:rappels', function () {
    $nombre = RappelService::executer();
    $this->info($nombre.' notification(s) créée(s).');
})->purpose('Crée les notifications internes pour les maintenances proches ou en retard');

Schedule::command('parc:rappels')->dailyAt('07:00');
