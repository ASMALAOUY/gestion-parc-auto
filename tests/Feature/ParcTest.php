<?php

namespace Tests\Feature;

use App\Models\Affectation;
use App\Models\User;
use App\Models\Vehicule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ParcTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function conducteur(array $attributs = []): User
    {
        return User::factory()->create(['role' => 'conducteur', ...$attributs]);
    }

    private function jour(int $decalage): string
    {
        return today()->addDays($decalage)->toDateString();
    }

    private function affecter(Vehicule $vehicule, User $conducteur, int $debut, ?int $fin): Affectation
    {
        return Affectation::create([
            'vehicule_id' => $vehicule->id,
            'conducteur_id' => $conducteur->id,
            'date_debut' => $this->jour($debut),
            'date_fin' => $fin === null ? null : $this->jour($fin),
        ]);
    }

    private function donneesAffectation(Vehicule $vehicule, User $conducteur, int $debut, ?int $fin): array
    {
        return [
            'vehicule_id' => $vehicule->id,
            'conducteur_id' => $conducteur->id,
            'date_debut' => $this->jour($debut),
            'date_fin' => $fin === null ? '' : $this->jour($fin),
        ];
    }

    // ---------------------------------------------------------------- Accès

    public function test_un_conducteur_ne_peut_pas_acceder_a_la_gestion_du_parc(): void
    {
        $this->actingAs($this->conducteur())->get(route('admin.vehicules.index'))->assertForbidden();
        $this->actingAs($this->conducteur())->get(route('admin.affectations.index'))->assertForbidden();
    }

    public function test_un_visiteur_est_redirige_vers_la_connexion(): void
    {
        $this->get(route('admin.vehicules.index'))->assertRedirect(route('login'));
    }

    public function test_les_pages_principales_s_affichent_pour_un_admin(): void
    {
        $admin = $this->admin();
        $vehicule = Vehicule::factory()->create();
        $conducteur = $this->conducteur();
        $this->affecter($vehicule, $conducteur, -2, null);

        foreach ([
            route('admin.vehicules.index'),
            route('admin.vehicules.create'),
            route('admin.vehicules.show', $vehicule),
            route('admin.vehicules.edit', $vehicule),
            route('admin.conducteurs.index'),
            route('admin.conducteurs.create'),
            route('admin.conducteurs.show', $conducteur),
            route('admin.conducteurs.edit', $conducteur),
            route('admin.affectations.index'),
            route('admin.affectations.create'),
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_un_admin_n_est_pas_modifiable_depuis_les_ecrans_conducteurs(): void
    {
        $autreAdmin = $this->admin();

        $this->actingAs($this->admin())->get(route('admin.conducteurs.edit', $autreAdmin))->assertNotFound();
    }

    // ------------------------------------------------------------ Véhicules

    public function test_creation_d_un_vehicule_avec_immatriculation_normalisee(): void
    {
        $this->actingAs($this->admin())->post(route('admin.vehicules.store'), [
            'immatriculation' => ' ab-123-cd ',
            'marque' => 'Dacia',
            'modele' => 'Logan',
            'kilometrage' => 1200,
            'etat' => 'disponible',
        ])->assertRedirect();

        $this->assertDatabaseHas('vehicules', ['immatriculation' => 'AB-123-CD', 'marque' => 'Dacia']);
    }

    public function test_une_immatriculation_existante_est_refusee_meme_en_minuscules(): void
    {
        Vehicule::factory()->create(['immatriculation' => 'AB-123-CD']);

        $this->actingAs($this->admin())->post(route('admin.vehicules.store'), [
            'immatriculation' => 'ab-123-cd',
            'marque' => 'Dacia', 'modele' => 'Logan', 'kilometrage' => 0, 'etat' => 'disponible',
        ])->assertSessionHasErrors('immatriculation');

        $this->assertDatabaseCount('vehicules', 1);
    }

    public function test_le_kilometrage_ne_peut_pas_diminuer(): void
    {
        $vehicule = Vehicule::factory()->create(['kilometrage' => 10000]);

        $this->actingAs($this->admin())->put(route('admin.vehicules.update', $vehicule), [
            'immatriculation' => $vehicule->immatriculation,
            'marque' => $vehicule->marque, 'modele' => $vehicule->modele,
            'kilometrage' => 9000, 'etat' => 'disponible',
        ])->assertSessionHasErrors('kilometrage');

        $this->assertSame(10000, $vehicule->fresh()->kilometrage);
    }

    public function test_un_vehicule_avec_historique_ne_peut_pas_etre_supprime(): void
    {
        $vehicule = Vehicule::factory()->create();
        $this->affecter($vehicule, $this->conducteur(), -10, -5);

        $this->actingAs($this->admin())->delete(route('admin.vehicules.destroy', $vehicule))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('vehicules', ['id' => $vehicule->id]);
    }

    public function test_un_vehicule_sans_historique_peut_etre_supprime(): void
    {
        $vehicule = Vehicule::factory()->create();

        $this->actingAs($this->admin())->delete(route('admin.vehicules.destroy', $vehicule))
            ->assertRedirect(route('admin.vehicules.index'));

        $this->assertDatabaseMissing('vehicules', ['id' => $vehicule->id]);
    }

    public function test_la_recherche_et_le_filtre_d_etat_fonctionnent(): void
    {
        Vehicule::factory()->create(['immatriculation' => 'ZZ-111-ZZ', 'marque' => 'Toyota', 'modele' => 'Hilux']);
        Vehicule::factory()->enMaintenance()->create(['immatriculation' => 'YY-222-YY', 'marque' => 'Ford', 'modele' => 'Transit']);

        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.vehicules.index', ['q' => 'hilux']))
            ->assertSee('ZZ-111-ZZ')->assertDontSee('YY-222-YY');

        $this->actingAs($admin)->get(route('admin.vehicules.index', ['etat' => 'en_maintenance']))
            ->assertSee('YY-222-YY')->assertDontSee('ZZ-111-ZZ');
    }

    public function test_les_filtres_disponible_et_affecte_distinguent_libres_et_occupes(): void
    {
        $libre = Vehicule::factory()->create(['immatriculation' => 'LI-111-BR']);
        $occupe = Vehicule::factory()->create(['immatriculation' => 'OC-222-CU']);
        $this->affecter($occupe, $this->conducteur(), -2, null);
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.vehicules.index', ['etat' => 'disponible']))
            ->assertSee('LI-111-BR')->assertDontSee('OC-222-CU');

        $this->actingAs($admin)->get(route('admin.vehicules.index', ['etat' => 'affecte']))
            ->assertSee('OC-222-CU')->assertDontSee('LI-111-BR');
    }

    // ----------------------------------------------------------- Conducteurs

    public function test_creation_d_un_conducteur(): void
    {
        $this->actingAs($this->admin())->post(route('admin.conducteurs.store'), [
            'name' => 'Salma El Idrissi',
            'email' => 'Salma@Example.test',
            'telephone' => '06 12 34 56 78',
            'password' => 'motdepasse123',
            'password_confirmation' => 'motdepasse123',
            'actif' => '1',
        ])->assertRedirect();

        $user = User::where('email', 'salma@example.test')->firstOrFail();
        $this->assertSame('conducteur', $user->role);
        $this->assertTrue((bool) $user->actif);
        $this->assertTrue(Hash::check('motdepasse123', $user->password));
    }

    public function test_le_mot_de_passe_est_obligatoire_a_la_creation_mais_pas_a_la_modification(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.conducteurs.store'), [
            'name' => 'Sans mot de passe', 'email' => 'x@example.test', 'actif' => '1',
        ])->assertSessionHasErrors('password');

        $conducteur = $this->conducteur(['password' => Hash::make('ancien-mdp-123')]);

        $this->actingAs($admin)->put(route('admin.conducteurs.update', $conducteur), [
            'name' => 'Nouveau nom', 'email' => $conducteur->email, 'actif' => '1', 'password' => '',
        ])->assertSessionHasNoErrors();

        $conducteur->refresh();
        $this->assertSame('Nouveau nom', $conducteur->name);
        $this->assertTrue(Hash::check('ancien-mdp-123', $conducteur->password));
    }

    public function test_on_ne_peut_pas_desactiver_un_conducteur_qui_a_une_affectation_en_cours(): void
    {
        $conducteur = $this->conducteur();
        $this->affecter(Vehicule::factory()->create(), $conducteur, -3, null);

        $this->actingAs($this->admin())->patch(route('admin.conducteurs.statut', $conducteur))
            ->assertSessionHas('error');

        $this->assertTrue((bool) $conducteur->fresh()->actif);
    }

    public function test_on_peut_desactiver_puis_reactiver_un_conducteur_libre(): void
    {
        $conducteur = $this->conducteur();
        $admin = $this->admin();

        $this->actingAs($admin)->patch(route('admin.conducteurs.statut', $conducteur));
        $this->assertFalse((bool) $conducteur->fresh()->actif);

        $this->actingAs($admin)->patch(route('admin.conducteurs.statut', $conducteur));
        $this->assertTrue((bool) $conducteur->fresh()->actif);
    }

    // ---------------------------------------------------------- Affectations

    public function test_creation_d_une_affectation_valide(): void
    {
        $vehicule = Vehicule::factory()->create();
        $conducteur = $this->conducteur();

        $this->actingAs($this->admin())
            ->post(route('admin.affectations.store'), $this->donneesAffectation($vehicule, $conducteur, 0, 10))
            ->assertRedirect(route('admin.affectations.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('affectations', 1);
    }

    public function test_un_vehicule_en_maintenance_ou_hors_service_ne_peut_pas_etre_affecte(): void
    {
        $admin = $this->admin();
        $conducteur = $this->conducteur();

        foreach ([Vehicule::factory()->enMaintenance()->create(), Vehicule::factory()->horsService()->create()] as $vehicule) {
            $this->actingAs($admin)
                ->post(route('admin.affectations.store'), $this->donneesAffectation($vehicule, $conducteur, 0, null))
                ->assertSessionHasErrors('vehicule_id');
        }

        $this->assertDatabaseCount('affectations', 0);
    }

    public function test_un_conducteur_desactive_ne_peut_pas_recevoir_de_vehicule(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.affectations.store'), $this->donneesAffectation(
                Vehicule::factory()->create(), $this->conducteur(['actif' => false]), 0, null
            ))
            ->assertSessionHasErrors('conducteur_id');
    }

    public function test_la_date_de_fin_ne_peut_pas_preceder_la_date_de_debut(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.affectations.store'), $this->donneesAffection(5, 2))
            ->assertSessionHasErrors('date_fin');
    }

    private function donneesAffection(int $debut, int $fin): array
    {
        return $this->donneesAffectation(Vehicule::factory()->create(), $this->conducteur(), $debut, $fin);
    }

    public function test_deux_affectations_d_un_meme_vehicule_ne_peuvent_pas_se_chevaucher(): void
    {
        $vehicule = Vehicule::factory()->create();
        $this->affecter($vehicule, $this->conducteur(), 0, 10);

        $admin = $this->admin();

        // Chevauchement partiel
        $this->actingAs($admin)
            ->post(route('admin.affectations.store'), $this->donneesAffectation($vehicule, $this->conducteur(), 5, 15))
            ->assertSessionHasErrors('vehicule_id');

        // Inclus dans la période existante
        $this->actingAs($admin)
            ->post(route('admin.affectations.store'), $this->donneesAffectation($vehicule, $this->conducteur(), 2, 3))
            ->assertSessionHasErrors('vehicule_id');

        // Le lendemain de la fin : autorisé
        $this->actingAs($admin)
            ->post(route('admin.affectations.store'), $this->donneesAffectation($vehicule, $this->conducteur(), 11, 20))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('affectations', 2);
    }

    public function test_un_conducteur_ne_peut_pas_conduire_deux_vehicules_en_meme_temps(): void
    {
        $conducteur = $this->conducteur();
        $this->affecter(Vehicule::factory()->create(), $conducteur, 0, 10);

        $this->actingAs($this->admin())
            ->post(route('admin.affectations.store'), $this->donneesAffectation(Vehicule::factory()->create(), $conducteur, 5, 8))
            ->assertSessionHasErrors('conducteur_id');
    }

    public function test_une_affectation_sans_fin_bloque_toutes_les_periodes_suivantes(): void
    {
        $vehicule = Vehicule::factory()->create();
        $this->affecter($vehicule, $this->conducteur(), -5, null);

        $this->actingAs($this->admin())
            ->post(route('admin.affectations.store'), $this->donneesAffectation($vehicule, $this->conducteur(), 100, 110))
            ->assertSessionHasErrors('vehicule_id');
    }

    public function test_modifier_une_affectation_ne_la_met_pas_en_conflit_avec_elle_meme(): void
    {
        $vehicule = Vehicule::factory()->create();
        $conducteur = $this->conducteur();
        $affectation = $this->affecter($vehicule, $conducteur, 0, 10);

        $this->actingAs($this->admin())
            ->put(route('admin.affectations.update', $affectation), $this->donneesAffectation($vehicule, $conducteur, 0, 20))
            ->assertSessionHasNoErrors();

        $this->assertSame($this->jour(20), $affectation->fresh()->date_fin->toDateString());
    }

    public function test_terminer_une_affectation_en_cours_fixe_la_fin_a_aujourd_hui(): void
    {
        $affectation = $this->affecter(Vehicule::factory()->create(), $this->conducteur(), -5, null);

        $this->actingAs($this->admin())->patch(route('admin.affectations.terminer', $affectation))
            ->assertSessionHas('success');

        $this->assertTrue($affectation->fresh()->date_fin->isToday());
    }

    public function test_on_ne_peut_pas_terminer_une_affectation_a_venir(): void
    {
        $affectation = $this->affecter(Vehicule::factory()->create(), $this->conducteur(), 5, 10);

        $this->actingAs($this->admin())->patch(route('admin.affectations.terminer', $affectation))
            ->assertSessionHas('error');

        $this->assertSame($this->jour(10), $affectation->fresh()->date_fin->toDateString());
    }

    public function test_la_liste_des_affectations_se_filtre_par_statut(): void
    {
        $admin = $this->admin();
        $passee = $this->affecter(Vehicule::factory()->create(['immatriculation' => 'PA-111-SS']), $this->conducteur(), -30, -20);
        $future = $this->affecter(Vehicule::factory()->create(['immatriculation' => 'FU-222-TU']), $this->conducteur(), 20, 30);

        $this->actingAs($admin)->get(route('admin.affectations.index', ['statut' => 'terminee']))
            ->assertSee('PA-111-SS')->assertDontSee('FU-222-TU');

        $this->actingAs($admin)->get(route('admin.affectations.index', ['statut' => 'a_venir']))
            ->assertSee('FU-222-TU')->assertDontSee('PA-111-SS');
    }
}
