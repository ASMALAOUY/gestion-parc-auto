@php
    // Comptes de démonstration : proposés uniquement en environnement local.
    $demo = app()->environment('local');
@endphp
<x-guest-layout title="Connexion">
    <div x-data="{ email: @js(old('email', '')), motDePasse: '', voir: false }">
        <h1 class="font-display text-3xl font-semibold tracking-tight text-slate-900">Connexion</h1>
        <p class="mt-2 text-sm text-slate-600">Accédez à votre espace de gestion du parc automobile.</p>

        <x-auth-session-status class="mt-6" :status="session('status')" />

        {{-- Erreur d'identifiants ou compte désactivé --}}
        @if ($errors->any())
            <div role="alert" class="mt-6 flex items-start gap-3 rounded-lg bg-rose-50 px-4 py-3 text-sm text-rose-900 ring-1 ring-inset ring-rose-600/20">
                <x-parc.icon name="alert" class="mt-0.5 h-5 w-5 shrink-0 text-rose-500" />
                <p>{{ $errors->first() }}</p>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5" novalidate>
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700">Adresse e-mail</label>
                <input id="email" name="email" type="email" x-model="email" required autofocus autocomplete="username"
                       placeholder="prenom.nom@entreprise.ma"
                       class="field mt-1.5 py-2.5 {{ $errors->has('email') ? 'border-rose-400' : '' }}"
                       @if ($errors->has('email')) aria-invalid="true" @endif>
            </div>

            <div>
                <div class="flex items-center justify-between">
                    <label for="password" class="block text-sm font-medium text-slate-700">Mot de passe</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm font-medium text-brand-700 hover:text-brand-900">Mot de passe oublié ?</a>
                    @endif
                </div>
                <div class="relative mt-1.5">
                    <input id="password" name="password" type="password" :type="voir ? 'text' : 'password'" x-model="motDePasse" required autocomplete="current-password"
                           class="field py-2.5 pr-11 {{ $errors->has('password') ? 'border-rose-400' : '' }}">
                    <button type="button" @click="voir = !voir" class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-slate-700"
                            :aria-label="voir ? 'Masquer le mot de passe' : 'Afficher le mot de passe'" :aria-pressed="voir">
                        <span x-show="!voir"><x-parc.icon name="eye" class="h-[18px] w-[18px]" /></span>
                        <span x-cloak x-show="voir"><x-parc.icon name="eye-off" class="h-[18px] w-[18px]" /></span>
                    </button>
                </div>
            </div>

            <label for="remember_me" class="flex items-center gap-2.5 text-sm text-slate-600">
                <input id="remember_me" type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-600">
                Rester connecté sur cet appareil
            </label>

            <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-lg bg-brand-700 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-800 focus-visible:outline-brand-700">
                Se connecter
            </button>
        </form>

      

        <p class="mt-8 text-xs leading-relaxed text-slate-500">
            Première visite ? <a href="{{ route('register') }}" class="font-medium text-brand-700 hover:text-brand-900">Demandez l'accès</a>.
            Le responsable du parc validera votre inscription.
        </p>
    </div>
</x-guest-layout>
