<?php

namespace App\Http\Controllers;

use App\Http\Requests\TraitementSignalementRequest;
use App\Models\Signalement;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Traitement des pannes déclarées, côté administrateur. */
class SignalementController extends Controller
{
    public static function requeteFiltree(Request $request)
    {
        $recherche = trim((string) $request->query('q'));
        $statut = $request->query('statut');

        return Signalement::query()
            ->with(['vehicule:id,immatriculation,marque,modele', 'conducteur:id,name'])
            ->when($recherche !== '', function ($q) use ($recherche) {
                $q->where(function ($q) use ($recherche) {
                    $q->where('description', 'like', "%{$recherche}%")
                        ->orWhereHas('conducteur', fn ($c) => $c->where('name', 'like', "%{$recherche}%"))
                        ->orWhereHas('vehicule', fn ($v) => $v
                            ->where('immatriculation', 'like', "%{$recherche}%")
                            ->orWhere('marque', 'like', "%{$recherche}%")
                            ->orWhere('modele', 'like', "%{$recherche}%"));
                });
            })
            ->when(array_key_exists((string) $statut, Signalement::STATUTS), fn ($q) => $q->where('statut', $statut))
            ->when($request->integer('vehicule_id'), fn ($q, $id) => $q->where('vehicule_id', $id));
    }

    public function index(Request $request): View
    {
        $recherche = trim((string) $request->query('q'));
        $statut = $request->query('statut');

        $signalements = self::requeteFiltree($request)
            ->orderByRaw("case statut when 'en_attente' then 0 when 'en_cours' then 1 else 2 end")
            ->orderByDesc('date_signalement')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'en_attente' => Signalement::where('statut', 'en_attente')->count(),
            'en_cours' => Signalement::where('statut', 'en_cours')->count(),
            'resolu' => Signalement::where('statut', 'resolu')->count(),
        ];

        return view('signalements.index', compact('signalements', 'stats', 'recherche', 'statut'));
    }

    public function show(Signalement $signalement): View
    {
        $signalement->load(['vehicule', 'conducteur:id,name,telephone,email', 'maintenances']);

        return view('signalements.show', compact('signalement'));
    }

    public function update(TraitementSignalementRequest $request, Signalement $signalement): RedirectResponse
    {
        $ancien = $signalement->statut;
        $commentaireAvant = $signalement->commentaire_admin;

        $signalement->statut = $request->validated('statut');
        $signalement->commentaire_admin = $request->validated('commentaire_admin');
        $signalement->resolu_le = $signalement->statut === 'resolu' ? ($signalement->resolu_le ?? now()) : null;
        $signalement->save();

        $lien = route('conducteur.signalements.show', $signalement);
        $date = $signalement->date_signalement->format('d/m/Y');

        if ($signalement->statut !== $ancien) {
            $message = match ($signalement->statut) {
                'en_cours' => "Votre signalement du {$date} est pris en charge.",
                'resolu' => "Votre signalement du {$date} est résolu.",
                default => "Votre signalement du {$date} est repassé en attente.",
            };
            NotificationService::envoyer($signalement->conducteur_id, $message, $lien);
        } elseif ($signalement->commentaire_admin && $signalement->commentaire_admin !== $commentaireAvant) {
            NotificationService::envoyer($signalement->conducteur_id, "Nouveau message sur votre signalement du {$date}.", $lien);
        }

        return redirect()
            ->route('admin.signalements.show', $signalement)
            ->with('success', 'Le signalement a été mis à jour.');
    }
}
