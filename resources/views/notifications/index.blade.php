<x-app-layout title="Notifications">
    <x-slot name="header">
        <x-parc.page-header title="Notifications" :subtitle="$nonLues > 0 ? $nonLues.' non lue(s)' : 'Vous êtes à jour.'">
            @if ($nonLues > 0)
                <form method="POST" action="{{ route('notifications.tout-lire') }}">
                    @csrf
                    <x-parc.btn type="submit" variant="secondary"><x-parc.icon name="check" class="h-4 w-4" /> Tout marquer comme lu</x-parc.btn>
                </form>
            @endif
        </x-parc.page-header>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
            <x-parc.flash />

            {{-- Demandes d'inscription de nouveaux conducteurs (administrateur) --}}
            @if ($demandes->isNotEmpty())
                <div class="card overflow-hidden ring-2 ring-amber-300">
                    <div class="border-b border-amber-200 bg-amber-50 px-5 py-3">
                        <h2 class="text-sm font-semibold text-amber-900">Demandes d'inscription à valider ({{ $demandes->count() }})</h2>
                        <p class="text-xs text-amber-800">Ces conducteurs ne peuvent pas se connecter tant que vous ne les avez pas approuvés.</p>
                    </div>
                    @foreach ($demandes as $d)
                        <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 last:border-0 sm:flex-row sm:items-center">
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-slate-900">{{ $d->name }}</p>
                                <p class="text-xs text-slate-500">{{ $d->email }}@if ($d->telephone) · {{ $d->telephone }}@endif · demandé {{ $d->created_at->diffForHumans() }}</p>
                            </div>
                            <div class="flex gap-2">
                                <form method="POST" action="{{ route('admin.inscriptions.approuver', $d) }}">
                                    @csrf @method('PATCH')
                                    <x-parc.btn type="submit" variant="success"><x-parc.icon name="check" class="h-4 w-4" /> Approuver</x-parc.btn>
                                </form>
                                <form method="POST" action="{{ route('admin.inscriptions.refuser', $d) }}" onsubmit="return confirm('Refuser la demande de {{ e($d->name) }} ?')">
                                    @csrf @method('DELETE')
                                    <x-parc.btn type="submit" variant="secondary"><x-parc.icon name="x" class="h-4 w-4" /> Refuser</x-parc.btn>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
            <div class="inline-flex rounded-lg bg-slate-200/70 p-1 text-sm font-medium" role="tablist">
                <a href="{{ route('notifications.index') }}" class="rounded-md px-3 py-1.5 {{ $filtre === 'toutes' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600' }}">Toutes</a>
                <a href="{{ route('notifications.index', ['filtre' => 'non_lues']) }}" class="rounded-md px-3 py-1.5 {{ $filtre === 'non_lues' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600' }}">Non lues</a>
            </div>

            <div class="card overflow-hidden">
                @forelse ($notifications as $n)
                    <div class="flex items-start gap-3 border-b border-slate-100 px-5 py-4 last:border-0 {{ $n->est_lue ? '' : 'bg-brand-50/50' }}">
                        <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $n->est_lue ? 'bg-slate-200' : 'bg-brand-500' }}" aria-hidden="true"></span>
                        <a href="{{ route('notifications.lire', $n) }}" class="min-w-0 flex-1">
                            <span class="block text-sm {{ $n->est_lue ? 'text-slate-600' : 'font-medium text-slate-900' }}">{{ $n->message }}</span>
                            <span class="mt-0.5 block text-xs text-slate-400">{{ $n->date_creation->diffForHumans() }}</span>
                        </a>
                        <x-parc.confirm-delete :action="route('notifications.destroy', $n)" message="Supprimer cette notification ?" label="Supprimer" class="!text-xs !text-slate-400" />
                    </div>
                @empty
                    <x-parc.empty :title="$filtre === 'non_lues' ? 'Aucune notification non lue' : 'Aucune notification'" text="Les rappels d'entretien et les changements de statut s'afficheront ici." />
                @endforelse
                @if ($notifications->hasPages())
                    <div class="border-t border-slate-200 px-4 py-3">{{ $notifications->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
