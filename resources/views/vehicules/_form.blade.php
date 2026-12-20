@php($method = $method ?? 'POST')

<form method="POST" action="{{ $action }}" class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200" novalidate>
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2">
        <x-parc.input name="immatriculation" label="Immatriculation" :value="$vehicule->immatriculation" required
                      hint="Enregistrée en majuscules. Chaque immatriculation est unique." autocomplete="off" />

        <x-parc.select name="etat" label="État" :value="$vehicule->etat" required
                       :options="['disponible' => 'Disponible', 'en_maintenance' => 'En maintenance', 'hors_service' => 'Hors service']"
                       hint="Seul un véhicule disponible peut être affecté à un conducteur." />

        <x-parc.input name="marque" label="Marque" :value="$vehicule->marque" required />
        <x-parc.input name="modele" label="Modèle" :value="$vehicule->modele" required />

        <x-parc.input name="kilometrage" label="Kilométrage (km)" type="number" :value="$vehicule->kilometrage" required
                      :min="$vehicule->exists ? $vehicule->getOriginal('kilometrage') : 0" step="1" inputmode="numeric"
                      :hint="$vehicule->exists ? 'Le compteur ne peut pas revenir en dessous de la valeur actuelle.' : null"
                      wrapper="sm:max-w-xs" />
    </div>

    <div class="flex items-center justify-end gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4">
        <x-parc.btn variant="secondary" :href="$vehicule->exists ? route('admin.vehicules.show', $vehicule) : route('admin.vehicules.index')">Annuler</x-parc.btn>
        <x-parc.btn type="submit">{{ $vehicule->exists ? 'Enregistrer les modifications' : 'Ajouter le véhicule' }}</x-parc.btn>
    </div>
</form>
