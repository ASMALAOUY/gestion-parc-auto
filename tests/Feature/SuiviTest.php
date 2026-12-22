<?php

namespace Tests\Feature;

use App\Models\Affectation;
use App\Models\Maintenance;
use App\Models\Notification;
use App\Models\Signalement;
use App\Models\User;
use App\Models\Vehicule;
use App\Services\RappelService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use ZipArchive;

class SuiviTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'actif' => true]);
    }

    private function conducteur(array $a = []): User
    {
        return User::factory()->create(['role' => 'conducteur', 'actif' => true, ...$a]);
    }

    private function vehicule(array $a = []): Vehicule
    {
        return Vehicule::factory()->create(['etat' => 'disponible', ...$a]);
    }

    private function affecter(Vehicule $v, User $c): Affectation
    {
        return Affectation::create([
            'vehicule_id' => $v->id, 'conducteur_id' => $c->id,
            'date_debut' => today()->subDays(2)->toDateString(), 'date_fin' => null,
        ]);
    }

    private function maintenance(Vehicule $v, User $admin, array $a = []): Maintenance
    {
        return Maintenance::create([
            'vehicule_id' => $v->id, 'admin_id' => $admin->id, 'type' => 'Vidange',
            'date_prevue' => today()->addDays(10)->toDateString(), 'cout' => 0, 'statut' => 'planifiee', ...$a,
        ]);
    }

    // ------------------------------------------------------------ Connexion

    public function test_la_page_de_connexion_s_affiche_et_l_inscription_publique_n_existe_pas(): void
    {
        $this->get('/login')->assertOk()->assertSee('Se connecter');
        $this->get('/register')->assertNotFound();
        $this->get('/')->assertRedirect(route('login'));
    }

    public function test_la_connexion_redirige_selon_le_role(): void
    {
        $admin = $this->admin();
        $cond = $this->conducteur();

        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])->assertRedirect(route('dashboard'));
        $this->get(route('dashboard'))->assertRedirect(route('admin.dashboard'));
        auth()->logout();

        $this->post('/login', ['email' => $cond->email, 'password' => 'password']);
        $this->get(route('dashboard'))->assertRedirect(route('conducteur.dashboard'));
    }

    public function test_un_compte_desactive_ne_peut_pas_se_connecter(): void
    {
        $cond = $this->conducteur(['actif' => false]);

        $this->post('/login', ['email' => $cond->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_un_compte_desactive_en_cours_de_session_est_deconnecte(): void
    {
        $cond = $this->conducteur();
        $this->actingAs($cond)->get(route('conducteur.dashboard'))->assertOk();

        $cond->forceFill(['actif' => false])->save();

        $this->actingAs($cond->fresh())->get(route('conducteur.dashboard'))->assertRedirect(route('login'));
    }

    public function test_mauvais_mot_de_passe_affiche_un_message_en_francais(): void
    {
        $cond = $this->conducteur();

        $this->from('/login')->post('/login', ['email' => $cond->email, 'password' => 'faux'])
            ->assertSessionHasErrors(['email' => trans('auth.failed')]);
        $this->assertStringContainsString('identifiants', trans('auth.failed'));
    }

    // ------------------------------------------------------------ Parcours complet de toutes les pages

    public function test_toutes_les_pages_repondent_pour_chaque_role_avec_les_donnees_de_demo(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@example.test')->firstOrFail();
        $maintenance = Maintenance::firstOrFail();
        $signalement = Signalement::firstOrFail();
        $vehicule = Vehicule::firstOrFail();
        $conducteur = User::where('role', 'conducteur')->firstOrFail();
        $affectation = Affectation::firstOrFail();

        $pagesAdmin = [
            route('admin.dashboard'), route('admin.vehicules.index'), route('admin.vehicules.create'),
            route('admin.vehicules.show', $vehicule), route('admin.vehicules.edit', $vehicule),
            route('admin.conducteurs.index'), route('admin.conducteurs.create'), route('admin.conducteurs.show', $conducteur),
            route('admin.affectations.index'), route('admin.affectations.create'), route('admin.affectations.edit', $affectation),
            route('admin.maintenances.index'), route('admin.maintenances.create'), route('admin.maintenances.show', $maintenance),
            route('admin.maintenances.edit', $maintenance), route('admin.maintenances.create', ['signalement_id' => $signalement->id]),
            route('admin.signalements.index'), route('admin.signalements.show', $signalement),
            route('notifications.index'), route('profile.edit'),
        ];

        foreach ($pagesAdmin as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }

        // Chaque conducteur de démo (avec ou sans véhicule, actif ou non) voit son espace.
        foreach (User::where('role', 'conducteur')->where('actif', true)->get() as $c) {
            foreach ([route('conducteur.dashboard'), route('conducteur.vehicule'), route('conducteur.maintenances'),
                route('conducteur.signalements.index'), route('notifications.index'), route('profile.edit')] as $url) {
                $this->actingAs($c)->get($url)->assertOk();
            }
        }
    }

    public function test_un_conducteur_ne_peut_pas_ouvrir_les_pages_d_administration(): void
    {
        $cond = $this->conducteur();

        foreach ([route('admin.dashboard'), route('admin.maintenances.index'), route('admin.signalements.index'),
            route('admin.export.vehicules'), route('admin.export.maintenances')] as $url) {
            $this->actingAs($cond)->get($url)->assertForbidden();
        }
    }

    // ------------------------------------------------------------ Maintenances

    public function test_planifier_une_maintenance_previent_le_conducteur_du_vehicule(): void
    {
        $admin = $this->admin();
        $cond = $this->conducteur();
        $v = $this->vehicule();
        $this->affecter($v, $cond);

        $this->actingAs($admin)->post(route('admin.maintenances.store'), [
            'vehicule_id' => $v->id, 'type' => 'Vidange', 'date_prevue' => today()->addDays(5)->toDateString(),
            'cout' => '450,50', 'statut' => 'planifiee', 'description' => 'Huile + filtre',
        ])->assertRedirect();

        $m = Maintenance::firstOrFail();
        $this->assertSame('450.50', (string) $m->cout);
        $this->assertSame($admin->id, $m->admin_id);
        $this->assertDatabaseHas('notifications', ['user_id' => $cond->id]);
        $this->assertStringContainsString('Maintenance planifiée', Notification::where('user_id', $cond->id)->first()->message);
    }

    public function test_la_validation_serveur_refuse_les_donnees_invalides(): void
    {
        $this->actingAs($this->admin())->post(route('admin.maintenances.store'), [
            'vehicule_id' => 999, 'type' => '', 'date_prevue' => 'pas-une-date', 'cout' => '-5', 'statut' => 'inconnu',
        ])->assertSessionHasErrors(['vehicule_id', 'type', 'date_prevue', 'cout', 'statut']);
    }

    public function test_demarrer_et_terminer_une_intervention_met_a_jour_l_etat_du_vehicule_et_le_signalement(): void
    {
        $admin = $this->admin();
        $cond = $this->conducteur();
        $v = $this->vehicule();
        $this->affecter($v, $cond);
        $s = Signalement::create(['vehicule_id' => $v->id, 'conducteur_id' => $cond->id, 'date_signalement' => now(), 'description' => 'Bruit moteur anormal', 'statut' => 'en_attente']);
        $m = $this->maintenance($v, $admin, ['signalement_id' => $s->id]);

        $this->actingAs($admin)->patch(route('admin.maintenances.statut', $m), ['statut' => 'en_cours'])->assertSessionHas('success');
        $this->assertSame('en_maintenance', $v->fresh()->etat);
        $this->assertSame('en_cours', $s->fresh()->statut);

        $this->actingAs($admin)->patch(route('admin.maintenances.statut', $m), ['statut' => 'terminee', 'cout' => 1250])->assertSessionHas('success');
        $this->assertSame('disponible', $v->fresh()->etat);
        $this->assertSame('resolu', $s->fresh()->statut);
        $this->assertNotNull($s->fresh()->resolu_le);
        $this->assertSame('1250.00', (string) $m->fresh()->cout);
        $this->assertEquals(today()->toDateString(), $m->fresh()->date_realisation->toDateString());

        // Clôturée : plus de changement rapide, et suppression interdite (traçabilité).
        $this->actingAs($admin)->patch(route('admin.maintenances.statut', $m), ['statut' => 'annulee'])->assertSessionHas('error');
        $this->actingAs($admin)->delete(route('admin.maintenances.destroy', $m))->assertSessionHas('error');
        $this->assertModelExists($m);
    }

    public function test_on_peut_supprimer_une_intervention_planifiee(): void
    {
        $admin = $this->admin();
        $m = $this->maintenance($this->vehicule(), $admin);

        $this->actingAs($admin)->delete(route('admin.maintenances.destroy', $m))->assertRedirect(route('admin.maintenances.index'));
        $this->assertModelMissing($m);
    }

    public function test_recherche_et_filtres_des_maintenances(): void
    {
        $admin = $this->admin();
        $v = $this->vehicule(['immatriculation' => 'AAA-111']);
        $this->maintenance($v, $admin, ['type' => 'Freins']);
        $this->maintenance($this->vehicule(['immatriculation' => 'BBB-222']), $admin, ['type' => 'Pneus', 'statut' => 'terminee']);
        $this->maintenance($v, $admin, ['type' => 'Retard', 'date_prevue' => today()->subDays(3)->toDateString()]);

        $this->actingAs($admin)->get(route('admin.maintenances.index', ['q' => 'Freins']))->assertSee('Freins')->assertDontSee('Pneus');
        $this->actingAs($admin)->get(route('admin.maintenances.index', ['statut' => 'terminee']))->assertSee('Pneus')->assertDontSee('Freins');
        $this->actingAs($admin)->get(route('admin.maintenances.index', ['statut' => 'en_retard']))->assertSee('Retard')->assertDontSee('Pneus');
        $this->actingAs($admin)->get(route('admin.maintenances.index', ['vehicule_id' => $v->id]))->assertDontSee('Pneus');
    }

    // ------------------------------------------------------------ Signalements

    public function test_un_conducteur_signale_une_panne_et_les_admins_sont_prevenus(): void
    {
        $admin = $this->admin();
        $cond = $this->conducteur();
        $v = $this->vehicule();
        $autre = $this->vehicule();
        $this->affecter($v, $cond);

        // Le véhicule envoyé par le formulaire est ignoré : on utilise l'affectation en cours.
        $this->actingAs($cond)->post(route('conducteur.signalements.store'), [
            'description' => 'Le moteur chauffe après 20 minutes de route.', 'vehicule_id' => $autre->id,
        ])->assertRedirect();

        $s = Signalement::firstOrFail();
        $this->assertSame($v->id, $s->vehicule_id);
        $this->assertSame($cond->id, $s->conducteur_id);
        $this->assertSame('en_attente', $s->statut);
        $this->assertDatabaseHas('notifications', ['user_id' => $admin->id]);
    }

    public function test_un_conducteur_sans_vehicule_ne_peut_pas_signaler(): void
    {
        $cond = $this->conducteur();

        $this->actingAs($cond)->get(route('conducteur.signalements.create'))->assertRedirect(route('conducteur.signalements.index'));
        $this->actingAs($cond)->post(route('conducteur.signalements.store'), ['description' => 'Description suffisamment longue.'])->assertSessionHas('error');
        $this->assertSame(0, Signalement::count());
    }

    public function test_la_description_du_signalement_est_validee(): void
    {
        $cond = $this->conducteur();
        $this->affecter($this->vehicule(), $cond);

        $this->actingAs($cond)->post(route('conducteur.signalements.store'), ['description' => 'court'])->assertSessionHasErrors('description');
    }

    public function test_un_conducteur_ne_voit_que_ses_signalements(): void
    {
        $a = $this->conducteur();
        $b = $this->conducteur();
        $v = $this->vehicule();
        $s = Signalement::create(['vehicule_id' => $v->id, 'conducteur_id' => $a->id, 'date_signalement' => now(), 'description' => 'Panne de A', 'statut' => 'en_attente']);

        $this->actingAs($b)->get(route('conducteur.signalements.show', $s))->assertNotFound();
        $this->actingAs($a)->get(route('conducteur.signalements.show', $s))->assertOk()->assertSee('Panne de A');
        $this->actingAs($b)->get(route('conducteur.signalements.index'))->assertDontSee('Panne de A');
    }

    public function test_l_admin_traite_un_signalement_et_le_conducteur_est_notifie(): void
    {
        $admin = $this->admin();
        $cond = $this->conducteur();
        $s = Signalement::create(['vehicule_id' => $this->vehicule()->id, 'conducteur_id' => $cond->id, 'date_signalement' => now(), 'description' => 'Fuite d\'huile', 'statut' => 'en_attente']);

        $this->actingAs($admin)->put(route('admin.signalements.update', $s), ['statut' => 'en_cours', 'commentaire_admin' => 'Garage contacté.'])
            ->assertRedirect(route('admin.signalements.show', $s));
        $this->assertSame('en_cours', $s->fresh()->statut);

        $this->actingAs($admin)->put(route('admin.signalements.update', $s), ['statut' => 'resolu', 'commentaire_admin' => 'Réparé.']);
        $this->assertSame('resolu', $s->fresh()->statut);
        $this->assertNotNull($s->fresh()->resolu_le);
        $this->assertSame(2, Notification::where('user_id', $cond->id)->count());

        $this->actingAs($admin)->put(route('admin.signalements.update', $s), ['statut' => 'nimporte'])->assertSessionHasErrors('statut');
    }

    // ------------------------------------------------------------ Notifications

    public function test_les_rappels_d_echeance_sont_crees_une_seule_fois(): void
    {
        $admin = $this->admin();
        $cond = $this->conducteur();
        $v = $this->vehicule();
        $this->affecter($v, $cond);
        $this->maintenance($v, $admin, ['date_prevue' => today()->addDay()->toDateString()]);
        $this->maintenance($v, $admin, ['type' => 'Freins', 'date_prevue' => today()->subDays(2)->toDateString()]);
        $this->maintenance($v, $admin, ['type' => 'Loin', 'date_prevue' => today()->addDays(30)->toDateString()]);

        $this->assertSame(4, RappelService::executer()); // 2 échéances × (admin + conducteur)
        $this->assertSame(0, RappelService::executer());
        $this->assertSame(0, Notification::where('message', 'like', '%Loin%')->count());

        $this->artisan('parc:rappels')->assertSuccessful();
    }

    public function test_notifications_lecture_propriete_et_suppression(): void
    {
        $a = $this->conducteur();
        $b = $this->conducteur();
        $n = Notification::create(['user_id' => $a->id, 'message' => 'Test', 'lien' => route('conducteur.vehicule'), 'date_creation' => now(), 'est_lue' => false]);

        $this->actingAs($b)->get(route('notifications.lire', $n))->assertNotFound();
        $this->actingAs($b)->delete(route('notifications.destroy', $n))->assertNotFound();

        $this->actingAs($a)->get(route('notifications.lire', $n))->assertRedirect(route('conducteur.vehicule'));
        $this->assertTrue($n->fresh()->est_lue);

        Notification::create(['user_id' => $a->id, 'message' => 'Autre', 'date_creation' => now(), 'est_lue' => false]);
        $this->actingAs($a)->post(route('notifications.tout-lire'))->assertSessionHas('success');
        $this->assertSame(0, $a->notificationsInternes()->nonLues()->count());

        $this->actingAs($a)->delete(route('notifications.destroy', $n))->assertSessionHas('success');
        $this->assertModelMissing($n);
    }

    // ------------------------------------------------------------ Tableau de bord et exports

    public function test_le_tableau_de_bord_se_personnalise(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->patch(route('admin.dashboard.preferences'), ['widgets' => ['kpis', 'couts', 'bidon']])->assertRedirect(route('admin.dashboard'));
        $this->assertSame(['kpis', 'couts'], $admin->fresh()->dashboard_prefs['widgets']);

        $this->actingAs($admin->fresh())->get(route('admin.dashboard'))->assertOk()->assertSee('id="g-couts"', false)->assertDontSee('id="g-types"', false);
    }

    public function test_exports_excel_valides_et_filtres(): void
    {
        $admin = $this->admin();
        $this->vehicule(['immatriculation' => 'EXP-001', 'marque' => 'Renault']);
        $this->vehicule(['immatriculation' => 'EXP-002', 'marque' => 'Dacia']);
        $this->maintenance(Vehicule::first(), $admin, ['cout' => 99.5, 'description' => '=CMD()']);

        foreach (['vehicules', 'maintenances', 'affectations', 'signalements'] as $nom) {
            $reponse = $this->actingAs($admin)->get(route("admin.export.$nom"));
            $reponse->assertOk();
            $this->assertStringContainsString('spreadsheetml', $reponse->headers->get('content-type'));

            $zip = new ZipArchive();
            $this->assertTrue($zip->open($reponse->getFile()->getPathname()) === true, "xlsx $nom illisible");
            $this->assertNotFalse($zip->getFromName('xl/worksheets/sheet1.xml'));
            $this->assertNotFalse(simplexml_load_string($zip->getFromName('xl/worksheets/sheet1.xml')), "XML $nom invalide");
            $zip->close();
        }

        // Le filtre actif s'applique à l'export.
        $fichier = $this->actingAs($admin)->get(route('admin.export.vehicules', ['marque' => 'Dacia']))->getFile()->getPathname();
        $zip = new ZipArchive();
        $zip->open($fichier);
        $xml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $this->assertStringContainsString('EXP-002', $xml);
        $this->assertStringNotContainsString('EXP-001', $xml);

        // Anti-injection de formule.
        $fichier = $this->actingAs($admin)->get(route('admin.export.maintenances'))->getFile()->getPathname();
        $zip->open($fichier);
        $this->assertStringContainsString("&apos;=CMD()", $zip->getFromName('xl/worksheets/sheet1.xml'));
    }

    public function test_recherche_multicritere_des_vehicules_par_marque(): void
    {
        $admin = $this->admin();
        $this->vehicule(['immatriculation' => 'ZZ-111', 'marque' => 'Dacia']);
        $this->vehicule(['immatriculation' => 'YY-222', 'marque' => 'Renault']);

        $this->actingAs($admin)->get(route('admin.vehicules.index', ['marque' => 'Dacia']))->assertSee('ZZ-111')->assertDontSee('YY-222');
    }

    public function test_le_conducteur_modifie_ses_informations_personnelles(): void
    {
        $cond = $this->conducteur();

        $this->actingAs($cond)->patch(route('profile.update'), ['name' => 'Nouveau Nom', 'email' => $cond->email, 'telephone' => '0612345678'])
            ->assertSessionHasNoErrors();
        $this->assertSame('0612345678', $cond->fresh()->telephone);
        $this->assertSame('conducteur', $cond->fresh()->role);

        // Impossible de s'octroyer le rôle admin via le profil.
        $this->actingAs($cond)->patch(route('profile.update'), ['name' => 'X', 'email' => $cond->email, 'role' => 'admin']);
        $this->assertSame('conducteur', $cond->fresh()->role);
    }
}
