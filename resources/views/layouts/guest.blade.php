<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'TS Multi-Techniques') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Jost:wght@400;500;600;700&display=swap" rel="stylesheet">
        <style>
            body, input, button, a, p, label { font-family: "Jost", sans-serif; }
            h1, h2, .font-cinzel { font-family: "Cinzel", serif; }
        </style>
    </head>
    <body class="antialiased bg-[#ECECEC] text-[#212B52]">
        <main class="min-h-screen flex items-center justify-center px-4 py-8 sm:px-6 lg:px-8">
            <section class="w-full max-w-5xl overflow-hidden rounded-[1.35rem] bg-white shadow-[0_28px_80px_rgba(33,43,82,0.16)]">
                <div class="grid min-h-[39rem] grid-cols-1 lg:grid-cols-[1.08fr_0.92fr]">
                    <aside class="relative hidden overflow-hidden bg-[#212B52] lg:block">
                        <img src="{{ asset('images/homepage-desktop.webp') }}"
                             alt="TS Multi-Techniques"
                             class="absolute inset-0 h-full w-full object-cover object-center transform scale-105 opacity-55 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-br from-[#101B3D]/80 via-[#212B52]/55 to-[#101B3D]/80"></div>

                        <div class="relative z-10 flex h-full flex-col justify-between p-10 xl:p-12 text-white">
                            <a href="{{ route('home') }}" class="inline-flex w-fit">
                                @include('public.partials.logo', ['class' => 'h-16 w-auto'])
                            </a>

                            <div class="max-w-md">
                                <h1 class="font-jost text-4xl font-bold leading-tight tracking-normal">
                                    Construire avec précision. Livrer avec exigence.
                                </h1>
                                <p class="mt-5 text-sm leading-relaxed text-white/72">
                                    Gérez vos projets, services, messages et contenus depuis un espace sécurisé conçu pour votre activité de construction.
                                </p>
                                <span class="mt-8 block h-1 w-10 rounded-full bg-[#D15031]"></span>
                            </div>
                        </div>
                    </aside>

                    <section class="relative flex min-h-[39rem] flex-col justify-center px-6 py-9 sm:px-10 lg:px-12">
                        <div class="mb-8 flex items-center justify-between lg:justify-end">
                            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.16em] text-[#212B52]/58 hover:text-[#D15031] transition-colors">
                                Retour au site
                            </a>
                        </div>

                        <div class="mx-auto w-full max-w-[22.5rem]">
                            {{ $slot }}
                        </div>
                    </section>
                </div>
            </section>
        </main>
    </body>
</html>
