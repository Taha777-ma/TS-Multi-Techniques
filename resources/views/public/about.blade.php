@extends('public.layout')

@push('head')
    <link rel="preload" as="image" href="{{ asset('images/equipe.webp') }}">
@endpush

@section('content')

@php
    $stats = [
        ['value' => '5+', 'label' => "Ans d'expérience", 'text' => 'Une présence terrain solide à Marrakech et au Maroc.'],
        ['value' => '50+', 'label' => 'Projets livrés', 'text' => 'Villas, rénovations, bâtiments et travaux techniques.'],
        ['value' => '100%', 'label' => 'Délais maîtrisés', 'text' => 'Planning, coordination et suivi régulier des équipes.'],
        ['value' => '100%', 'label' => 'Suivi chantier', 'text' => 'Un accompagnement clair de la première visite à la livraison.'],
    ];

    $processSteps = [
        ['num' => '01', 'title' => 'ANALYSE DE VOTRE PROJET', 'text' => 'Terrain, plans, contraintes techniques, budget et priorités : nous étudions chaque élément avec minutie pour poser des fondations solides, au sens propre comme au figuré.'],
        ['num' => '02', 'title' => 'PLANIFICATION MÉTICULEUSE', 'text' => 'Calendrier, lots, matériaux, équipes : tout est orchestré en amont, pour que votre chantier démarre sur des bases maîtrisées et avance sans à-coups.'],
        ['num' => '03', 'title' => 'EXÉCUTION EXCELLENCE', 'text' => "Gros œuvre, second œuvre, lots techniques et finitions : nos équipes qualifiées œuvrent avec soin, dans le respect des règles de l'art."],
        ['num' => '04', 'title' => 'CONTRÔLE & REMISE DES CLÉS', 'text' => 'Chaque étape est inspectée avec exigence, afin de vous livrer un ouvrage impeccable, conforme à vos attentes et prêt à être habité.'],
    ];

    $values = [
        ['title' => 'Qualité d’exécution', 'text' => "Des matériaux soigneusement sélectionnés, des équipes qualifiées et une attention constante portée aux moindres détails."],
        ['title' => 'Transparence', 'text' => "Des échanges clairs, un suivi régulier et des décisions toujours expliquées, à chaque phase de votre chantier."],
        ['title' => 'Sécurité', 'text' => "Une organisation pensée pour protéger nos équipes, votre chantier et l'excellence de l'ouvrage final."],
    ];
@endphp

<section class="pt-28 sm:pt-36 pb-16 sm:pb-24 bg-[#F8F6F0] overflow-hidden">
    <div class="max-w-[88rem] mx-auto px-4 sm:px-6">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center mb-16 sm:mb-20">
            <div class="lg:col-span-6">
                <div class="flex items-center gap-3 mb-4">
                    <span class="w-10 h-px bg-[#D15031]" aria-hidden="true"></span>
                    <p class="font-jost text-xs uppercase tracking-[0.2em] text-[#D15031] font-bold">À propos</p>
                </div>
                <h1 class="font-cinzel text-3xl sm:text-5xl lg:text-6xl font-semibold text-[#212B52] leading-tight uppercase tracking-tight mb-6">
                    L'art de bâtir, la rigueur en héritage
                </h1>
                <p class="font-jost text-base sm:text-lg text-[#212B52]/68 leading-relaxed max-w-2xl">
                    TS Multi-Techniques conçoit et édifie à Marrakech des villas et des bâtiments où l'élégance rencontre la solidité. Particuliers, promoteurs ou investisseurs : nous vous accompagnons de la première esquisse à la remise des clés, avec la précision d'un artisan et la rigueur d'un maître d'œuvre.
                </p>
                <div class="flex flex-col sm:flex-row gap-3 mt-8">
                    <a href="{{ route('contact') }}" class="btn-primary">
                        Demander un devis
                    </a>
                    <a href="{{ route('projects.index') }}" class="btn-secondary">
                        Voir nos projets
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="relative">
                    <div class="about-social-image relative w-fit max-w-full mx-auto rounded-[1.65rem] overflow-hidden shadow-[0_24px_60px_rgba(33,43,82,0.16)] border border-white/70 bg-[#ECE9E3]">
                        <img src="{{ asset('images/equipe.webp') }}"
                             alt="Équipe TS Multi-Techniques sur un chantier"
                             loading="lazy"
                             decoding="async"
                             class="about-social-image__photo block max-w-full h-auto max-h-[34rem] object-contain object-center">
                        <div class="about-social-image__overlay" aria-hidden="true"></div>
                        <div class="about-social-image__links">
                            <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer"
                               class="about-social-image__link"
                               aria-label="Instagram TS Multi-Techniques">
                                <i class="fa-brands fa-instagram" aria-hidden="true"></i>
                            </a>
                            <a href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer"
                               class="about-social-image__link"
                               aria-label="LinkedIn TS Multi-Techniques">
                                <i class="fa-brands fa-linkedin-in" aria-hidden="true"></i>
                            </a>
                            <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer"
                               class="about-social-image__link"
                               aria-label="Facebook TS Multi-Techniques">
                                <i class="fa-brands fa-facebook-f" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5 mb-16 sm:mb-20">
            @foreach($stats as $stat)
            <article class="bg-white p-7 sm:p-8 rounded-[1.35rem] border border-[#212B52]/6 shadow-[0_12px_34px_rgba(33,43,82,0.06)]">
                <p class="font-cinzel text-4xl sm:text-5xl font-semibold text-[#212B52] leading-none mb-3">{{ $stat['value'] }}</p>
                <h2 class="font-jost text-sm font-bold text-[#D15031] uppercase tracking-[0.13em] mb-3">{{ $stat['label'] }}</h2>
                <p class="font-jost text-sm text-[#212B52]/60 leading-relaxed">{{ $stat['text'] }}</p>
            </article>
            @endforeach
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start mb-16 sm:mb-20">
            <div class="lg:col-span-5">
                <div class="lg:sticky lg:top-28">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-10 h-px bg-[#D15031]" aria-hidden="true"></span>
                        <p class="font-jost text-xs uppercase tracking-[0.2em] text-[#D15031] font-bold">Notre métier</p>
                    </div>
                    <h2 class="font-cinzel text-3xl sm:text-4xl font-semibold text-[#212B52] leading-tight uppercase tracking-tight mb-6">
                        L'exigence du détail, la maîtrise de l'ensemble
                    </h2>
                    <div class="font-jost text-sm sm:text-base text-[#212B52]/68 leading-8 space-y-4">
                        <p>
                            Construire ne se résume pas à élever des murs. Nous dirigeons chaque corps de métier avec précision, anticipons les aléas avant qu'ils ne surviennent et contrôlons chaque étape, afin que chaque décision technique serve la solidité, le confort et la valeur de votre bien.
                        </p>
                        <p>
                            De l'installation du chantier aux dernières finitions, TS Multi-Techniques suit une méthode rigoureuse : écouter, planifier, exécuter avec soin, puis livrer un ouvrage à la hauteur de vos ambitions.
                        </p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    @foreach($processSteps as $step)
                    <article class="bg-white rounded-[1.35rem] p-7 border border-[#212B52]/6 shadow-[0_12px_34px_rgba(33,43,82,0.05)]">
                        <p class="font-cinzel text-4xl font-semibold text-[#212B52]/12 mb-5">{{ $step['num'] }}</p>
                        <h3 class="font-cinzel text-lg font-semibold text-[#212B52] uppercase tracking-wide mb-3">{{ $step['title'] }}</h3>
                        <p class="font-jost text-sm text-[#212B52]/62 leading-relaxed">{{ $step['text'] }}</p>
                    </article>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="relative overflow-hidden rounded-[1.65rem] bg-[#101B3D] text-white p-7 sm:p-10 lg:p-12 mb-16 sm:mb-20">
            <div class="absolute inset-y-0 right-0 w-1/2 border-l border-white/5 opacity-50" aria-hidden="true"></div>
            <div class="relative grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-5">
                    <p class="font-jost text-xs uppercase tracking-[0.2em] text-[#D15031] font-bold mb-4">NOTRE ENGAGEMENT SUR CHANTIER</p>
                    <h2 class="font-cinzel text-2xl sm:text-3xl font-semibold uppercase tracking-wide leading-tight">
                       La clarté pour méthode, la fiabilité pour signature
                    </h2>
                </div>
                <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-5">
                    @foreach($values as $value)
                    <article class="border-t border-white/14 pt-5">
                        <h3 class="font-jost text-sm font-bold uppercase tracking-[0.12em] text-white mb-3">{{ $value['title'] }}</h3>
                        <p class="font-jost text-sm text-white/68 leading-relaxed">{{ $value['text'] }}</p>
                    </article>
                    @endforeach
                </div>
            </div>
        </div>

        @if($team->count() > 0)
        <div>
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-5 mb-10">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-10 h-px bg-[#D15031]" aria-hidden="true"></span>
                        <p class="font-jost text-xs uppercase tracking-[0.2em] text-[#D15031] font-bold">Notre équipe</p>
                    </div>
                    <h2 class="font-cinzel text-3xl sm:text-4xl font-semibold text-[#212B52] uppercase tracking-tight">
                        Les experts derrière vos projets
                    </h2>
                </div>
                <p class="font-jost text-sm text-[#212B52]/58 leading-relaxed max-w-md">
                    Une équipe terrain mobilisée autour de la qualité, de la coordination et du respect des délais.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                @foreach($team as $member)
                <article class="bg-white rounded-[1.35rem] overflow-hidden border border-[#212B52]/6 shadow-[0_12px_34px_rgba(33,43,82,0.06)]">
                    <div class="aspect-[4/4.5] bg-[#212B52]/5 overflow-hidden">
                        @if($member->photo)
                            <img src="{{ Storage::url($member->photo) }}"
                                 alt="{{ $member->name }}"
                                 loading="lazy"
                                 decoding="async"
                                 class="w-full h-full object-cover object-top">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <span class="font-cinzel text-6xl font-semibold text-[#212B52]/18">{{ strtoupper(substr($member->name, 0, 1)) }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="p-6">
                        <h3 class="font-cinzel text-lg font-semibold text-[#212B52]">{{ $member->name }}</h3>
                        <p class="font-jost text-sm text-[#D15031] font-semibold mt-1">{{ $member->role }}</p>
                        @if($member->bio)
                            <p class="font-jost text-sm text-[#212B52]/58 leading-relaxed mt-4">{{ Str::limit($member->bio, 130) }}</p>
                        @endif
                    </div>
                </article>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</section>

<style>
    .about-social-image__photo {
        transition: filter 0.45s ease, transform 0.45s ease;
    }

    .about-social-image__overlay {
        position: absolute;
        inset: 0;
        background: rgba(33, 43, 82, 0);
        transition: background-color 0.45s ease;
        pointer-events: none;
    }

    .about-social-image__links {
        position: absolute;
        inset: 0;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.85rem;
        opacity: 0;
        transform: translateY(0.75rem);
        transition: opacity 0.45s ease, transform 0.45s ease;
    }

    .about-social-image__link {
        width: 2.75rem;
        height: 2.75rem;
        border-radius: 9999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.94);
        color: #212B52;
        box-shadow: 0 12px 28px rgba(33, 43, 82, 0.16);
        transition: background-color 0.3s ease, color 0.3s ease, transform 0.3s ease;
    }

    .about-social-image__link:hover,
    .about-social-image__link:focus-visible {
        background: #D15031;
        color: #fff;
        transform: translateY(-2px);
    }

    .about-social-image:hover .about-social-image__photo,
    .about-social-image:focus-within .about-social-image__photo {
        filter: blur(4px);
        transform: scale(1.02);
    }

    .about-social-image:hover .about-social-image__overlay,
    .about-social-image:focus-within .about-social-image__overlay {
        background: rgba(33, 43, 82, 0.38);
    }

    .about-social-image:hover .about-social-image__links,
    .about-social-image:focus-within .about-social-image__links {
        opacity: 1;
        transform: translateY(0);
    }
</style>

@endsection
