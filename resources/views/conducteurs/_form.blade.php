@php($method = $method ?? 'POST')

<form method="POST" action="{{ $action }}" class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200" novalidate>
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    <div class="space-y-8 p-6">
        <fieldset>
            <legend class="text-base font-semibold text-slate-900">Identité</legend>
            <div class="mt-4 grid grid-cols-1 gap-6 sm:grid-cols-2">
                <x-parc.input name="name" label="Nom complet" :value="$conducteur->name" required autocomplete="off" wrapper="sm:col-span-2" />
                <x-parc.input name="email" label="Adresse e-mail" type="email" :value="$conducteur->email" required
                              hint="Sert d'identifiant de connexion." autocomplete="off" />
                <x-parc.input name="telephone" label="Téléphone" type="tel" :value="$conducteur->telephone"
                              placeholder="06 12 34 56 78" autocomplete="off" />
            </div>
        </fieldset>

        <fieldset>
            <legend class="text-base font-semibold text-slate-900">Accès à l'application</legend>
            <div class="mt-4 grid grid-cols-1 gap-6 sm:grid-cols-2">
                <x-parc.input name="password" :label="$conducteur->exists ? 'Nouveau mot de passe' : 'Mot de passe'" type="password"
                              :required="! $conducteur->exists"
                              :hint="$conducteur->exists ? 'Laissez vide pour conserver le mot de passe actuel.' : '8 caractères minimum.'"
                              autocomplete="new-password" />
                <x-parc.input name="password_confirmation" label="Confirmer le mot de passe" type="password"
                              :required="! $conducteur->exists" autocomplete="new-password" />
            </div>

            <div class="mt-6 flex items-start gap-3">
                <input type="hidden" name="actif" value="0">
                <input id="actif" type="checkbox" name="actif" value="1" @checked(old('actif', $conducteur->actif))
                       class="mt-0.5 h-4 w-4 rounded border-slate-300 text-brand-700 focus:ring-brand-600">
                <label for="actif" class="text-sm">
                    <span class="font-medium text-slate-900">Compte actif</span>
                    <span class="block text-slate-500">Un conducteur désactivé ne peut plus recevoir de véhicule.</span>
                </label>
            </div>
        </fieldset>
    </div>

    <div class="flex items-center justify-end gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4">
        <x-parc.btn variant="secondary" :href="$conducteur->exists ? route('admin.conducteurs.show', $conducteur) : route('admin.conducteurs.index')">Annuler</x-parc.btn>
        <x-parc.btn type="submit">{{ $conducteur->exists ? 'Enregistrer les modifications' : 'Créer le compte' }}</x-parc.btn>
    </div>
</form>
