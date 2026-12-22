<?php

namespace App\Http\Requests;

use App\Models\User;
use App\Models\Vehicule;
use App\Services\AffectationService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class AffectationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'vehicule_id' => ['required', 'integer', 'exists:vehicules,id'],
            'conducteur_id' => [
                'required', 'integer',
                Rule::exists('users', 'id')->where('role', 'conducteur'),
            ],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['nullable', 'date', 'after_or_equal:date_debut'],
        ];
    }

    /**
     * Règles métier, vérifiées seulement si le format des champs est correct.
     */
    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $affectation = $this->route('affectation'); // null à la création
            $vehicule = Vehicule::findOrFail($this->integer('vehicule_id'));
            $conducteur = User::findOrFail($this->integer('conducteur_id'));
            $debut = $this->input('date_debut');
            $fin = $this->input('date_fin') ?: null;

            // 1. Le véhicule doit être utilisable (sauf s'il l'était déjà lors de l'affectation).
            $vehiculeInchange = $affectation && $affectation->vehicule_id === $vehicule->id;
            if ($vehicule->etat !== 'disponible' && ! $vehiculeInchange) {
                $etat = $vehicule->etat === 'en_maintenance' ? 'en maintenance' : 'hors service';
                $validator->errors()->add('vehicule_id', "Ce véhicule est {$etat} : il ne peut pas être affecté.");
            }

            // 2. Le conducteur doit avoir un compte actif.
            $conducteurInchange = $affectation && $affectation->conducteur_id === $conducteur->id;
            if (! $conducteur->actif && ! $conducteurInchange) {
                $validator->errors()->add('conducteur_id', 'Ce conducteur est désactivé : il ne peut pas recevoir de véhicule.');
            }

            // 3. Un véhicule ne peut avoir deux affectations qui se chevauchent.
            if ($conflit = AffectationService::conflitVehicule($vehicule->id, $debut, $fin, $affectation?->id)) {
                $validator->errors()->add('vehicule_id', 'Ce véhicule est déjà affecté '.AffectationService::periode($conflit).'.');
            }

            // 4. Un conducteur ne peut conduire qu'un véhicule à la fois.
            if ($conflit = AffectationService::conflitConducteur($conducteur->id, $debut, $fin, $affectation?->id)) {
                $validator->errors()->add('conducteur_id', 'Ce conducteur a déjà une affectation '.AffectationService::periode($conflit).'.');
            }
        }];
    }

    public function messages(): array
    {
        return [
            'vehicule_id.required' => 'Choisissez un véhicule.',
            'vehicule_id.exists' => "Ce véhicule n'existe pas.",
            'conducteur_id.required' => 'Choisissez un conducteur.',
            'conducteur_id.exists' => "Ce conducteur n'existe pas.",
            'date_debut.required' => 'La date de début est obligatoire.',
            'date_debut.date' => "La date de début n'est pas valide.",
            'date_fin.date' => "La date de fin n'est pas valide.",
            'date_fin.after_or_equal' => 'La date de fin doit être le même jour ou après la date de début.',
        ];
    }
}
