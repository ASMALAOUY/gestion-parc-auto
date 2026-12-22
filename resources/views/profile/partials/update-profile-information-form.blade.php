<header>
    <h2 id="infos" class="card-title">Informations personnelles</h2>
    <p class="mt-1 text-sm text-slate-500">Ces informations sont visibles par le responsable du parc.</p>
</header>

<form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
    @csrf
    @method('patch')

    <x-parc.input name="name" label="Nom complet" :value="$user->name" required autocomplete="name" />
    <x-parc.input name="email" label="Adresse e-mail" type="email" :value="$user->email" required autocomplete="username" />
    <x-parc.input name="telephone" label="Téléphone" type="tel" :value="$user->telephone" autocomplete="tel" hint="Ex. 06 12 34 56 78" />

    <div class="flex items-center gap-4">
        <x-primary-button>Enregistrer</x-primary-button>

        @if (session('status') === 'profile-updated')
            <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)" class="flex items-center gap-1.5 text-sm text-emerald-700" role="status">
                <x-parc.icon name="check-circle" class="h-4 w-4" /> Modifications enregistrées.
            </p>
        @endif
    </div>
</form>
