<x-app-layout title="Signalement">
    <x-slot name="header">
        <x-parc.page-header title="Signalement de panne" :back="route('admin.signalements.index')" back-label="Signalements">
            <x-slot name="lead"><x-parc.plate :value="$signalement->vehicule->immatriculation" size="lg" /></x-slot>
            <x-slot name="badge"><x-parc.statut-signalement :signalement="$signalement" /></x-slot>
            @if ($signalement->statut !== 'resolu')
                <x-parc.btn :href="route('admin.maintenances.create', ['signalement_id' => $signalement->id])"><x-parc.icon name="wrench" class="h-4 w-4" /> Planifier une intervention</x-parc.btn>
            @endif
        </x-parc.page-header>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-3 lg:px-8">
            <div class="space-y-6 lg:col-span-2">
                <x-parc.flash />
                <section class="card p-6" aria-labelledby="desc">
                    <h2 id="desc" class="card-title">Description du problème</h2>
                    <p class="mt-1 text-xs text-slate-500">Déclaré le {{ $signalement->date_signalement->format('d/m/Y à H:i') }} par {{ $signalement->conducteur->name }}</p>
                    <div class="mt-4 rounded-lg bg-slate-50 p-4 text-sm leading-relaxed text-slate-800">{!! nl2br(e($signalement->description)) !!}</div>
                </section>

                @if ($signalement->maintenances->isNotEmpty())
                    <section class="card overflow-hidden" aria-labelledby="interv">
                        <h2 id="interv" class="card-title border-b border-slate-100 px-6 py-4">Interventions liées</h2>
                        @foreach ($signalement->maintenances as $m)
                            <a href="{{ route('admin.maintenances.show', $m) }}" class="flex items-center justify-between gap-3 border-b border-slate-100 px-6 py-3 last:border-0 hover:bg-slate-50">
                                <span class="text-sm font-medium text-slate-900">{{ $m->type }} · {{ $m->date_prevue->format('d/m/Y') }}</span>
                                <x-parc.statut-maintenance :maintenance="$m" />
                            </a>
                        @endforeach
                    </section>
                @endif
            </div>

            <aside class="space-y-6">
                <section class="card p-6" aria-labelledby="traiter">
                    <h2 id="traiter" class="card-title">Traitement</h2>
                    <form method="POST" action="{{ route('admin.signalements.update', $signalement) }}" class="mt-4 space-y-4">
                        @csrf @method('PUT')
                        <x-parc.select name="statut" label="Statut" :value="$signalement->statut"
                            :options="collect(\App\Models\Signalement::STATUTS)->map(fn ($s) => $s[0])->all()" required />
                        <x-parc.textarea name="commentaire_admin" label="Réponse au conducteur" :value="$signalement->commentaire_admin" rows="4"
                            hint="Le conducteur reçoit une notification." />
                        <x-parc.btn type="submit" class="w-full">Enregistrer</x-parc.btn>
                    </form>
                </section>

                <section class="card p-6" aria-labelledby="cond">
                    <h2 id="cond" class="card-title">Conducteur</h2>
                    <p class="mt-3 text-sm font-medium text-slate-900">{{ $signalement->conducteur->name }}</p>
                    <p class="text-sm text-slate-500">{{ $signalement->conducteur->email }}</p>
                    @if ($signalement->conducteur->telephone)
                        <p class="mt-1 flex items-center gap-1.5 text-sm text-slate-600"><x-parc.icon name="phone" class="h-4 w-4" />{{ $signalement->conducteur->telephone }}</p>
                    @endif
                    <a href="{{ route('admin.vehicules.show', $signalement->vehicule) }}" class="mt-3 inline-block text-sm font-medium text-brand-700 hover:text-brand-900">Fiche du véhicule</a>
                </section>
            </aside>
        </div>
    </div>
</x-app-layout>
