<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MaintenanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Accès limité aux administrateurs par le middleware « role:admin ».
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'type' => trim((string) $this->input('type')),
            // Les virgules décimales (« 1 250,50 ») sont acceptées.
            'cout' => $this->filled('cout')
                ? str_replace([' ', "\u{00A0}", ','], ['', '', '.'], (string) $this->input('cout'))
                : 0,
        ]);
    }

    public function rules(): array
    {
        return [
            'vehicule_id' => ['required', 'integer', 'exists:vehicules,id'],
            'signalement_id' => ['nullable', 'integer', 'exists:signalements,id'],
            'type' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'date_prevue' => ['required', 'date'],
            'date_realisation' => ['nullable', 'date', 'before_or_equal:today'],
            'cout' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'statut' => ['required', Rule::in(array_keys(\App\Models\Maintenance::STATUTS))],
        ];
    }

    public function messages(): array
    {
        return [
            'vehicule_id.required' => 'Choisissez un véhicule.',
            'vehicule_id.exists' => "Ce véhicule n'existe pas.",
            'type.required' => "Le type d'intervention est obligatoire.",
            'type.max' => "Le type d'intervention ne doit pas dépasser 100 caractères.",
            'description.max' => 'La description ne doit pas dépasser 2000 caractères.',
            'date_prevue.required' => 'La date prévue est obligatoire.',
            'date_prevue.date' => "La date prévue n'est pas valide.",
            'date_realisation.before_or_equal' => 'La date de réalisation ne peut pas être dans le futur.',
            'cout.numeric' => 'Le coût doit être un montant (ex. 1250,50).',
            'cout.min' => 'Le coût ne peut pas être négatif.',
            'statut.required' => 'Le statut est obligatoire.',
            'statut.in' => "Le statut choisi n'est pas valide.",
        ];
    }
}
