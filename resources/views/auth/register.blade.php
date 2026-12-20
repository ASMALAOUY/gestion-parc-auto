<x-guest-layout title="Demande d'accès">
    <h1 class="font-display text-3xl font-semibold tracking-tight text-slate-900">Demande d'accès</h1>
    <p class="mt-2 text-sm text-slate-600">Créez votre compte conducteur. Il sera activé après validation par le responsable du parc.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-5" novalidate>
        @csrf
        <x-parc.input name="name" label="Nom complet" required autofocus autocomplete="name" />
        <x-parc.input name="email" label="Adresse e-mail" type="email" required autocomplete="username" />
        <x-parc.input name="telephone" label="Téléphone" type="tel" placeholder="06 12 34 56 78" autocomplete="tel" />
        <x-parc.input name="password" label="Mot de passe" type="password" required hint="8 caractères minimum." autocomplete="new-password" />
        <x-parc.input name="password_confirmation" label="Confirmer le mot de passe" type="password" required autocomplete="new-password" />

        <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-lg bg-brand-700 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-800 focus-visible:outline-brand-700">
            Envoyer ma demande
        </button>
    </form>

    <p class="mt-8 text-sm text-slate-600">
        Vous avez déjà un compte ? <a href="{{ route('login') }}" class="font-medium text-brand-700 hover:text-brand-900">Se connecter</a>
    </p>
</x-guest-layout>
