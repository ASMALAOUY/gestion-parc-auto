@php($method = $method ?? 'POST')

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <form method="POST" action="{{ $action }}" class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200 lg:col-span-2" novalidate>
        @csrf
        @if ($method !== 'POST') @method($method) @endif

        <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2">
            <x-parc.select name="vehicule_id" label="Véhicule" required placeholder="Choisir un véhicule"
                           :value="$affectation->vehicule_id" wrapper="sm:col-span-2"
                           :options="$vehicules->mapWithKeys(fn ($v) => [$v->id => $v->immatriculation.' — '.$v->marque.' '.$v->modele])->all()"
                           :hint="$vehicules->isEmpty() ? 'Aucun véhicule disponible pour le moment.' : 'Seuls les véhicules à l\'état « disponible » sont proposés.'" />

            <x-parc.select name="conducteur_id" label="Conducteur" required placeholder="Choisir un conducteur"
                           :value="$affectation->conducteur_id" wrapper="sm:col-span-2"
                           :options="$conducteurs->pluck('name', 'id')->all()"
                           :hint="$conducteurs->isEmpty() ? 'Aucun conducteur actif pour le moment.' : 'Seuls les comptes actifs sont proposés.'" />

            <x-parc.input name="date_debut" label="Date de début" type="date" required
                          :value="$affectation->date_debut?->format('Y-m-d')" />

            <x-parc.input name="date_fin" label="Date de fin" type="date"
                          :value="$affectation->date_fin?->format('Y-m-d')"
                          hint="Laissez vide si la durée n'est pas définie." />
        </div>

        <div class="flex items-center justify-end gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4">
            <x-parc.btn variant="secondary" :href="route('admin.affectations.index')">Annuler</x-parc.btn>
            <x-parc.btn type="submit">{{ $affectation->exists ? 'Enregistrer les modifications' : 'Créer l\'affectation' }}</x-parc.btn>
        </div>
    </form>

    <aside class="h-fit rounded-xl bg-slate-50 p-6 ring-1 ring-slate-200" aria-labelledby="regles">
        <h2 id="regles" class="text-base font-semibold text-slate-900">Ce qui est vérifié</h2>
        <ul class="mt-3 space-y-3 text-sm text-slate-600">
            <li class="flex gap-2"><svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd"/></svg>Le véhicule est disponible : ni en maintenance, ni hors service.</li>
            <li class="flex gap-2"><svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd"/></svg>Le compte du conducteur est actif.</li>
            <li class="flex gap-2"><svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd"/></svg>Le véhicule n'a pas d'autre affectation sur la même période.</li>
            <li class="flex gap-2"><svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd"/></svg>Le conducteur ne conduit pas déjà un autre véhicule sur la même période.</li>
            <li class="flex gap-2"><svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd"/></svg>La date de fin n'est pas avant la date de début.</li>
        </ul>
    </aside>
</div>
