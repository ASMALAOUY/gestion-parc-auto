<?php

namespace App\Http\Controllers;

use App\Mail\InscriptionDecisionMail;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

/** Validation par l'administrateur des demandes d'inscription des conducteurs. */
class InscriptionController extends Controller
{
    public function approuver(User $utilisateur): RedirectResponse
    {
        $utilisateur->actif = true;
        $utilisateur->inscription_en_attente = false;
        $utilisateur->email_verified_at = now();
        $utilisateur->save();

        $this->clore($utilisateur);
        $this->prevenir($utilisateur, true);

        return back()->with('success', "Le compte de {$utilisateur->name} est activé. Il peut maintenant se connecter.");
    }

    public function refuser(User $utilisateur): RedirectResponse
    {
        $nom = $utilisateur->name;

        $this->clore($utilisateur);
        $this->prevenir($utilisateur, false);

        // Aucun historique : on supprime la demande (la personne pourra refaire une demande).
        $utilisateur->delete();

        return back()->with('success', "La demande de {$nom} a été refusée.");
    }

    /** Marque comme lues les notifications liées à cette demande chez tous les admins. */
    private function clore(User $utilisateur): void
    {
        Notification::where('cle', 'like', "inscription:{$utilisateur->id}:%")->update(['est_lue' => true]);
    }

    private function prevenir(User $utilisateur, bool $approuvee): void
    {
        try {
            Mail::to($utilisateur->email)->send(new InscriptionDecisionMail($utilisateur->name, $approuvee));
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
