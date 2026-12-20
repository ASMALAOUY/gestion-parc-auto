<x-guest-layout title="Mot de passe oublié">
    <h1 class="font-display text-3xl font-semibold tracking-tight text-slate-900">Mot de passe oublié</h1>
    <p class="mt-2 text-sm text-slate-600">Indiquez votre adresse e-mail : nous vous envoyons un lien pour choisir un nouveau mot de passe.</p>

    <x-auth-session-status class="mt-6" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5">
        @csrf
        <x-parc.input name="email" label="Adresse e-mail" type="email" required autofocus class="py-2.5" />

        <button type="submit" class="flex w-full items-center justify-center rounded-lg bg-brand-700 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-brand-800">
            Envoyer le lien
        </button>
    </form>

    <a href="{{ route('login') }}" class="mt-6 inline-flex items-center gap-1.5 text-sm font-medium text-brand-700 hover:text-brand-900">
        <x-parc.icon name="arrow-left" class="h-4 w-4" /> Retour à la connexion
    </a>
</x-guest-layout>
