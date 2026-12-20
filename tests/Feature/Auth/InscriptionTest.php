<?php

namespace Tests\Feature\Auth;

use App\Mail\InscriptionAdminMail;
use App\Mail\InscriptionDecisionMail;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class InscriptionTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->role = 'admin';
        $admin->actif = true;
        $admin->save();

        return $admin;
    }

    private function demande(): void
    {
        $this->post('/inscription', [
            'name' => 'Nouveau Conducteur',
            'email' => 'nouveau@example.test',
            'telephone' => '0612345678',
            'password' => 'motdepasse1',
            'password_confirmation' => 'motdepasse1',
        ]);
    }

    public function test_inscription_cree_un_compte_en_attente_et_previent_les_admins(): void
    {
        Mail::fake();
        $admin = $this->admin();

        $this->demande();

        $user = User::where('email', 'nouveau@example.test')->firstOrFail();
        $this->assertSame('conducteur', $user->role);
        $this->assertFalse($user->actif);
        $this->assertTrue($user->inscription_en_attente);
        $this->assertSame(1, Notification::where('user_id', $admin->id)->count());
        Mail::assertSent(InscriptionAdminMail::class, fn ($m) => $m->hasTo($admin->email));
    }

    public function test_connexion_refusee_tant_que_la_demande_est_en_attente(): void
    {
        Mail::fake();
        $this->demande();

        $this->post('/login', ['email' => 'nouveau@example.test', 'password' => 'motdepasse1'])
            ->assertSessionHasErrors(['email' => trans('auth.pending')]);
        $this->assertGuest();
    }

    public function test_admin_approuve_puis_le_conducteur_peut_se_connecter(): void
    {
        Mail::fake();
        $admin = $this->admin();
        $this->demande();
        $user = User::where('email', 'nouveau@example.test')->firstOrFail();

        $this->actingAs($admin)->patch(route('admin.inscriptions.approuver', $user))->assertRedirect();
        Mail::assertSent(InscriptionDecisionMail::class, fn ($m) => $m->approuvee);

        auth()->logout();
        $this->post('/login', ['email' => 'nouveau@example.test', 'password' => 'motdepasse1']);
        $this->assertAuthenticated();
    }

    public function test_admin_refuse_la_demande(): void
    {
        Mail::fake();
        $admin = $this->admin();
        $this->demande();
        $user = User::where('email', 'nouveau@example.test')->firstOrFail();

        $this->actingAs($admin)->delete(route('admin.inscriptions.refuser', $user))->assertRedirect();

        $this->assertDatabaseMissing('users', ['email' => 'nouveau@example.test']);
    }

    public function test_un_conducteur_ne_peut_pas_valider_une_inscription(): void
    {
        Mail::fake();
        $this->demande();
        $user = User::where('email', 'nouveau@example.test')->firstOrFail();

        $autre = User::factory()->create(); // rôle par défaut : conducteur
        $this->actingAs($autre)->patch(route('admin.inscriptions.approuver', $user))->assertForbidden();
    }
}
