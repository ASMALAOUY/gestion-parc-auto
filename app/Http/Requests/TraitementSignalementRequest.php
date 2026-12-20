<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Traitement d'un signalement par l'administrateur. */
class TraitementSignalementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'statut' => ['required', Rule::in(['en_attente', 'en_cours', 'resolu'])],
            'commentaire_admin' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'statut.required' => 'Choisissez un statut.',
            'statut.in' => "Le statut choisi n'est pas valide.",
            'commentaire_admin.max' => 'Le commentaire ne doit pas dépasser 2000 caractères.',
        ];
    }
}
