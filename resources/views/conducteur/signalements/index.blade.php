<x-app-layout title="Mes signalements">
    <x-slot name="header">
        <x-parc.page-header title="Mes signalements" subtitle="Suivez la prise en charge de vos pannes déclarées.">
            @if ($vehicule)
                <x-parc.btn :href="route('conducteur.signalements.create')" variant="warning"><x-parc.icon name="plus" class="h-4 w-4" /> Signaler une panne</x-parc.btn>
            @endif
        </x-parc.page-header>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
            <x-parc.flash />

            <div class="flex flex-wrap gap-2 text-sm font-medium">
                @foreach ([null => 'Tous'] + collect(\App\Models\Signalement::STATUTS)->map(fn ($s) => $s[0])->all() as $cle => $libelle)
                    <a href="{{ route('conducteur.signalements.index', $cle ? ['statut' => $cle] : []) }}"
                       class="rounded-full px-3.5 py-1.5 {{ ($statut ?: null) === ($cle ?: null) ? 'bg-brand-700 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50' }}">{{ $libelle }}</a>
                @endforeach
            </div>

            <div class="card overflow-hidden">
                @forelse ($signalements as $s)
                    <a href="{{ route('conducteur.signalements.show', $s) }}" class="flex items-center gap-4 border-b border-slate-100 px-5 py-4 last:border-0 hover:bg-slate-50">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium text-slate-900">{{ \Illuminate\Support\Str::limit($s->description, 80) }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $s->vehicule->immatriculation }} · {{ $s->date_signalement->format('d/m/Y H:i') }}</p>
                        </div>
                        <x-parc.statut-signalement :signalement="$s" />
                    </a>
                @empty
                    <x-parc.empty title="Aucun signalement" :text="$vehicule ? 'Un problème avec votre véhicule ? Déclarez-le, le responsable du parc sera prévenu.' : 'Un véhicule doit vous être affecté pour pouvoir signaler une panne.'">
                        @if ($vehicule)<x-parc.btn :href="route('conducteur.signalements.create')">Signaler une panne</x-parc.btn>@endif
                    </x-parc.empty>
                @endforelse
                @if ($signalements->hasPages())
                    <div class="border-t border-slate-200 px-4 py-3">{{ $signalements->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
