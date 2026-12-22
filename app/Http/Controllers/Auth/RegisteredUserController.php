<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Mail\InscriptionAdminMail;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

/**
 * Demande d'inscription d'un nouveau conducteur.
 * Le compte est créé « en attente » et inactif : il ne peut pas se connecter
 * tant qu'un administrateur ne l'a pas approuvé (page Notifications).
 */
class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $user = new User($request->safe()->only(['name', 'email', 'telephone', 'password']));

        // Ces champs ne sont pas « fillable » : on les fixe explicitement.
        $user->role = 'conducteur';
        $user->actif = false;
        $user->inscription_en_attente = true;
        $user->save();

        // 1) Notification interne pour tous les administrateurs actifs.
        NotificationService::auxAdmins(
            "Nouvelle demande d'inscription : {$user->name} ({$user->email}).",
            route('notifications.index', absolute: false),
            "inscription:{$user->id}",
        );

        // 2) E-mail aux administrateurs (un échec d'envoi ne doit pas bloquer l'inscription).
        $emails = User::where('role', 'admin')->where('actif', true)->pluck('email');
        foreach ($emails as $email) {
            try {
                Mail::to($email)->send(new InscriptionAdminMail($user));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect()->route('login')->with('status', "Votre demande a bien été envoyée. Vous pourrez vous connecter dès qu'un responsable l'aura validée.");
    }
}
