<x-guest-layout title="Accès interdit">
    <p class="font-display text-6xl font-semibold tracking-tight text-brand-700">403</p>
    <h1 class="mt-3 font-display text-2xl font-semibold text-slate-900">Accès interdit</h1>
    <p class="mt-2 text-sm text-slate-600">Vous n'avez pas les droits pour consulter cette page.</p>
    <a href="{{ url('/') }}" class="mt-6 inline-flex items-center gap-1.5 text-sm font-semibold text-brand-700 hover:text-brand-900"><x-parc.icon name="arrow-left" class="h-4 w-4" /> Retour à l'accueil</a>
</x-guest-layout>
