<x-app-layout title="Mon profil">
    <x-slot name="header">
        <x-parc.page-header title="Mon profil" subtitle="Vos informations personnelles et la sécurité de votre compte." />
    </x-slot>

    <div class="py-8">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-3 lg:px-8">
            <div class="space-y-6 lg:col-span-2">
                <section class="card p-6 sm:p-8" aria-labelledby="infos">
                    @include('profile.partials.update-profile-information-form')
                </section>

                <section class="card p-6 sm:p-8" aria-labelledby="mdp">
                    @include('profile.partials.update-password-form')
                </section>
            </div>

            <aside class="lg:col-span-1">
                <div class="card p-6">
                    <div class="flex items-center gap-3">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-brand-100 text-base font-semibold text-brand-800" aria-hidden="true">{{ $user->initiales() }}</span>
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-slate-900">{{ $user->name }}</p>
                            <x-parc.badge :tone="$user->isAdmin() ? 'violet' : 'sky'">{{ $user->isAdmin() ? 'Responsable du parc' : 'Conducteur' }}</x-parc.badge>
                        </div>
                    </div>
                    <dl class="mt-5 divide-y divide-slate-100 text-sm">
                        <div class="flex justify-between gap-4 py-2.5"><dt class="text-slate-500">Compte créé le</dt><dd class="font-medium text-slate-900">{{ $user->created_at->format('d/m/Y') }}</dd></div>
                        <div class="flex justify-between gap-4 py-2.5"><dt class="text-slate-500">Statut</dt><dd class="font-medium text-emerald-700">Actif</dd></div>
                    </dl>
                    @unless ($user->isAdmin())
                        <p class="mt-4 rounded-lg bg-slate-50 p-3 text-xs leading-relaxed text-slate-600">Vous pouvez modifier votre nom, votre e-mail, votre téléphone et votre mot de passe. L'affectation de véhicule est gérée par le responsable du parc.</p>
                    @endunless
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
