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
    <body class="min-h-full bg-white">
        <div class="grid min-h-screen lg:grid-cols-[minmax(0,1.1fr)_minmax(0,1fr)]">

            {{-- ============ Panneau de marque ============ --}}
            <section class="relative hidden overflow-hidden bg-brand-950 lg:block" aria-label="Présentation">
                {{-- La route : trois voies vues du dessus, un véhicule par état du parc. --}}
                <svg class="absolute inset-y-0 right-0 h-full w-[40%] text-white" viewBox="0 0 520 900" preserveAspectRatio="xMaxYMid slice" aria-hidden="true" focusable="false">
                    <defs>
                        <symbol id="voiture" viewBox="0 0 60 120">
                            <rect x="0" y="38" width="6" height="9" rx="2" fill="currentColor" opacity=".85"/>
                            <rect x="54" y="38" width="6" height="9" rx="2" fill="currentColor" opacity=".85"/>
                            <rect x="5" y="2" width="50" height="116" rx="17" fill="currentColor"/>
                            <path d="M13 38q17-9 34 0l-3 17q-14-5-28 0z" fill="#0b1d3a" opacity=".78"/>
                            <rect x="14" y="58" width="32" height="26" rx="6" fill="#000" opacity=".13"/>
                            <path d="M15 92q15 6 30 0l-2 10q-13 4-26 0z" fill="#0b1d3a" opacity=".62"/>
                            <circle cx="15" cy="9" r="3" fill="#fff" opacity=".95"/>
                            <circle cx="45" cy="9" r="3" fill="#fff" opacity=".95"/>
                            <rect x="11" y="111" width="10" height="3" rx="1.5" fill="#fecaca"/>
                            <rect x="39" y="111" width="10" height="3" rx="1.5" fill="#fecaca"/>
                        </symbol>
                    </defs>

                    <rect x="40" y="-20" width="440" height="960" fill="#10264a"/>
                    <rect x="40" y="-20" width="6" height="960" fill="#fbbf24" opacity=".85"/>
                    <rect x="474" y="-20" width="6" height="960" fill="#fbbf24" opacity=".85"/>
                    <line x1="186" y1="-20" x2="186" y2="940" stroke="#fff" stroke-opacity=".35" stroke-width="3" stroke-dasharray="26 26"/>
                    <line x1="334" y1="-20" x2="334" y2="940" stroke="#fff" stroke-opacity=".35" stroke-width="3" stroke-dasharray="26 26"/>

                    <use href="#voiture" x="83"  y="470" width="60" height="120" style="color:#34d399"/>
                    <use href="#voiture" x="231" y="250" width="60" height="120" style="color:#38bdf8"/>
                    <use href="#voiture" x="379" y="560" width="60" height="120" style="color:#fbbf24"/>
                    <use href="#voiture" x="231" y="720" width="60" height="120" style="color:#fb7185" transform="rotate(-8 261 780)"/>

                    {{-- Fondu : le texte reste lisible à gauche et en haut. --}}
                    <rect x="0" y="0" width="520" height="900" fill="url(#fondu)"/>
                    <defs>
                        <linearGradient id="fondu" x1="0" y1="0" x2="1" y2="0">
                            <stop offset="0" stop-color="#0b1d3a" stop-opacity=".9"/>
                            <stop offset=".35" stop-color="#0b1d3a" stop-opacity="0"/>
                            <stop offset="1" stop-color="#0b1d3a" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                </svg>

                <div class="relative flex h-full min-h-screen flex-col justify-between p-12 xl:p-16">
                    <a href="{{ url('/') }}" class="w-fit rounded-md"><x-parc.logo /></a>

                    <div class="max-w-[22rem] xl:max-w-sm">
                        <h2 class="font-display text-4xl font-semibold leading-[1.1] tracking-tight text-white xl:text-[2.6rem]">
                            Chaque véhicule, son conducteur, son entretien.
                        </h2>
                        <p class="mt-5 max-w-sm text-base leading-relaxed text-brand-200">
                            Suivez la disponibilité de votre flotte, planifiez les interventions et recevez les pannes signalées par vos conducteurs.
                        </p>

                        <ul class="mt-8 space-y-3 text-sm text-brand-100">
                            @foreach ([
                                ['bg-emerald-400', 'Disponible'],
                                ['bg-sky-400', 'Affecté à un conducteur'],
                                ['bg-amber-400', 'En maintenance'],
                                ['bg-rose-400', 'Hors service'],
                            ] as [$couleur, $libelle])
                                <li class="flex items-center gap-3">
                                    <span class="h-2.5 w-2.5 rounded-full {{ $couleur }}" aria-hidden="true"></span>{{ $libelle }}
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <p class="text-xs text-brand-300">Faculté des Sciences Semlalia, Marrakech · Projet M1 ISI 2026-2027</p>
                </div>
            </section>

            {{-- ============ Formulaire ============ --}}
            <main class="flex flex-col justify-center px-6 py-10 sm:px-12">
                <div class="mx-auto w-full max-w-sm">
                    <a href="{{ url('/') }}" class="mb-10 inline-block rounded-md lg:hidden"><x-parc.logo :dark="false" /></a>
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
