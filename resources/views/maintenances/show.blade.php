<x-app-layout :title="$maintenance->type">
    <x-slot name="header">
        <x-parc.page-header :title="$maintenance->type" :back="route('admin.maintenances.index')" back-label="Maintenances">
            <x-slot name="lead"><x-parc.plate :value="$maintenance->vehicule->immatriculation" size="lg" /></x-slot>
            <x-slot name="badge"><x-parc.statut-maintenance :maintenance="$maintenance" /></x-slot>
            <x-parc.btn variant="secondary" :href="route('admin.maintenances.edit', $maintenance)"><x-parc.icon name="pencil" class="h-4 w-4" /> Modifier</x-parc.btn>
        </x-parc.page-header>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-3 lg:px-8">
            <div class="space-y-6 lg:col-span-2">
                <x-parc.flash />
                <section class="card p-6" aria-labelledby="detail">
                    <h2 id="detail" class="card-title">Détails de l'intervention</h2>
                    <dl class="mt-4 divide-y divide-slate-100 text-sm">
                        <div class="flex justify-between gap-4 py-2.5"><dt class="text-slate-500">Véhicule</dt><dd class="font-medium"><a class="text-brand-700 hover:text-brand-900" href="{{ route('admin.vehicules.show', $maintenance->vehicule) }}">{{ $maintenance->vehicule->nomComplet() }}</a></dd></div>
                        <div class="flex justify-between gap-4 py-2.5"><dt class="text-slate-500">Date prévue</dt><dd class="font-medium tabular-nums text-slate-900">{{ $maintenance->date_prevue->format('d/m/Y') }}</dd></div>
                        <div class="flex justify-between gap-4 py-2.5"><dt class="text-slate-500">Date de réalisation</dt><dd class="font-medium tabular-nums text-slate-900">{{ $maintenance->date_realisation?->format('d/m/Y') ?? '—' }}</dd></div>
                        <div class="flex justify-between gap-4 py-2.5"><dt class="text-slate-500">Coût</dt><dd class="font-medium text-slate-900"><x-parc.money :value="$maintenance->cout" /></dd></div>
                        <div class="flex justify-between gap-4 py-2.5"><dt class="text-slate-500">Enregistrée par</dt><dd class="font-medium text-slate-900">{{ $maintenance->administrateur?->name ?? '—' }}</dd></div>
                    </dl>
                    @if ($maintenance->description)
                        <div class="mt-4 rounded-lg bg-slate-50 p-4 text-sm leading-relaxed text-slate-700">{!! nl2br(e($maintenance->description)) !!}</div>
                    @endif
                </section>

                @if ($maintenance->signalement)
                    <section class="card p-6" aria-labelledby="origine">
                        <h2 id="origine" class="card-title">Signalement d'origine</h2>
                        <p class="mt-2 text-sm text-slate-600">Déclaré par {{ $maintenance->signalement->conducteur->name }} le {{ $maintenance->signalement->date_signalement->format('d/m/Y') }}.</p>
                        <a href="{{ route('admin.signalements.show', $maintenance->signalement) }}" class="mt-2 inline-block text-sm font-medium text-brand-700 hover:text-brand-900">Ouvrir le signalement</a>
                    </section>
                @endif

                @unless ($maintenance->statut === 'terminee')
                    <div class="flex justify-end">
                        <x-parc.confirm-delete :action="route('admin.maintenances.destroy', $maintenance)" message="Supprimer cette intervention ?" label="Supprimer l'intervention" />
                    </div>
                @endunless
            </div>

            <aside class="space-y-6">
                @if (in_array($maintenance->statut, ['planifiee', 'en_cours']))
                    <section class="card p-6" aria-labelledby="actions">
                        <h2 id="actions" class="card-title">Faire avancer l'intervention</h2>
                        <div class="mt-4 space-y-3">
                            @if ($maintenance->statut === 'planifiee')
                                <form method="POST" action="{{ route('admin.maintenances.statut', $maintenance) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="statut" value="en_cours">
                                    <x-parc.btn type="submit" variant="warning" class="w-full">Démarrer l'intervention</x-parc.btn>
                                    <p class="mt-1.5 text-xs text-slate-500">Le véhicule passe « en maintenance ».</p>
                                </form>
                            @endif

                            <form method="POST" action="{{ route('admin.maintenances.statut', $maintenance) }}" class="space-y-3 rounded-lg bg-slate-50 p-3">
                                @csrf @method('PATCH')
                                <input type="hidden" name="statut" value="terminee">
                                <label for="cout-final" class="block text-sm font-medium text-slate-700">Coût final (MAD)</label>
                                <input id="cout-final" name="cout" type="number" step="0.01" min="0" value="{{ old('cout', $maintenance->cout) }}" class="field">
                                @error('cout')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
                                <x-parc.btn type="submit" variant="success" class="w-full">Terminer l'intervention</x-parc.btn>
                            </form>

                            <form method="POST" action="{{ route('admin.maintenances.statut', $maintenance) }}" onsubmit="return confirm('Annuler cette intervention ?')">
                                @csrf @method('PATCH')
                                <input type="hidden" name="statut" value="annulee">
                                <x-parc.btn type="submit" variant="secondary" class="w-full">Annuler l'intervention</x-parc.btn>
                            </form>
                        </div>
                    </section>
                @else
                    <section class="card p-6">
                        <p class="text-sm text-slate-600">Cette intervention est clôturée. Elle reste dans l'historique du véhicule.</p>
                    </section>
                @endif
            </aside>
        </div>
    </div>
</x-app-layout>
