<x-app-layout title="Signalements">
    <x-slot name="header">
        <x-parc.page-header title="Signalements" subtitle="Pannes déclarées par les conducteurs, à traiter puis à clôturer.">
            <x-parc.export-btn :href="route('admin.export.signalements', request()->query())" />
        </x-parc.page-header>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <x-parc.flash />
            <x-parc.stats :items="[
                ['label' => 'En attente', 'value' => $stats['en_attente'], 'tone' => 'rose'],
                ['label' => 'Pris en charge', 'value' => $stats['en_cours'], 'tone' => 'amber'],
                ['label' => 'Résolus', 'value' => $stats['resolu'], 'tone' => 'emerald'],
            ]" />

            <div class="card overflow-hidden">
                <form method="GET" action="{{ route('admin.signalements.index') }}" class="flex flex-col gap-3 border-b border-slate-200 p-4 sm:flex-row sm:items-center">
                    <div class="flex-1">
                        <label for="q" class="sr-only">Rechercher</label>
                        <input id="q" type="search" name="q" value="{{ $recherche }}" placeholder="Description, conducteur ou véhicule" class="field">
                    </div>
                    <div>
                        <label for="statut" class="sr-only">Statut</label>
                        <select id="statut" name="statut" class="field sm:w-48">
                            <option value="">Tous les statuts</option>
                            @foreach (\App\Models\Signalement::STATUTS as $cle => [$libelle])
                                <option value="{{ $cle }}" @selected($statut === $cle)>{{ $libelle }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-center gap-3">
                        <x-parc.btn type="submit" variant="secondary">Filtrer</x-parc.btn>
                        @if ($recherche !== '' || $statut)
                            <a href="{{ route('admin.signalements.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800">Réinitialiser</a>
                        @endif
                    </div>
                </form>

                @if ($signalements->isEmpty())
                    <x-parc.empty title="Aucun signalement" text="Aucune panne ne correspond à ces critères." />
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($signalements as $s)
                            <li>
                                <a href="{{ route('admin.signalements.show', $s) }}" class="flex flex-col gap-2 px-4 py-4 hover:bg-slate-50 sm:flex-row sm:items-center sm:gap-5">
                                    <div class="shrink-0"><x-parc.plate :value="$s->vehicule->immatriculation" /></div>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-medium text-slate-900">{{ \Illuminate\Support\Str::limit($s->description, 110) }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500">{{ $s->conducteur->name }} · {{ $s->date_signalement->format('d/m/Y H:i') }}</p>
                                    </div>
                                    <x-parc.statut-signalement :signalement="$s" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    @if ($signalements->hasPages())
                        <div class="border-t border-slate-200 px-4 py-3">{{ $signalements->links() }}</div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
