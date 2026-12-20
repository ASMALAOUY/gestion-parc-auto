<x-app-layout title="Signalement">
    <x-slot name="header">
        <x-parc.page-header title="Mon signalement" :back="route('conducteur.signalements.index')" back-label="Mes signalements">
            <x-slot name="lead"><x-parc.plate :value="$signalement->vehicule->immatriculation" /></x-slot>
            <x-slot name="badge"><x-parc.statut-signalement :signalement="$signalement" /></x-slot>
        </x-parc.page-header>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="mx-auto max-w-2xl space-y-6 px-4 sm:px-6 lg:px-8">
            <x-parc.flash />

            <section class="card p-6" aria-labelledby="desc">
                <h2 id="desc" class="card-title">Votre description</h2>
                <p class="mt-1 text-xs text-slate-500">Envoyé le {{ $signalement->date_signalement->format('d/m/Y à H:i') }}</p>
                <div class="mt-4 rounded-lg bg-slate-50 p-4 text-sm leading-relaxed text-slate-800">{!! nl2br(e($signalement->description)) !!}</div>
            </section>

            <section class="card p-6" aria-labelledby="suivi">
                <h2 id="suivi" class="card-title">Suivi de la prise en charge</h2>
                @php
                    $etapes = [['en_attente', 'Reçu par le responsable du parc'], ['en_cours', 'Pris en charge'], ['resolu', 'Résolu']];
                    $rang = array_search($signalement->statut, array_column($etapes, 0));
                @endphp
                <ol class="mt-4 space-y-4">
                    @foreach ($etapes as $i => [$cle, $libelle])
                        <li class="flex items-center gap-3 text-sm {{ $i <= $rang ? 'font-medium text-slate-900' : 'text-slate-400' }}">
                            <span class="flex h-6 w-6 items-center justify-center rounded-full {{ $i <= $rang ? 'bg-emerald-500 text-white' : 'bg-slate-100' }}">
                                @if ($i <= $rang)<x-parc.icon name="check" class="h-3.5 w-3.5" />@endif
                            </span>
                            {{ $libelle }}
                            @if ($cle === 'resolu' && $signalement->resolu_le)<span class="text-xs font-normal text-slate-500">le {{ $signalement->resolu_le->format('d/m/Y') }}</span>@endif
                        </li>
                    @endforeach
                </ol>

                @if ($signalement->commentaire_admin)
                    <div class="mt-5 rounded-lg bg-brand-50 p-4 text-sm text-brand-950">
                        <p class="font-medium">Réponse du responsable du parc</p>
                        <p class="mt-1 leading-relaxed">{!! nl2br(e($signalement->commentaire_admin)) !!}</p>
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
