<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehiculeRequest extends FormRequest
{
    public function authorize(): bool
    {
        // L'accès est déjà limité aux administrateurs par le middleware « role:admin ».
        return true;
    }

    protected function prepareForValidation(): void
    {
        // On normalise l'immatriculation pour éviter les doublons « ab-123 » / « AB-123 ».
        if ($this->has('immatriculation')) {
            $this->merge([
                'immatriculation' => mb_strtoupper(trim((string) $this->input('immatriculation'))),
            ]);
        }
    }

    public function rules(): array
    {
        $vehicule = $this->route('vehicule');

        return [
            'immatriculation' => [
                'required', 'string', 'max:30',
                Rule::unique('vehicules', 'immatriculation')->ignore($vehicule?->id),
            ],
            'marque' => ['required', 'string', 'max:60'],
            'modele' => ['required', 'string', 'max:60'],
            'kilometrage' => [
                'required', 'integer', 'max:9999999',
                // Un compteur ne revient jamais en arrière.
                'min:'.($vehicule?->kilometrage ?? 0),
            ],
            'etat' => ['required', Rule::in(['disponible', 'en_maintenance', 'hors_service'])],
        ];
    }

    public function messages(): array
    {
        return [
            'immatriculation.required' => "L'immatriculation est obligatoire.",
            'immatriculation.unique' => 'Un véhicule avec cette immatriculation existe déjà.',
            'immatriculation.max' => "L'immatriculation ne doit pas dépasser 30 caractères.",
            'marque.required' => 'La marque est obligatoire.',
            'modele.required' => 'Le modèle est obligatoire.',
            'kilometrage.required' => 'Le kilométrage est obligatoire.',
            'kilometrage.integer' => 'Le kilométrage doit être un nombre entier.',
            'kilometrage.min' => 'Le kilométrage ne peut pas être inférieur à la valeur actuelle (:min km).',
            'kilometrage.max' => 'Le kilométrage saisi est trop élevé.',
            'etat.required' => "L'état du véhicule est obligatoire.",
            'etat.in' => "L'état choisi n'est pas valide.",
        ];
    }
}
