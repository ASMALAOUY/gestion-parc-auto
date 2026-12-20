<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ConducteurRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('email')) {
            $this->merge(['email' => mb_strtolower(trim((string) $this->input('email')))]);
        }
    }

    public function rules(): array
    {
        $conducteur = $this->route('conducteur');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'string', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($conducteur?->id),
            ],
            'telephone' => ['nullable', 'string', 'regex:/^[0-9+\s().-]{8,20}$/'],
            // Obligatoire à la création, facultatif ensuite (vide = on ne change pas).
            'password' => [
                $conducteur ? 'nullable' : 'required',
                'confirmed',
                Password::min(8),
            ],
            'actif' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom est obligatoire.',
            'email.required' => "L'adresse e-mail est obligatoire.",
            'email.email' => "L'adresse e-mail n'est pas valide.",
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
            'telephone.regex' => 'Le numéro de téléphone n\'est pas valide (8 à 20 caractères : chiffres, +, espaces).',
            'password.required' => 'Le mot de passe est obligatoire pour un nouveau conducteur.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
        ];
    }
}
