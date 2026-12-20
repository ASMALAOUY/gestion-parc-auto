<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Déclaration d'une panne par un conducteur : seule la description est saisie. */
class SignalementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['description' => trim((string) $this->input('description'))]);
    }

    public function rules(): array
    {
        return [
            'description' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'description.required' => 'Décrivez le problème rencontré.',
            'description.min' => 'Donnez un peu plus de détails (au moins 10 caractères) pour faciliter la réparation.',
            'description.max' => 'La description ne doit pas dépasser 2000 caractères.',
        ];
    }
}
