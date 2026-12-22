@php
    $options = $vehicules->mapWithKeys(fn ($v) => [$v->id => $v->immatriculation.' — '.$v->nomComplet()])->all();
    $statuts = collect(\App\Models\Maintenance::STATUTS)->map(fn ($s) => $s[0])->all();
@endphp

@if ($signalement)
    <div class="rounded-lg bg-amber-50 p-4 text-sm text-amber-900 ring-1 ring-inset ring-amber-600/20">
        <p class="font-medium">Intervention liée à un signalement de {{ $signalement->conducteur->name ?? 'conducteur' }}</p>
        <p class="mt-1">« {{ \Illuminate\Support\Str::limit($signalement->description, 160) }} »</p>
        <p class="mt-1 text-xs">Le signalement passera « pris en charge », puis « résolu » quand l'intervention sera terminée.</p>
    </div>
    <input type="hidden" name="signalement_id" value="{{ $signalement->id }}">
@endif

<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <x-parc.select name="vehicule_id" label="Véhicule" :options="$options" :value="$maintenance->vehicule_id" placeholder="Choisir un véhicule" required wrapper="sm:col-span-2" />

    <div>
        <label for="type" class="block text-sm font-medium text-slate-700">Type d'intervention <span class="text-rose-600" aria-hidden="true">*</span></label>
        <input id="type" name="type" list="types-maintenance" value="{{ old('type', $maintenance->type) }}" required maxlength="100"
               placeholder="Vidange, freins, pneus…"
               class="mt-1 block w-full rounded-lg text-sm shadow-sm focus:ring-brand-600 {{ $errors->has('type') ? 'border-rose-400' : 'border-slate-300 focus:border-brand-600' }}">
        <datalist id="types-maintenance">
            @foreach (\App\Models\Maintenance::TYPES as $t)<option value="{{ $t }}">@endforeach
        </datalist>
        @error('type')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
    </div>

    <x-parc.select name="statut" label="Statut" :options="$statuts" :value="$maintenance->statut" required />

    <x-parc.input name="date_prevue" label="Date prévue" type="date" :value="$maintenance->date_prevue?->format('Y-m-d')" required />
    <x-parc.input name="date_realisation" label="Date de réalisation" type="date" :value="$maintenance->date_realisation?->format('Y-m-d')"
                  hint="À renseigner une fois l'intervention faite (aujourd'hui par défaut si terminée)." />

    <x-parc.input name="cout" label="Coût (MAD)" type="text" inputmode="decimal" :value="$maintenance->cout !== null ? number_format((float) $maintenance->cout, 2, ',', '') : '0,00'"
                  hint="Montant réel ou estimé de la réparation." required />

    <x-parc.textarea name="description" label="Description" :value="$maintenance->description" rows="4" wrapper="sm:col-span-2"
                     hint="Travaux à effectuer, pièces, garage…" />
</div>
