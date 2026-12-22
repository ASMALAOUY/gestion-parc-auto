@php
    $utilisateur = auth()->user();
    $estAdmin = $utilisateur->isAdmin();
    $route = fn (string ...$motifs) => request()->routeIs(...$motifs);
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#0b1d3a">

        <title>{{ isset($title) ? $title.' · ' : '' }}{{ config('app.name') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=bricolage-grotesque:500,600,700|public-sans:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-full" x-data="{ menu: false }" @keydown.escape.window="menu = false">

        {{-- ============ Menu latéral ============ --}}
        <div x-cloak x-show="menu" x-transition.opacity class="fixed inset-0 z-40 bg-brand-950/60 lg:hidden" @click="menu = false" aria-hidden="true"></div>

        <aside id="menu-principal"
               class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col bg-brand-950 transition-transform duration-200 lg:translate-x-0"
               :class="{ 'translate-x-0': menu }"
               aria-label="Navigation principale">
            <div class="flex h-16 shrink-0 items-center justify-between px-5">
                <a href="{{ route('dashboard') }}" class="rounded-md" aria-label="Accueil"><x-parc.logo /></a>
                <button type="button" class="rounded-md p-1.5 text-brand-300 hover:bg-white/10 hover:text-white lg:hidden" @click="menu = false" aria-label="Fermer le menu">
                    <x-parc.icon name="x" />
                </button>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto px-3 pb-4 pt-2">
                @if ($estAdmin)
                    <x-parc.nav-item :href="route('admin.dashboard')" icon="chart" :active="$route('admin.dashboard')">Tableau de bord</x-parc.nav-item>

                    <p class="px-3 pb-1 pt-5 text-xs font-medium text-brand-400">Parc</p>
                    <x-parc.nav-item :href="route('admin.vehicules.index')" icon="car" :active="$route('admin.vehicules.*')">Véhicules</x-parc.nav-item>
                    <x-parc.nav-item :href="route('admin.conducteurs.index')" icon="users" :active="$route('admin.conducteurs.*')">Conducteurs</x-parc.nav-item>
                    <x-parc.nav-item :href="route('admin.affectations.index')" icon="exchange" :active="$route('admin.affectations.*')">Affectations</x-parc.nav-item>

                    <p class="px-3 pb-1 pt-5 text-xs font-medium text-brand-400">Suivi technique</p>
                    <x-parc.nav-item :href="route('admin.maintenances.index')" icon="wrench" :active="$route('admin.maintenances.*')" :badge="$maintenancesEnRetard" tone="amber">Maintenances</x-parc.nav-item>
                    <x-parc.nav-item :href="route('admin.signalements.index')" icon="alert" :active="$route('admin.signalements.*')" :badge="$signalementsEnAttente">Signalements</x-parc.nav-item>
                @else
                    <x-parc.nav-item :href="route('conducteur.dashboard')" icon="home" :active="$route('conducteur.dashboard')">Accueil</x-parc.nav-item>
                    <x-parc.nav-item :href="route('conducteur.vehicule')" icon="car" :active="$route('conducteur.vehicule')">Mon véhicule</x-parc.nav-item>
                    <x-parc.nav-item :href="route('conducteur.signalements.index')" icon="alert" :active="$route('conducteur.signalements.*')">Mes signalements</x-parc.nav-item>
                    <x-parc.nav-item :href="route('conducteur.maintenances')" icon="wrench" :active="$route('conducteur.maintenances')">Maintenances</x-parc.nav-item>
                @endif

                <p class="px-3 pb-1 pt-5 text-xs font-medium text-brand-400">Mon compte</p>
                <x-parc.nav-item :href="route('notifications.index')" icon="bell" :active="$route('notifications.*')" :badge="$notificationsNonLues">Notifications</x-parc.nav-item>
                <x-parc.nav-item :href="route('profile.edit')" icon="user" :active="$route('profile.*')">Mon profil</x-parc.nav-item>
            </nav>

            <div class="border-t border-white/10 p-3">
                <div class="flex items-center gap-3 rounded-lg px-2 py-2">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-700 text-sm font-semibold text-white ring-1 ring-white/20" aria-hidden="true">{{ $utilisateur->initiales() }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-medium text-white">{{ $utilisateur->name }}</p>
                        <p class="truncate text-xs text-brand-300">{{ $estAdmin ? 'Responsable du parc' : 'Conducteur' }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-md p-2 text-brand-300 hover:bg-white/10 hover:text-white" title="Se déconnecter" aria-label="Se déconnecter">
                            <x-parc.icon name="logout" class="h-[18px] w-[18px]" />
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- ============ Zone principale ============ --}}
        <div class="lg:pl-64">
            {{-- Barre supérieure : menu (mobile) + notifications --}}
            <div class="sticky top-0 z-30 flex h-14 items-center gap-3 border-b border-slate-200 bg-white/90 px-4 backdrop-blur sm:px-6 lg:px-8">
                <button type="button" class="-ml-1 rounded-md p-2 text-slate-600 hover:bg-slate-100 lg:hidden" @click="menu = true" aria-controls="menu-principal" aria-label="Ouvrir le menu">
                    <x-parc.icon name="menu" />
                </button>
                <a href="{{ route('dashboard') }}" class="lg:hidden"><x-parc.logo :dark="false" class="[&>span:first-child]:h-8 [&>span:first-child]:w-8" /></a>

                <div class="ml-auto flex items-center gap-1" x-data="{ ouvert: false }" @click.outside="ouvert = false" @keydown.escape="ouvert = false">
                    <div class="relative">
                        <button type="button" @click="ouvert = !ouvert" :aria-expanded="ouvert"
                                class="relative rounded-full p-2 text-slate-600 hover:bg-slate-100" aria-label="Notifications ({{ $notificationsNonLues }} non lue(s))">
                            <x-parc.icon name="bell" />
                            @if ($notificationsNonLues > 0)
                                <span class="absolute right-1 top-1 flex h-4 min-w-[1rem] items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-semibold leading-none tabular-nums text-white ring-2 ring-white">{{ $notificationsNonLues > 9 ? '9+' : $notificationsNonLues }}</span>
                            @endif
                        </button>

                        <div x-cloak x-show="ouvert" x-transition.origin.top.right
                             class="absolute right-0 mt-2 w-80 max-w-[calc(100vw-2rem)] overflow-hidden rounded-xl bg-white shadow-xl ring-1 ring-slate-200">
                            <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                                <p class="text-sm font-semibold text-slate-900">Notifications</p>
                                @if ($notificationsNonLues > 0)
                                    <form method="POST" action="{{ route('notifications.tout-lire') }}">
                                        @csrf
                                        <button class="text-xs font-medium text-brand-700 hover:text-brand-900">Tout marquer comme lu</button>
                                    </form>
                                @endif
                            </div>
                            <ul class="max-h-80 divide-y divide-slate-100 overflow-y-auto">
                                @forelse ($notificationsRecentes as $n)
                                    <li>
                                        <a href="{{ route('notifications.lire', $n) }}" class="flex gap-3 px-4 py-3 hover:bg-slate-50">
                                            <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $n->est_lue ? 'bg-slate-200' : 'bg-brand-500' }}" aria-hidden="true"></span>
                                            <span class="min-w-0">
                                                <span class="block text-sm {{ $n->est_lue ? 'text-slate-600' : 'font-medium text-slate-900' }}">{{ $n->message }}</span>
                                                <span class="mt-0.5 block text-xs text-slate-400">{{ $n->date_creation->diffForHumans() }}</span>
                                            </span>
                                        </a>
                                    </li>
                                @empty
                                    <li class="px-4 py-8 text-center text-sm text-slate-500">Aucune notification pour le moment.</li>
                                @endforelse
                            </ul>
                            <a href="{{ route('notifications.index') }}" class="block border-t border-slate-100 px-4 py-2.5 text-center text-sm font-medium text-brand-700 hover:bg-slate-50">Voir toutes les notifications</a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- En-tête de page --}}
            @isset($header)
                <header class="border-b border-slate-200 bg-white">
                    <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="{{ $estAdmin ? '' : 'pb-20 lg:pb-0' }}">
                {{ $slot }}
            </main>
        </div>

        {{-- Barre d'onglets mobile du conducteur --}}
        @unless ($estAdmin)
            <nav class="fixed inset-x-0 bottom-0 z-30 grid grid-cols-4 border-t border-slate-200 bg-white/95 pb-[env(safe-area-inset-bottom)] backdrop-blur lg:hidden" aria-label="Navigation rapide">
                @foreach ([
                    ['conducteur.dashboard', 'home', 'Accueil', 'conducteur.dashboard'],
                    ['conducteur.vehicule', 'car', 'Véhicule', 'conducteur.vehicule'],
                    ['conducteur.signalements.index', 'alert', 'Signaler', 'conducteur.signalements.*'],
                    ['conducteur.maintenances', 'wrench', 'Entretien', 'conducteur.maintenances'],
                ] as [$cible, $icone, $libelle, $motif])
                    <a href="{{ route($cible) }}" @if ($route($motif)) aria-current="page" @endif
                       class="flex flex-col items-center gap-0.5 py-2 text-[11px] font-medium {{ $route($motif) ? 'text-brand-700' : 'text-slate-500' }}">
                        <x-parc.icon :name="$icone" class="h-5 w-5" />
                        {{ $libelle }}
                    </a>
                @endforeach
            </nav>
        @endunless
    </body>
</html>
