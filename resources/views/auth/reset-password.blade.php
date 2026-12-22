<x-guest-layout title="Nouveau mot de passe">
    <h1 class="font-display text-3xl font-semibold tracking-tight text-slate-900">Nouveau mot de passe</h1>
    <p class="mt-2 text-sm text-slate-600">Choisissez un mot de passe d'au moins 8 caractères.</p>

    <form method="POST" action="{{ route('password.store') }}" class="mt-6 space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <x-parc.input name="email" label="Adresse e-mail" type="email" :value="$request->email" required autofocus autocomplete="username" class="py-2.5" />
        <x-parc.input name="password" label="Nouveau mot de passe" type="password" required autocomplete="new-password" class="py-2.5" />
        <x-parc.input name="password_confirmation" label="Confirmer le mot de passe" type="password" required autocomplete="new-password" class="py-2.5" />

        <button type="submit" class="flex w-full items-center justify-center rounded-lg bg-brand-700 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-brand-800">
            Enregistrer le mot de passe
        </button>
    </form>
</x-guest-layout>
