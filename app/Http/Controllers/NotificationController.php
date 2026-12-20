<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Notifications internes de l'utilisateur connecté (administrateur ou conducteur). */
class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $filtre = $request->query('filtre') === 'non_lues' ? 'non_lues' : 'toutes';

        $notifications = $request->user()->notificationsInternes()
            ->when($filtre === 'non_lues', fn ($q) => $q->nonLues())
            ->orderByDesc('date_creation')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $nonLues = $request->user()->notificationsInternes()->nonLues()->count();

        // Demandes d'inscription à valider (administrateur uniquement).
        $demandes = $request->user()->isAdmin()
            ? User::where('role', 'conducteur')->where('inscription_en_attente', true)->orderBy('created_at')->get()
            : collect();

        return view('notifications.index', compact('notifications', 'filtre', 'nonLues', 'demandes'));
    }

    /** Marque lue puis ouvre la page concernée. */
    public function lire(Request $request, Notification $notification): RedirectResponse
    {
        abort_unless($notification->user_id === $request->user()->id, 404);

        $notification->update(['est_lue' => true]);

        return $notification->lien
            ? redirect($notification->lien)
            : redirect()->route('notifications.index');
    }

    public function toutLire(Request $request): RedirectResponse
    {
        $request->user()->notificationsInternes()->nonLues()->update(['est_lue' => true]);

        return back()->with('success', 'Toutes les notifications sont marquées comme lues.');
    }

    public function destroy(Request $request, Notification $notification): RedirectResponse
    {
        abort_unless($notification->user_id === $request->user()->id, 404);

        $notification->delete();

        return back()->with('success', 'Notification supprimée.');
    }
}
