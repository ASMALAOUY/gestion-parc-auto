<header>
    <h2 id="mdp" class="card-title">Mot de passe</h2>
    <p class="mt-1 text-sm text-slate-500">Utilisez un mot de passe long et unique (au moins 8 caractères).</p>
</header>

<form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-5">
    @csrf
    @method('put')

    @php($erreurs = $errors->updatePassword)

    @foreach ([
        ['current_password', 'Mot de passe actuel', 'current-password'],
        ['password', 'Nouveau mot de passe', 'new-password'],
        ['password_confirmation', 'Confirmer le nouveau mot de passe', 'new-password'],
    ] as [$champ, $libelle, $auto])
        <div>
            <label for="maj_{{ $champ }}" class="block text-sm font-medium text-slate-700">{{ $libelle }}</label>
            <input id="maj_{{ $champ }}" name="{{ $champ }}" type="password" autocomplete="{{ $auto }}"
                   class="field mt-1 {{ $erreurs->has($champ) ? 'border-rose-400' : '' }}">
            <x-input-error :messages="$erreurs->get($champ)" class="mt-1" />
        </div>
    @endforeach

    <div class="flex items-center gap-4">
        <x-primary-button>Changer le mot de passe</x-primary-button>

        @if (session('status') === 'password-updated')
            <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)" class="flex items-center gap-1.5 text-sm text-emerald-700" role="status">
                <x-parc.icon name="check-circle" class="h-4 w-4" /> Mot de passe modifié.
            </p>
        @endif
    </div>
</form>
