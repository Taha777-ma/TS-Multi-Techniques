@extends('public.layout')

@push('head')
    <link rel="preload" as="image" href="{{ asset('images/homepage-mobile.webp') }}" type="image/webp" media="(max-width: 767px)" fetchpriority="high">
    <link rel="preload" as="image" href="{{ asset('images/homepage-desktop.webp') }}" type="image/webp" media="(min-width: 768px)" fetchpriority="high">
@endpush

@section('content')

{{-- HERO --}}
<section class="relative min-h-screen h-[100svh] flex flex-col justify-end overflow-hidden bg-[#212B52]">
    <picture class="absolute inset-0 block w-full h-full">
        <source media="(max-width: 767px)" type="image/webp" srcset="{{ asset('images/homepage-mobile.webp') }}">
        <source media="(max-width: 767px)" srcset="{{ asset('images/homepage-mobile.png') }}">
        <source type="image/webp" srcset="{{ asset('images/homepage-desktop.webp') }}">
        <img src="{{ asset('images/homepage-desktop.png') }}"
             width="1681" height="936"
             alt="TS Multi-Techniques — Villa avec piscine à Marrakech"
             fetchpriority="high"
             decoding="async"
             class="w-full h-full object-cover object-center">
    </picture>
    <div class="absolute inset-0 bg-gradient-to-t from-[#212B52]/90 via-[#212B52]/25 to-[#212B52]/35"></div>

    <div class="relative z-10 max-w-[88rem] mx-auto px-4 sm:px-6 w-full pb-16 sm:pb-24 text-center">
        <p class="font-jost text-xs sm:text-sm uppercase tracking-[0.25em] text-white/75 mb-5">
            L'excellence au cœur de vos projets
        </p>
        <h1 class="font-cinzel text-3xl sm:text-5xl lg:text-6xl font-semibold text-white leading-tight tracking-tight mb-6 lg:whitespace-nowrap">
            Construction de villas <em class="italic font-normal">à Marrakech</em>
        </h1>
        <p class="font-jost text-white/75 text-base sm:text-lg max-w-2xl mx-auto leading-relaxed">
            Maître d'œuvre de villas d'exception à Marrakech. Ts Multi-Technique allie rigueur technique, matériaux nobles et finition irréprochables.
        </p>
    </div>

    <div class="absolute bottom-8 right-8 text-white/50 animate-bounce">
        <i class="fa-solid fa-chevron-down text-sm"></i>
    </div>
</section>

{{-- SERVICES --}}
<section class="py-16 sm:py-24 bg-[#F9F7F0] overflow-hidden">
    <div class="max-w-[88rem] mx-auto px-4 sm:px-6 lg:pr-0">
        <div class="flex flex-col lg:flex-row lg:items-start gap-10 lg:gap-12 xl:gap-16">

            {{-- Titre à gauche --}}
            <div class="lg:w-[28%] xl:w-[26%] shrink-0 lg:pt-2 lg:pr-2">
                <h2 class="font-cinzel text-3xl sm:text-4xl lg:text-[2.75rem] font-semibold text-[#212B52] leading-[1.15] tracking-tight mb-4 sm:mb-5 uppercase">
                    Nos Services
                </h2>
                <p class="font-jost text-base sm:text-lg text-[#212B52]/75 leading-relaxed max-w-sm mb-6">
                    Chaque projet est une œuvre. TS Multi-Techniques orchestre chaque étape de sa réalisation : Gros Œuvre, Second Œuvre, étanchéité, coordination, design et conception, ainsi que le service après-vente.
                </p>
                <a href="{{ route('services.index') }}" class="btn-secondary">
                    Découvrir tous nos services
                </a>
            </div>

            {{-- Cartes + flèches à l'extérieur --}}
            <div
                class="flex-1 min-w-0 w-full"
                x-data="{
                    scroll(dir) {
                        const el = this.$refs.track;
                        if (!el) return;
                        const cards = Array.from(el.querySelectorAll('[data-service-card]'));
                        if (!cards.length) return;

                        const current = cards.reduce((closest, card, index) => {
                            const distance = Math.abs(card.offsetLeft - el.scrollLeft);
                            return distance < closest.distance ? { index, distance } : closest;
                        }, { index: 0, distance: Infinity }).index;

                        const next = Math.max(0, Math.min(cards.length - 1, current + dir));
                        el.scrollTo({ left: cards[next].offsetLeft, behavior: 'smooth' });
                    }
                }"
            >
                @if($services->isNotEmpty())
                <div class="flex items-center gap-3 sm:gap-4 lg:gap-5">
                    @if($services->count() > 1)
                    <button
                        type="button"
                        @click="scroll(-1)"
                        class="shrink-0 w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-[#D15031]/15 text-[#D15031] flex items-center justify-center transition-all duration-300 hover:bg-[#D15031] hover:text-white"
                        aria-label="Services précédents"
                    >
                        <i class="fa-solid fa-chevron-left text-sm"></i>
                    </button>
                    @endif

                    <div class="relative flex-1 min-w-0 services-fade-mask">
                        <div
                            x-ref="track"
                            class="flex gap-5 sm:gap-6 overflow-x-auto snap-x snap-mandatory scroll-smooth pb-1 pr-16 sm:pr-24 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
                        >
                        @foreach($services as $service)
                        <a
                            href="{{ route('services.show', $service->slug) }}"
                            data-service-card
                            class="group snap-start shrink-0 w-[min(72vw,18rem)] sm:w-[17rem] lg:w-[16rem] xl:w-[18rem]"
                        >
                            <div class="aspect-[3/4] rounded-[1.75rem] sm:rounded-[2rem] overflow-hidden bg-[#212B52]/5 mb-4 sm:mb-5">
                                @if($service->image)
                                    <img
                                        src="{{ Storage::url($service->image) }}"
                                        alt=""
                                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                        loading="lazy"
                                        decoding="async"
                                    >
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-[#212B52]/8">
                                        <i class="fa-solid {{ $service->icon ?? 'fa-toolbox' }} text-4xl text-[#D15031]/35"></i>
                                    </div>
                                @endif
                            </div>
                            <h3 class="font-cinzel text-base sm:text-lg font-semibold text-[#212B52] mb-1 uppercase tracking-wide group-hover:text-[#D15031] transition-colors duration-300">
                                {{ $service->title }}
                            </h3>
                            <p class="font-jost text-sm text-[#212B52]/65 leading-snug">
                                {{ Str::limit($service->description, 48) }}
                            </p>
                        </a>
                        @endforeach
                        </div>
                    </div>

                    @if($services->count() > 1)
                    <button
                        type="button"
                        @click="scroll(1)"
                        class="shrink-0 w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-[#D15031]/15 text-[#D15031] flex items-center justify-center transition-all duration-300 hover:bg-[#D15031] hover:text-white lg:mr-4"
                        aria-label="Services suivants"
                    >
                        <i class="fa-solid fa-chevron-right text-sm"></i>
                    </button>
                    @endif
                </div>
                @else
                <p class="font-jost text-[#212B52]/70">Aucun service publié pour le moment.</p>
                @endif
            </div>
        </div>
    </div>
</section>

<style>
    @media (min-width: 1024px) {
        .services-fade-mask {
            -webkit-mask-image: linear-gradient(to right, black 0%, black 85%, transparent 100%);
            mask-image: linear-gradient(to right, black 0%, black 85%, transparent 100%);
        }
    }
</style>

{{-- POURQUOI NOUS --}}
<section class="pb-16 sm:pb-24 bg-[#F9F7F0]">
    <div class="max-w-[88rem] mx-auto px-4 sm:px-6">
        <div class="max-w-4xl mx-auto text-center">
            <p class="font-jost text-xs sm:text-sm uppercase tracking-[0.2em] text-[#D15031] mb-4">
                 NOTRE SAVOIR-FAIRE
            </p>
            <h2 class="font-cinzel text-3xl sm:text-4xl lg:text-5xl font-semibold text-[#212B52] leading-tight tracking-tight mb-8">
                 Bâtir avec exigence, livrer avec excellence
            </h2>
            <div class="font-jost text-sm sm:text-lg leading-relaxed text-[#212B52]/65 space-y-5">
                <p>
                    Particuliers, entreprises ou professionnels : TS Multi-Techniques transforme vos ambitions en ouvrages solides et durables. Notre expertise couvre le gros œuvre, le second œuvre, la rénovation et les travaux techniques, pour un interlocuteur unique du début à la fin.
                </p>
                <p>
                    Notre promesse tient en quatre engagements : durabilité, qualité, ponctualité et un rapport qualité-prix irréprochable. Des matériaux performants, une équipe qualifiée et un suivi personnalisé nous permettent de concevoir des solutions sur mesure, conformes aux normes les plus exigeantes du bâtiment, sans jamais compromettre votre budget.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- STATS --}}
<section
    class="bg-[#F9F7F0] pb-16 sm:pb-24"
    x-data="{
        started: false,
        values: [0, 0, 0, 0],
        targets: [50, 5, 100, 100],
        init() {
            const io = new IntersectionObserver(([entry]) => {
                if (entry.isIntersecting && !this.started) {
                    this.started = true;
                    this.animate();
                    io.disconnect();
                }
            }, { threshold: 0.35 });
            io.observe(this.$el);
        },
        animate() {
            const duration = 1800;
            const start = performance.now();
            const step = (now) => {
                const p = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - p, 3);
                this.values = this.targets.map((t) => Math.round(t * eased));
                if (p < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        }
    }"
>
    <div class="max-w-[88rem] mx-auto px-4 sm:px-6">

        <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-14 px-4">
            <h2 class="font-cinzel text-3xl sm:text-4xl lg:text-5xl font-semibold text-[#212B52] leading-tight tracking-tight mb-4 uppercase">
                Un savoir-faire au service de vos projets de construction.
            </h2>
            <p class="font-jost text-sm sm:text-base leading-relaxed text-[#212B52]/75 max-w-2xl mx-auto">
                Depuis plusieurs années, TS Multi-Techniques construit et rénove des bâtiments d'exception à Marrakech et dans tout le Maroc.
            </p>
        </div>

        {{-- ONE CARD STATS CONTAINER (Bleu marque TS #212B52 uni, sans image de fond) --}}
        <div class="relative rounded-2xl sm:rounded-3xl lg:rounded-[2.25rem] bg-[#212B52] text-white shadow-[0_20px_50px_rgba(33,43,82,0.18)] p-7 sm:p-10 lg:p-12 xl:p-14">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 sm:gap-10 lg:gap-8 xl:gap-12">
                {{-- 50+ Projets réalisés --}}
                <div class="flex flex-col">
                    <p class="font-cinzel text-4xl sm:text-5xl lg:text-6xl font-bold text-white leading-none tabular-nums tracking-tight">
                        <span x-text="values[0]">0</span><span class="text-[#D15031]">+</span>
                    </p>
                    <div class="h-[1.5px] w-full bg-white/35 my-4 sm:my-5" aria-hidden="true"></div>
                    <h3 class="font-cinzel text-base sm:text-lg font-bold uppercase tracking-wider text-white mb-2">
                        Projets réalisés
                    </h3>
                    <p class="font-jost text-xs sm:text-sm text-white/75 leading-relaxed">
                        Chantiers livrés avec rigueur technique et savoir-faire d'excellence à Marrakech et dans tout le Maroc.
                    </p>
                </div>

                {{-- 5 Ans d'expérience --}}
                <div class="flex flex-col">
                    <p class="font-cinzel text-4xl sm:text-5xl lg:text-6xl font-bold text-white leading-none tabular-nums tracking-tight">
                        <span x-text="values[1]">0</span><span class="text-[#D15031]">+</span>
                    </p>
                    <div class="h-[1.5px] w-full bg-white/35 my-4 sm:my-5" aria-hidden="true"></div>
                    <h3 class="font-cinzel text-base sm:text-lg font-bold uppercase tracking-wider text-white mb-2">
                        Ans d'expérience
                    </h3>
                    <p class="font-jost text-xs sm:text-sm text-white/75 leading-relaxed">
                        Une présence terrain solide et une maîtrise éprouvée de l'ensemble des corps d'état du bâtiment.
                    </p>
                </div>

                {{-- 100% Livrés à temps --}}
                <div class="flex flex-col">
                    <p class="font-cinzel text-4xl sm:text-5xl lg:text-6xl font-bold text-white leading-none tabular-nums tracking-tight">
                        <span x-text="values[2]">0</span><span class="text-[#D15031]">%</span>
                    </p>
                    <div class="h-[1.5px] w-full bg-white/35 my-4 sm:my-5" aria-hidden="true"></div>
                    <h3 class="font-cinzel text-base sm:text-lg font-bold uppercase tracking-wider text-white mb-2">
                        Livrés à temps
                    </h3>
                    <p class="font-jost text-xs sm:text-sm text-white/75 leading-relaxed">
                        Planification minutieuse, coordination quotidienne des équipes et respect strict de vos délais.
                    </p>
                </div>

                {{-- 100% Clients satisfaits --}}
                <div class="flex flex-col">
                    <p class="font-cinzel text-4xl sm:text-5xl lg:text-6xl font-bold text-white leading-none tabular-nums tracking-tight">
                        <span x-text="values[3]">0</span><span class="text-[#D15031]">%</span>
                    </p>
                    <div class="h-[1.5px] w-full bg-white/35 my-4 sm:my-5" aria-hidden="true"></div>
                    <h3 class="font-cinzel text-base sm:text-lg font-bold uppercase tracking-wider text-white mb-2">
                        Clients satisfaits
                    </h3>
                    <p class="font-jost text-xs sm:text-sm text-white/75 leading-relaxed">
                        Un accompagnement clair de l'esquisse à la livraison, pour des ouvrages durables et impeccables.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- PROJETS — Gallery Coverflow --}}
<section class="pb-16 sm:pb-24 bg-[#F9F7F0]">
    <div class="max-w-[88rem] mx-auto px-4 sm:px-6">
        <div
            class="overflow-hidden"
            @if($featured_projects->isNotEmpty())
            x-data="{
                active: 0,
                count: {{ $featured_projects->count() }},
                prev() { this.active = (this.active - 1 + this.count) % this.count },
                next() { this.active = (this.active + 1) % this.count },
                go(i) { this.active = i },
                offset(i) {
                    let d = i - this.active;
                    const half = Math.floor(this.count / 2);
                    if (d > half) d -= this.count;
                    if (d < -half) d += this.count;
                    return d;
                },
                slideStyle(i) {
                    const d = this.offset(i);
                    const abs = Math.abs(d);
                    if (abs > 1) {
                        return 'opacity: 0; pointer-events: none; transform: translate(-50%, -50%) translateX(' + (d * 55) + '%) scale(0.6); z-index: 0;';
                    }
                    if (d === 0) {
                        return 'opacity: 1; transform: translate(-50%, -50%) scale(1); z-index: 30;';
                    }
                    const x = d * 58;
                    return 'opacity: 0.55; transform: translate(-50%, -50%) translateX(' + x + '%) scale(0.78); z-index: ' + (20 - abs) + ';';
                }
            }"
            @endif
        >
            <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-14 px-2">
                <h2 class="font-cinzel text-3xl sm:text-4xl lg:text-5xl font-semibold text-[#212B52] leading-tight tracking-tight mb-5">
                    Portfolio
                </h2>
                <p class="font-jost text-sm sm:text-base text-[#212B52]/75 leading-relaxed">
                    Découvrez nos réalisations à
                    <span class="text-[#D15031]">Marrakech</span>
                    et au Maroc — villas, immeubles et bâtiments commerciaux menés de la conception à la livraison.
                </p>
            </div>

            @if($featured_projects->isNotEmpty())
            <div class="relative max-w-4xl mx-auto">
                {{-- Flèche gauche --}}
                <button
                    type="button"
                    @click="prev()"
                    class="absolute left-0 sm:left-1 top-1/2 -translate-y-1/2 z-40 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white text-[#212B52] flex items-center justify-center shadow-lg transition-all duration-300 hover:bg-[#D15031] hover:text-white"
                    aria-label="Projet précédent"
                >
                    <i class="fa-solid fa-chevron-left text-sm"></i>
                </button>

                {{-- Track coverflow paysage --}}
                <div class="relative h-[13rem] sm:h-[18rem] lg:h-[21rem] flex items-center justify-center px-12 sm:px-14">
                    @foreach($featured_projects as $index => $project)
                    <a
                        href="{{ route('projects.show', $project->slug) }}"
                        class="absolute left-1/2 top-1/2 w-[76%] sm:w-[56%] lg:w-[48%] max-w-lg aspect-[16/10] rounded-lg sm:rounded-xl overflow-hidden shadow-xl transition-all duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] will-change-transform"
                        :style="slideStyle({{ $index }})"
                        @click="if (offset({{ $index }}) !== 0) { $event.preventDefault(); go({{ $index }}) }"
                    >
                        @if($project->cover_url)
                            <img
                                src="{{ $project->cover_url }}"
                                alt=""
                                class="absolute inset-0 w-full h-full object-cover"
                                loading="lazy"
                                decoding="async"
                            >
                        @else
                            <div class="absolute inset-0 bg-[#212B52]/10 flex items-center justify-center">
                                <i class="fa-solid fa-building text-3xl text-[#212B52]/25"></i>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-transparent to-black/30"></div>
                        <div class="absolute inset-x-0 top-0 p-3 sm:p-4 text-center">
                            <h3 class="font-cinzel text-sm sm:text-base lg:text-lg font-semibold text-white leading-tight">
                                {{ $project->title }}
                            </h3>
                            @if($project->location)
                            <p class="font-jost text-[11px] sm:text-xs text-white/70 mt-1">
                                {{ $project->location }}
                            </p>
                            @endif
                        </div>
                    </a>
                    @endforeach
                </div>

                {{-- Flèche droite --}}
                <button
                    type="button"
                    @click="next()"
                    class="absolute right-0 sm:right-1 top-1/2 -translate-y-1/2 z-40 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white text-[#212B52] flex items-center justify-center shadow-lg transition-all duration-300 hover:bg-[#D15031] hover:text-white"
                    aria-label="Projet suivant"
                >
                    <i class="fa-solid fa-chevron-right text-sm"></i>
                </button>
            </div>

            {{-- Dots --}}
            <div class="flex items-center justify-center gap-2 mt-8 sm:mt-10" aria-label="Pagination portfolio">
                @foreach($featured_projects as $index => $project)
                <button
                    type="button"
                    @click="go({{ $index }})"
                    class="w-6 h-6 flex items-center justify-center rounded-full transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#D15031]"
                    :aria-current="active === {{ $index }} ? 'true' : 'false'"
                    aria-label="Aller au projet {{ $index + 1 }}"
                >
                    <span class="block w-2.5 h-2.5 rounded-full border border-[#212B52]/40 transition-all duration-300"
                          :class="active === {{ $index }} ? 'bg-[#212B52] border-[#212B52] scale-110' : 'bg-transparent hover:bg-[#212B52]/20'">
                    </span>
                </button>
                @endforeach
            </div>

            <div class="text-center mt-10 sm:mt-12">
                <a href="{{ route('projects.index') }}" class="btn-secondary">
                    Explorer tous les projets
                </a>
            </div>
            @else
            <p class="text-center font-jost text-[#212B52]/70">Aucun projet publié pour le moment.</p>
            @endif
        </div>
    </div>
</section>

{{-- PROCESSUS --}}
<section class="pb-16 sm:pb-24 bg-[#F9F7F0] overflow-hidden">
    <div class="max-w-[88rem] mx-auto px-4 sm:px-6">
        {{-- Header --}}
        <div class="max-w-3xl mx-auto text-center mb-16">
            <p class="font-jost text-xs sm:text-sm uppercase tracking-[0.2em] text-[#D15031] mb-4">
                Notre Processus
            </p>
            <h2 class="font-cinzel text-3xl sm:text-4xl lg:text-5xl font-semibold text-[#212B52] leading-tight tracking-tight mb-6">
                 De l’idée à la livraison, un parcours maîtrisé.
            </h2>
            <p class="font-jost text-sm sm:text-base text-[#212B52]/65 leading-relaxed max-w-2xl mx-auto">
                Chez TS Multi-Techniques, chaque projet suit sept étapes claires, de l’étude initiale au suivi après livraison. Vous savez toujours où en est votre chantier, avec un interlocuteur dédié et un juste rapport qualité-prix.
            </p>
        </div>

        {{-- Timeline Container --}}
        <div
            x-data="{
                visible: false,
                init() {
                    const io = new IntersectionObserver(([entry]) => {
                        if (entry.isIntersecting) {
                            this.visible = true;
                            io.disconnect();
                        }
                    }, { threshold: 0.1 });
                    io.observe(this.$el);
                }
            }"
            class="relative"
        >
            {{-- DESKTOP LAYOUT (Wavy alternating timeline) --}}
            <div class="hidden lg:block relative min-h-[440px] w-full">
                {{-- SVG Wave Line --}}
                <svg class="absolute inset-x-0 w-full h-[120px] top-[140px] pointer-events-none z-0" viewBox="0 0 1400 120" preserveAspectRatio="none" fill="none">
                    <defs>
                        <linearGradient id="wave-grad" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" stop-color="#212B52" stop-opacity="0.1" />
                            <stop offset="15%" stop-color="#D15031" />
                            <stop offset="50%" stop-color="#212B52" />
                            <stop offset="85%" stop-color="#D15031" />
                            <stop offset="100%" stop-color="#212B52" stop-opacity="0.1" />
                        </linearGradient>
                    </defs>
                    <path d="M 0 60 C 50 60, 50 100, 100 100 C 200 100, 200 20, 300 20 C 400 20, 400 100, 500 100 C 600 100, 600 20, 700 20 C 800 20, 800 100, 900 100 C 1000 100, 1000 20, 1100 20 C 1200 20, 1200 100, 1300 100 C 1350 100, 1350 60, 1400 60"
                          stroke="url(#wave-grad)"
                          stroke-width="3"
                          stroke-linecap="round"
                          stroke-dasharray="1400"
                          :stroke-dashoffset="visible ? 0 : 1400"
                          class="transition-all duration-[2000ms] ease-[cubic-bezier(0.22,1,0.36,1)]" />
                </svg>

                {{-- Columns --}}
                <div class="grid grid-cols-7 gap-4 relative z-10 w-full">
                    {{-- Étape 1 (Valley - Low Badge, High Text) --}}
                    <div class="group flex flex-col justify-between h-[400px]">
                        {{-- Content Top --}}
                        <div class="h-[140px] flex flex-col justify-end text-center px-1 transition-all duration-700 ease-out"
                             :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 -translate-y-6'"
                             style="transition-delay: 100ms;">
                            <div class="relative z-10">
                                <span class="absolute -top-10 left-1/2 -translate-x-1/2 font-cinzel text-7xl font-bold text-[#212B52]/5 select-none pointer-events-none leading-none">01</span>
                                <h3 class="font-cinzel text-sm sm:text-base font-semibold text-[#212B52] mb-2 group-hover:text-[#D15031] transition-colors duration-300">
                                    Étude & Analyse
                                </h3>
                                <p class="font-jost text-xs text-[#212B52]/65 leading-relaxed">
                                    Nous analysons vos besoins, vos objectifs et les contraintes techniques afin de définir les meilleures solutions.
                                </p>
                            </div>
                        </div>
                        {{-- Spacer & Badge --}}
                        <div class="h-[120px] relative flex justify-center items-end pb-1.5">
                            <div class="w-12 h-12 rounded-xl bg-white shadow-[0_8px_30px_rgba(33,43,82,0.1)] border border-[#212B52]/8 flex items-center justify-center transition-all duration-500 group-hover:scale-110 group-hover:border-[#D15031]/50 group-hover:shadow-[0_12px_40px_rgba(209,80,49,0.15)] transform"
                                 :class="visible ? 'opacity-100 scale-100' : 'opacity-0 scale-50'"
                                 style="transition-delay: 200ms;">
                                <i class="fa-solid fa-magnifying-glass text-base text-[#212B52] group-hover:text-[#D15031] transition-colors duration-300"></i>
                            </div>
                        </div>
                        {{-- Content Bottom (Empty) --}}
                        <div class="h-[140px]"></div>
                    </div>

                    {{-- Étape 2 (Peak - High Badge, Low Text) --}}
                    <div class="group flex flex-col justify-between h-[400px]">
                        {{-- Content Top (Empty) --}}
                        <div class="h-[140px]"></div>
                        {{-- Spacer & Badge --}}
                        <div class="h-[120px] relative flex justify-center items-start pt-1.5">
                            <div class="w-12 h-12 rounded-xl bg-white shadow-[0_8px_30px_rgba(33,43,82,0.1)] border border-[#212B52]/8 flex items-center justify-center transition-all duration-500 group-hover:scale-110 group-hover:border-[#D15031]/50 group-hover:shadow-[0_12px_40px_rgba(209,80,49,0.15)] transform"
                                 :class="visible ? 'opacity-100 scale-100' : 'opacity-0 scale-50'"
                                 style="transition-delay: 400ms;">
                                <i class="fa-solid fa-calendar-days text-base text-[#212B52] group-hover:text-[#D15031] transition-colors duration-300"></i>
                            </div>
                        </div>
                        {{-- Content Bottom --}}
                        <div class="h-[140px] flex flex-col justify-start text-center px-1 transition-all duration-700 ease-out"
                             :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
                             style="transition-delay: 300ms;">
                            <div class="relative z-10">
                                <span class="absolute -top-10 left-1/2 -translate-x-1/2 font-cinzel text-7xl font-bold text-[#212B52]/5 select-none pointer-events-none leading-none">02</span>
                                <h3 class="font-cinzel text-sm sm:text-base font-semibold text-[#212B52] mb-2 group-hover:text-[#D15031] transition-colors duration-300">
                                    Planification
                                </h3>
                                <p class="font-jost text-xs text-[#212B52]/65 leading-relaxed">
                                    Nous élaborons un planning détaillé, sélectionnons les matériaux adaptés et organisons les phases.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Étape 3 (Valley - Low Badge, High Text) --}}
                    <div class="group flex flex-col justify-between h-[400px]">
                        {{-- Content Top --}}
                        <div class="h-[140px] flex flex-col justify-end text-center px-1 transition-all duration-700 ease-out"
                             :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 -translate-y-6'"
                             style="transition-delay: 500ms;">
                            <div class="relative z-10">
                                <span class="absolute -top-10 left-1/2 -translate-x-1/2 font-cinzel text-7xl font-bold text-[#212B52]/5 select-none pointer-events-none leading-none">03</span>
                                <h3 class="font-cinzel text-sm sm:text-base font-semibold text-[#212B52] mb-2 group-hover:text-[#D15031] transition-colors duration-300">
                                    Réalisation
                                </h3>
                                <p class="font-jost text-xs text-[#212B52]/65 leading-relaxed">
                                    Nos équipes qualifiées réalisent les travaux de construction, de rénovation ou d'aménagement.
                                </p>
                            </div>
                        </div>
                        {{-- Spacer & Badge --}}
                        <div class="h-[120px] relative flex justify-center items-end pb-1.5">
                            <div class="w-12 h-12 rounded-xl bg-white shadow-[0_8px_30px_rgba(33,43,82,0.1)] border border-[#212B52]/8 flex items-center justify-center transition-all duration-500 group-hover:scale-110 group-hover:border-[#D15031]/50 group-hover:shadow-[0_12px_40px_rgba(209,80,49,0.15)] transform"
                                 :class="visible ? 'opacity-100 scale-100' : 'opacity-0 scale-50'"
                                 style="transition-delay: 600ms;">
                                <i class="fa-solid fa-helmet-safety text-base text-[#212B52] group-hover:text-[#D15031] transition-colors duration-300"></i>
                            </div>
                        </div>
                        {{-- Content Bottom (Empty) --}}
                        <div class="h-[140px]"></div>
                    </div>

                    {{-- Étape 4 (Peak - High Badge, Low Text) --}}
                    <div class="group flex flex-col justify-between h-[400px]">
                        {{-- Content Top (Empty) --}}
                        <div class="h-[140px]"></div>
                        {{-- Spacer & Badge --}}
                        <div class="h-[120px] relative flex justify-center items-start pt-1.5">
                            <div class="w-12 h-12 rounded-xl bg-white shadow-[0_8px_30px_rgba(33,43,82,0.1)] border border-[#212B52]/8 flex items-center justify-center transition-all duration-500 group-hover:scale-110 group-hover:border-[#D15031]/50 group-hover:shadow-[0_12px_40px_rgba(209,80,49,0.15)] transform"
                                 :class="visible ? 'opacity-100 scale-100' : 'opacity-0 scale-50'"
                                 style="transition-delay: 800ms;">
                                <i class="fa-solid fa-clipboard-check text-base text-[#212B52] group-hover:text-[#D15031] transition-colors duration-300"></i>
                            </div>
                        </div>
                        {{-- Content Bottom --}}
                        <div class="h-[140px] flex flex-col justify-start text-center px-1 transition-all duration-700 ease-out"
                             :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
                             style="transition-delay: 700ms;">
                            <div class="relative z-10">
                                <span class="absolute -top-10 left-1/2 -translate-x-1/2 font-cinzel text-7xl font-bold text-[#212B52]/5 select-none pointer-events-none leading-none">04</span>
                                <h3 class="font-cinzel text-sm sm:text-base font-semibold text-[#212B52] mb-2 group-hover:text-[#D15031] transition-colors duration-300">
                                    Suivi & Contrôle
                                </h3>
                                <p class="font-jost text-xs text-[#212B52]/65 leading-relaxed">
                                    Chaque étape du chantier fait l'objet d'un suivi rigoureux afin de garantir la conformité.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Étape 5 (Valley - Low Badge, High Text) --}}
                    <div class="group flex flex-col justify-between h-[400px]">
                        {{-- Content Top --}}
                        <div class="h-[140px] flex flex-col justify-end text-center px-1 transition-all duration-700 ease-out"
                             :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 -translate-y-6'"
                             style="transition-delay: 900ms;">
                            <div class="relative z-10">
                                <span class="absolute -top-10 left-1/2 -translate-x-1/2 font-cinzel text-7xl font-bold text-[#212B52]/5 select-none pointer-events-none leading-none">05</span>
                                <h3 class="font-cinzel text-sm sm:text-base font-semibold text-[#212B52] mb-2 group-hover:text-[#D15031] transition-colors duration-300">
                                    Finitions
                                </h3>
                                <p class="font-jost text-xs text-[#212B52]/65 leading-relaxed">
                                    Nous apportons une attention particulière aux finitions afin de livrer un ouvrage parfait.
                                </p>
                            </div>
                        </div>
                        {{-- Spacer & Badge --}}
                        <div class="h-[120px] relative flex justify-center items-end pb-1.5">
                            <div class="w-12 h-12 rounded-xl bg-white shadow-[0_8px_30px_rgba(33,43,82,0.1)] border border-[#212B52]/8 flex items-center justify-center transition-all duration-500 group-hover:scale-110 group-hover:border-[#D15031]/50 group-hover:shadow-[0_12px_40px_rgba(209,80,49,0.15)] transform"
                                 :class="visible ? 'opacity-100 scale-100' : 'opacity-0 scale-50'"
                                 style="transition-delay: 1000ms;">
                                <i class="fa-solid fa-paint-roller text-base text-[#212B52] group-hover:text-[#D15031] transition-colors duration-300"></i>
                            </div>
                        </div>
                        {{-- Content Bottom (Empty) --}}
                        <div class="h-[140px]"></div>
                    </div>

                    {{-- Étape 6 (Peak - High Badge, Low Text) --}}
                    <div class="group flex flex-col justify-between h-[400px]">
                        {{-- Content Top (Empty) --}}
                        <div class="h-[140px]"></div>
                        {{-- Spacer & Badge --}}
                        <div class="h-[120px] relative flex justify-center items-start pt-1.5">
                            <div class="w-12 h-12 rounded-xl bg-white shadow-[0_8px_30px_rgba(33,43,82,0.1)] border border-[#212B52]/8 flex items-center justify-center transition-all duration-500 group-hover:scale-110 group-hover:border-[#D15031]/50 group-hover:shadow-[0_12px_40px_rgba(209,80,49,0.15)] transform"
                                 :class="visible ? 'opacity-100 scale-100' : 'opacity-0 scale-50'"
                                 style="transition-delay: 1200ms;">
                                <i class="fa-solid fa-key text-base text-[#212B52] group-hover:text-[#D15031] transition-colors duration-300"></i>
                            </div>
                        </div>
                        {{-- Content Bottom --}}
                        <div class="h-[140px] flex flex-col justify-start text-center px-1 transition-all duration-700 ease-out"
                             :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
                             style="transition-delay: 1100ms;">
                            <div class="relative z-10">
                                <span class="absolute -top-10 left-1/2 -translate-x-1/2 font-cinzel text-7xl font-bold text-[#212B52]/5 select-none pointer-events-none leading-none">06</span>
                                <h3 class="font-cinzel text-sm sm:text-base font-semibold text-[#212B52] mb-2 group-hover:text-[#D15031] transition-colors duration-300">
                                    Livraison
                                </h3>
                                <p class="font-jost text-xs text-[#212B52]/65 leading-relaxed">
                                    Après les derniers contrôles, nous procédons à la livraison officielle de votre ouvrage.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Étape 7 (Valley - Low Badge, High Text) --}}
                    <div class="group flex flex-col justify-between h-[400px]">
                        {{-- Content Top --}}
                        <div class="h-[140px] flex flex-col justify-end text-center px-1 transition-all duration-700 ease-out"
                             :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 -translate-y-6'"
                             style="transition-delay: 1300ms;">
                            <div class="relative z-10">
                                <span class="absolute -top-10 left-1/2 -translate-x-1/2 font-cinzel text-7xl font-bold text-[#212B52]/5 select-none pointer-events-none leading-none">07</span>
                                <h3 class="font-cinzel text-sm sm:text-base font-semibold text-[#212B52] mb-2 group-hover:text-[#D15031] transition-colors duration-300">
                                    Suivi & Garantie
                                </h3>
                                <p class="font-jost text-xs text-[#212B52]/65 leading-relaxed">
                                    TS Multitechnique vous accompagne même après la réalisation et la réception pour un suivi durable.
                                </p>
                            </div>
                        </div>
                        {{-- Spacer & Badge --}}
                        <div class="h-[120px] relative flex justify-center items-end pb-1.5">
                            <div class="w-12 h-12 rounded-xl bg-white shadow-[0_8px_30px_rgba(33,43,82,0.1)] border border-[#212B52]/8 flex items-center justify-center transition-all duration-500 group-hover:scale-110 group-hover:border-[#D15031]/50 group-hover:shadow-[0_12px_40px_rgba(209,80,49,0.15)] transform"
                                 :class="visible ? 'opacity-100 scale-100' : 'opacity-0 scale-50'"
                                 style="transition-delay: 1400ms;">
                                <i class="fa-solid fa-[#D15031] fa-handshake-angle text-base text-[#212B52] group-hover:text-[#D15031] transition-colors duration-300"></i>
                            </div>
                        </div>
                        {{-- Content Bottom (Empty) --}}
                        <div class="h-[140px]"></div>
                    </div>
                </div>
            </div>

            {{-- MOBILE LAYOUT (Vertical timeline) --}}
            <div class="lg:hidden relative pl-8 sm:pl-10">
                {{-- Vertical Line --}}
                <div class="absolute left-6 top-4 bottom-4 w-[2px] bg-gradient-to-b from-[#D15031] via-[#212B52]/30 to-[#212B52]/10 z-0 origin-top transition-all duration-[1500ms]"
                     :class="visible ? 'scale-y-100' : 'scale-y-0'"></div>

                <div class="space-y-10 relative z-10">
                    {{-- Étape 1 --}}
                    <div class="group flex items-start gap-4 transition-all duration-700 ease-out"
                         :class="visible ? 'opacity-100 translate-x-0' : 'opacity-0 -translate-x-8'"
                         style="transition-delay: 100ms;">
                        <div class="w-12 h-12 rounded-xl bg-white shadow-[0_8px_30px_rgba(33,43,82,0.1)] border border-[#212B52]/8 flex items-center justify-center shrink-0 transition-all duration-300 group-hover:border-[#D15031]/50 group-hover:scale-105">
                            <i class="fa-solid fa-magnifying-glass text-lg text-[#212B52] group-hover:text-[#D15031]"></i>
                        </div>
                        <div class="relative bg-white/40 backdrop-blur-sm p-5 rounded-2xl border border-[#212B52]/5 shadow-sm group-hover:shadow-md transition-all duration-300 flex-1">
                            <span class="absolute right-4 top-2 font-cinzel text-4xl font-bold text-[#212B52]/5 select-none pointer-events-none">01</span>
                            <h3 class="font-cinzel text-base font-semibold text-[#212B52] mb-1.5 group-hover:text-[#D15031] transition-colors duration-300">
                                Étude & Analyse
                            </h3>
                            <p class="font-jost text-sm text-[#212B52]/65 leading-relaxed">
                                Nous analysons vos besoins, vos objectifs et les contraintes techniques afin de définir les meilleures solutions pour votre projet.
                            </p>
                        </div>
                    </div>

                    {{-- Étape 2 --}}
                    <div class="group flex items-start gap-4 transition-all duration-700 ease-out"
                         :class="visible ? 'opacity-100 translate-x-0' : 'opacity-0 -translate-x-8'"
                         style="transition-delay: 200ms;">
                        <div class="w-12 h-12 rounded-xl bg-white shadow-[0_8px_30px_rgba(33,43,82,0.1)] border border-[#212B52]/8 flex items-center justify-center shrink-0 transition-all duration-300 group-hover:border-[#D15031]/50 group-hover:scale-105">
                            <i class="fa-solid fa-calendar-days text-lg text-[#212B52] group-hover:text-[#D15031]"></i>
                        </div>
                        <div class="relative bg-white/40 backdrop-blur-sm p-5 rounded-2xl border border-[#212B52]/5 shadow-sm group-hover:shadow-md transition-all duration-300 flex-1">
                            <span class="absolute right-4 top-2 font-cinzel text-4xl font-bold text-[#212B52]/5 select-none pointer-events-none">02</span>
                            <h3 class="font-cinzel text-base font-semibold text-[#212B52] mb-1.5 group-hover:text-[#D15031] transition-colors duration-300">
                                Planification
                            </h3>
                            <p class="font-jost text-sm text-[#212B52]/65 leading-relaxed">
                                Nous élaborons un planning détaillé, sélectionnons les matériaux adaptés et organisons les différentes phases du chantier pour assurer une exécution fluide.
                            </p>
                        </div>
                    </div>

                    {{-- Étape 3 --}}
                    <div class="group flex items-start gap-4 transition-all duration-700 ease-out"
                         :class="visible ? 'opacity-100 translate-x-0' : 'opacity-0 -translate-x-8'"
                         style="transition-delay: 300ms;">
                        <div class="w-12 h-12 rounded-xl bg-white shadow-[0_8px_30px_rgba(33,43,82,0.1)] border border-[#212B52]/8 flex items-center justify-center shrink-0 transition-all duration-300 group-hover:border-[#D15031]/50 group-hover:scale-105">
                            <i class="fa-solid fa-helmet-safety text-lg text-[#212B52] group-hover:text-[#D15031]"></i>
                        </div>
                        <div class="relative bg-white/40 backdrop-blur-sm p-5 rounded-2xl border border-[#212B52]/5 shadow-sm group-hover:shadow-md transition-all duration-300 flex-1">
                            <span class="absolute right-4 top-2 font-cinzel text-4xl font-bold text-[#212B52]/5 select-none pointer-events-none">03</span>
                            <h3 class="font-cinzel text-base font-semibold text-[#212B52] mb-1.5 group-hover:text-[#D15031] transition-colors duration-300">
                                Réalisation des Travaux
                            </h3>
                            <p class="font-jost text-sm text-[#212B52]/65 leading-relaxed">
                                Nos équipes qualifiées réalisent les travaux de construction, de rénovation ou d'aménagement dans le respect des normes de qualité et de sécurité.
                            </p>
                        </div>
                    </div>

                    {{-- Étape 4 --}}
                    <div class="group flex items-start gap-4 transition-all duration-700 ease-out"
                         :class="visible ? 'opacity-100 translate-x-0' : 'opacity-0 -translate-x-8'"
                         style="transition-delay: 400ms;">
                        <div class="w-12 h-12 rounded-xl bg-white shadow-[0_8px_30px_rgba(33,43,82,0.1)] border border-[#212B52]/8 flex items-center justify-center shrink-0 transition-all duration-300 group-hover:border-[#D15031]/50 group-hover:scale-105">
                            <i class="fa-solid fa-clipboard-check text-lg text-[#212B52] group-hover:text-[#D15031]"></i>
                        </div>
                        <div class="relative bg-white/40 backdrop-blur-sm p-5 rounded-2xl border border-[#212B52]/5 shadow-sm group-hover:shadow-md transition-all duration-300 flex-1">
                            <span class="absolute right-4 top-2 font-cinzel text-4xl font-bold text-[#212B52]/5 select-none pointer-events-none">04</span>
                            <h3 class="font-cinzel text-base font-semibold text-[#212B52] mb-1.5 group-hover:text-[#D15031] transition-colors duration-300">
                                Suivi & Contrôle
                            </h3>
                            <p class="font-jost text-sm text-[#212B52]/65 leading-relaxed">
                                Chaque étape du chantier fait l'objet d'un suivi rigoureux afin de garantir la conformité des travaux, le respect des délais et une qualité irréprochable.
                            </p>
                        </div>
                    </div>

                    {{-- Étape 5 --}}
                    <div class="group flex items-start gap-4 transition-all duration-700 ease-out"
                         :class="visible ? 'opacity-100 translate-x-0' : 'opacity-0 -translate-x-8'"
                         style="transition-delay: 500ms;">
                        <div class="w-12 h-12 rounded-xl bg-white shadow-[0_8px_30px_rgba(33,43,82,0.1)] border border-[#212B52]/8 flex items-center justify-center shrink-0 transition-all duration-300 group-hover:border-[#D15031]/50 group-hover:scale-105">
                            <i class="fa-solid fa-paint-roller text-lg text-[#212B52] group-hover:text-[#D15031]"></i>
                        </div>
                        <div class="relative bg-white/40 backdrop-blur-sm p-5 rounded-2xl border border-[#212B52]/5 shadow-sm group-hover:shadow-md transition-all duration-300 flex-1">
                            <span class="absolute right-4 top-2 font-cinzel text-4xl font-bold text-[#212B52]/5 select-none pointer-events-none">05</span>
                            <h3 class="font-cinzel text-base font-semibold text-[#212B52] mb-1.5 group-hover:text-[#D15031] transition-colors duration-300">
                                Finitions
                            </h3>
                            <p class="font-jost text-sm text-[#212B52]/65 leading-relaxed">
                                Nous apportons une attention particulière aux finitions afin de livrer un ouvrage esthétique, fonctionnel et conforme aux attentes du client.
                            </p>
                        </div>
                    </div>

                    {{-- Étape 6 --}}
                    <div class="group flex items-start gap-4 transition-all duration-700 ease-out"
                         :class="visible ? 'opacity-100 translate-x-0' : 'opacity-0 -translate-x-8'"
                         style="transition-delay: 600ms;">
                        <div class="w-12 h-12 rounded-xl bg-white shadow-[0_8px_30px_rgba(33,43,82,0.1)] border border-[#212B52]/8 flex items-center justify-center shrink-0 transition-all duration-300 group-hover:border-[#D15031]/50 group-hover:scale-105">
                            <i class="fa-solid fa-key text-lg text-[#212B52] group-hover:text-[#D15031]"></i>
                        </div>
                        <div class="relative bg-white/40 backdrop-blur-sm p-5 rounded-2xl border border-[#212B52]/5 shadow-sm group-hover:shadow-md transition-all duration-300 flex-1">
                            <span class="absolute right-4 top-2 font-cinzel text-4xl font-bold text-[#212B52]/5 select-none pointer-events-none">06</span>
                            <h3 class="font-cinzel text-base font-semibold text-[#212B52] mb-1.5 group-hover:text-[#D15031] transition-colors duration-300">
                                Livraison
                            </h3>
                            <p class="font-jost text-sm text-[#212B52]/65 leading-relaxed">
                                Après les derniers contrôles, nous procédons à la livraison du projet et préparons le suivi post-chantier.
                            </p>
                        </div>
                    </div>

                    {{-- Étape 7 --}}
                    <div class="group flex items-start gap-4 transition-all duration-700 ease-out"
                         :class="visible ? 'opacity-100 translate-x-0' : 'opacity-0 -translate-x-8'"
                         style="transition-delay: 700ms;">
                        <div class="w-12 h-12 rounded-xl bg-white shadow-[0_8px_30px_rgba(33,43,82,0.1)] border border-[#212B52]/8 flex items-center justify-center shrink-0 transition-all duration-300 group-hover:border-[#D15031]/50 group-hover:scale-105">
                            <i class="fa-solid fa-handshake-angle text-lg text-[#212B52] group-hover:text-[#D15031]"></i>
                        </div>
                        <div class="relative bg-white/40 backdrop-blur-sm p-5 rounded-2xl border border-[#212B52]/5 shadow-sm group-hover:shadow-md transition-all duration-300 flex-1">
                            <span class="absolute right-4 top-2 font-cinzel text-4xl font-bold text-[#212B52]/5 select-none pointer-events-none">07</span>
                            <h3 class="font-cinzel text-base font-semibold text-[#212B52] mb-1.5 group-hover:text-[#D15031] transition-colors duration-300">
                                Suivi & Garantie
                            </h3>
                            <p class="font-jost text-sm text-[#212B52]/65 leading-relaxed">
                                TS Multitechnique vous accompagne même après la réalisation et la réception de votre projet, pour vous garantir un suivi de qualité et une tranquillité durable.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- À PROPOS --}}
<section class="py-16 sm:py-24 bg-[#F9F7F0] overflow-hidden">
    <div class="max-w-[88rem] mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-20 items-center">

            {{-- Images de construction à gauche --}}
            <div class="lg:col-span-6 relative">
                <div class="relative w-full max-w-lg mx-auto lg:max-w-none">
                    {{-- Image principale --}}
                    <div class="relative rounded-2xl sm:rounded-3xl overflow-hidden shadow-[0_20px_50px_rgba(33,43,82,0.12)]">
                        <img src="https://images.unsplash.com/photo-1580587771525-78b9dba3b914?auto=format&fit=crop&w=800&q=80"
                             alt="Villa moderne réalisée par TS Multi-Techniques"
                             class="w-full aspect-[4/3] object-cover transition-transform duration-700 hover:scale-105"
                             loading="lazy"
                             decoding="async">
                    </div>

                    {{-- Image superposée --}}
                    <div class="absolute -bottom-8 -right-4 sm:-right-8 w-1/2 rounded-2xl sm:rounded-3xl overflow-hidden shadow-[0_20px_40px_rgba(33,43,82,0.2)] border-8 border-[#F9F7F0]">
                        <img src="{{ asset('images/equipe.webp') }}"
                             alt="Équipe TS Multi-Techniques sur un chantier"
                             class="w-full aspect-square object-cover transition-transform duration-700 hover:scale-105"
                             loading="lazy"
                             decoding="async">
                    </div>

                    {{-- Badge Expérience --}}
                    <div class="absolute -top-6 -left-4 sm:-left-6 bg-[#212B52] text-white px-5 py-4 sm:px-6 sm:py-5 rounded-2xl shadow-xl flex flex-col items-center justify-center border border-white/10">
                        <span class="font-cinzel text-3xl sm:text-4xl font-bold text-[#D15031] leading-none mb-1">5+</span>
                        <span class="font-jost text-[10px] sm:text-xs uppercase tracking-widest text-white/70 text-center font-medium">Ans d'expérience</span>
                    </div>
                </div>
            </div>

            {{-- Contenu à droite --}}
            <div class="lg:col-span-6 flex flex-col justify-center font-jost">
                <p class="font-jost text-xs sm:text-sm uppercase tracking-[0.2em] text-[#D15031] mb-4 font-semibold">
                     UN SAVOIR-FAIRE MARRAKCHI
                </p>
                <h2 class="font-cinzel text-3xl sm:text-4xl lg:text-5xl font-semibold text-[#212B52] leading-tight tracking-tight mb-6 uppercase">
                     L’art de construire, adapté à votre vision.
                </h2>

                <div class="font-jost text-sm sm:text-base leading-relaxed text-[#212B52]/65 mb-8 space-y-4">
                    <p>
                         À Marrakech, TS Multi-Techniques allie savoir-faire technique et sens du détail pour réaliser des projets de construction et de rénovation sur mesure, durables et esthétiques.
                    </p>
                    <p>
                        Notre maîtrise du contexte local, de la chaleur aux matériaux adaptés, garantit des ouvrages qui traversent le temps sans perdre leur éclat.
                    </p>
                </div>

                {{-- Liste de caractéristiques --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-6 mb-8">
                    <div class="border-l-2 border-[#D15031] pl-4">
                        <h3 class="font-cinzel text-sm font-semibold text-[#212B52] uppercase tracking-wide">RIGUEUR TECHNIQUE</h3>
                        <p class="font-jost text-xs text-[#212B52]/70 mt-1">Des chantiers aux normes les plus exigeantes.</p>
                    </div>
                    <div class="border-l-2 border-[#D15031] pl-4">
                        <h3 class="font-cinzel text-sm font-semibold text-[#212B52] uppercase tracking-wide">FINITION PREMIUM</h3>
                        <p class="font-jost text-xs text-[#212B52]/70 mt-1"> L’élégance jusque dans les moindres détails.</p>
                    </div>
                    <div class="border-l-2 border-[#D15031] pl-4">
                        <h3 class="font-cinzel text-sm font-semibold text-[#212B52] uppercase tracking-wide">GARANTIE DÉCENNALE</h3>
                        <p class="font-jost text-xs text-[#212B52]/70 mt-1">Un engagement sur le long terme.</p>
                    </div>
                    <div class="border-l-2 border-[#D15031] pl-4">
                        <h3 class="font-cinzel text-sm font-semibold text-[#212B52] uppercase tracking-wide">ACCOMPAGNEMENT COMPLET</h3>
                        <p class="font-jost text-xs text-[#212B52]/70 mt-1"> De l’étude à la livraison.</p>
                    </div>
                </div>

                <div>
                    <a href="{{ route('about') }}" class="btn-secondary">
                        En savoir plus
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- EQUIPE --}}
@if($team->count() > 0)
<section class="pb-16 sm:pb-24 bg-[#F9F7F0]">
    <div class="max-w-[88rem] mx-auto px-4 sm:px-6">
        <div class="text-center mb-12 sm:mb-14">
            <p class="font-jost text-xs sm:text-sm uppercase tracking-[0.2em] text-[#D15031] mb-4">Notre équipe</p>
            <h2 class="font-cinzel text-3xl sm:text-5xl font-semibold text-[#212B52] leading-tight tracking-tight">
                Les experts derrière vos projets
            </h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10 sm:gap-12">
            @foreach($team as $member)
            <div class="text-center">
                @if($member->photo)
                    <img src="{{ Storage::url($member->photo) }}" alt=""
                         loading="lazy"
                         decoding="async"
                         class="w-28 h-28 sm:w-36 sm:h-36 rounded-full object-cover mx-auto mb-6 ring-4 ring-white">
                @else
                    <div class="w-28 h-28 sm:w-36 sm:h-36 rounded-full bg-[#212B52] flex items-center justify-center mx-auto mb-6 ring-4 ring-white">
                        <span class="font-cinzel text-3xl font-semibold text-[#D15031]">
                            {{ strtoupper(substr($member->name, 0, 1)) }}
                        </span>
                    </div>
                @endif
                <h3 class="font-cinzel font-semibold text-lg text-[#212B52] mb-1">{{ $member->name }}</h3>
                <p class="font-jost text-[#D15031] text-sm">{{ $member->role }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- BLOG --}}
@if($latest_posts->count() > 0)
<section class="pb-16 sm:pb-24 bg-[#F9F7F0]">
    <div class="max-w-[88rem] mx-auto px-4 sm:px-6">
        <div class="text-center mb-12 sm:mb-14">
            <p class="font-jost text-xs sm:text-sm uppercase tracking-[0.2em] text-[#D15031] mb-4">Sur le blog</p>
            <h2 class="font-cinzel text-3xl sm:text-5xl font-semibold text-[#212B52] leading-tight tracking-tight">
                Derniers articles
            </h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 sm:gap-10">
            @foreach($latest_posts as $post)
            <a href="{{ route('blog.show', $post->slug) }}" class="group block bg-white rounded-2xl overflow-hidden border border-[#212B52]/8 hover:shadow-xl transition-all duration-300">
                <div class="aspect-[4/3] overflow-hidden">
                    @if($post->cover_image)
                        <img src="{{ Storage::url($post->cover_image) }}" alt=""
                             loading="lazy"
                             decoding="async"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                        <div class="w-full h-full bg-[#212B52] flex items-center justify-center">
                            <i class="fa-solid fa-newspaper text-3xl text-white/20"></i>
                        </div>
                    @endif
                </div>
                <div class="p-6">
                    <h3 class="font-cinzel text-lg font-semibold text-[#212B52] mb-2">{{ $post->title }}</h3>
                    <p class="font-jost text-sm text-[#212B52]/55 leading-relaxed">{{ Str::limit($post->excerpt, 90) }}</p>
                </div>
            </a>
            @endforeach
        </div>
        <div class="text-center mt-12">
            <a href="{{ route('blog.index') }}" class="btn-secondary">
                Voir tous les articles
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>
    </div>
</section>
@endif

{{-- TÉMOIGNAGES --}}
@php
    $testimonialsData = $testimonials->map(fn ($t) => [
        'name'    => $t->name,
        'content' => $t->content,
        'rating'  => (int) $t->rating,
    ])->values();
@endphp
<section id="temoignage-form" class="pb-16 sm:pb-24 bg-[#F9F7F0]" x-data="{ showTestimonialForm: false, rating: 0, hoverRating: 0, showSuccess: {{ session('testimonial_success') ? 'true' : 'false' }}, testimonialIndex: 0, testimonialTotal: {{ $testimonialsData->count() }}, visibleTestimonials() { if (window.innerWidth >= 1024) return 3; if (window.innerWidth >= 640) return 2; return 1 }, maxTestimonialIndex() { return Math.max(this.testimonialTotal - this.visibleTestimonials(), 0) }, nextTestimonial() { const max = this.maxTestimonialIndex(); this.testimonialIndex = this.testimonialIndex >= max ? 0 : this.testimonialIndex + 1 }, prevTestimonial() { const max = this.maxTestimonialIndex(); this.testimonialIndex = this.testimonialIndex <= 0 ? max : this.testimonialIndex - 1 } }" @resize.window="testimonialIndex = Math.min(testimonialIndex, maxTestimonialIndex())">
    <div class="max-w-[88rem] mx-auto px-4 sm:px-6">

        <div class="text-center mb-12 sm:mb-14">
            <h2 class="font-cinzel text-3xl sm:text-5xl font-semibold text-[#212B52] leading-tight tracking-tight">
                Ce que disent nos clients
            </h2>
        </div>

        @if($testimonials->count() > 0)
        <div class="relative mb-12 sm:mb-14">
            @if($testimonialsData->count() > 3)
            <button
                type="button"
                @click="prevTestimonial()"
                class="hidden md:flex absolute left-0 top-1/2 z-10 -translate-y-1/2 w-11 h-11 rounded-full bg-white text-[#212B52] border border-[#212B52]/10 shadow-md items-center justify-center hover:bg-[#D15031] hover:text-white hover:border-[#D15031] transition-all duration-300"
                aria-label="Témoignages précédents"
            >
                <i class="fa-solid fa-chevron-left text-sm"></i>
            </button>
            <button
                type="button"
                @click="nextTestimonial()"
                class="hidden md:flex absolute right-0 top-1/2 z-10 -translate-y-1/2 w-11 h-11 rounded-full bg-white text-[#212B52] border border-[#212B52]/10 shadow-md items-center justify-center hover:bg-[#D15031] hover:text-white hover:border-[#D15031] transition-all duration-300"
                aria-label="Témoignages suivants"
            >
                <i class="fa-solid fa-chevron-right text-sm"></i>
            </button>
            @endif

            <div class="overflow-hidden md:mx-16 lg:mx-20">
                <div
                    class="flex gap-6 sm:gap-8 transition-transform duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] [--testimonial-card-width:100%] [--testimonial-gap:1.5rem] sm:[--testimonial-card-width:calc((100%_-_2rem)/2)] sm:[--testimonial-gap:2rem] lg:[--testimonial-card-width:calc((100%_-_4rem)/3)]"
                    :style="`transform: translateX(calc(-${testimonialIndex} * (var(--testimonial-card-width) + var(--testimonial-gap))))`"
                >
                @foreach($testimonialsData as $index => $t)
                <div
                    class="flex-none w-[var(--testimonial-card-width)] bg-[#212B52] rounded-2xl p-8"
                >
                    <div class="flex gap-1 text-[#D15031] mb-5">
                        @for($i = 0; $i < $t['rating']; $i++)
                            <i class="fa-solid fa-star text-xs"></i>
                        @endfor
                    </div>
                    <p class="font-jost text-white/85 text-sm leading-relaxed mb-6">{{ $t['content'] }}</p>
                    <p class="font-cinzel font-semibold text-white text-sm">{{ $t['name'] }}</p>
                </div>
                @endforeach
                </div>
            </div>

            @if($testimonialsData->count() > 3)
            <div class="flex md:hidden items-center justify-center gap-3 mt-6">
                <button
                    type="button"
                    @click="prevTestimonial()"
                    class="w-11 h-11 rounded-full bg-white text-[#212B52] border border-[#212B52]/10 shadow-sm flex items-center justify-center hover:bg-[#D15031] hover:text-white hover:border-[#D15031] transition-all duration-300"
                    aria-label="Témoignages précédents"
                >
                    <i class="fa-solid fa-chevron-left text-sm"></i>
                </button>
                <button
                    type="button"
                    @click="nextTestimonial()"
                    class="w-11 h-11 rounded-full bg-white text-[#212B52] border border-[#212B52]/10 shadow-sm flex items-center justify-center hover:bg-[#D15031] hover:text-white hover:border-[#D15031] transition-all duration-300"
                    aria-label="Témoignages suivants"
                >
                    <i class="fa-solid fa-chevron-right text-sm"></i>
                </button>
            </div>
            @endif
        </div>
        @endif

        {{-- Bouton ouverture formulaire --}}
        <div class="text-center">
            <button
                type="button"
                @click="showTestimonialForm = true"
                class="btn-primary hover:scale-105"
            >
                <i class="fa-solid fa-comment-dots"></i>
                Laisser votre avis
            </button>

            {{-- Message de succès inline --}}
            <div
                x-show="showSuccess"
                x-cloak
                x-transition:enter="transition ease-out duration-500"
                x-transition:enter-start="opacity-0 -translate-y-3"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-300"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="btn-secondary mt-5 mx-auto"
            >
                <i class="fa-solid fa-circle-check text-[#D15031]"></i>
                <span>Merci pour votre témoignage&nbsp;! Il sera publié après validation.</span>
            </div>
        </div>

        {{-- Modale témoignage --}}
        <div
            x-show="showTestimonialForm"
            x-cloak
            @keydown.escape.window="showTestimonialForm = false"
            class="fixed inset-0 z-[100] flex items-center justify-center p-4"
        >
            {{-- Overlay --}}
            <div
                x-show="showTestimonialForm"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="showTestimonialForm = false"
                class="absolute inset-0 bg-[#212B52]/70 backdrop-blur-sm"
            ></div>

            {{-- Contenu modale --}}
            <div
                x-show="showTestimonialForm"
                x-transition:enter="transition ease-out duration-400"
                x-transition:enter-start="opacity-0 scale-90 translate-y-6"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="relative bg-white rounded-[2rem] w-full max-w-lg p-8 sm:p-10 shadow-2xl max-h-[90vh] overflow-y-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
            >
                <button
                    type="button"
                    @click="showTestimonialForm = false"
                    class="absolute top-5 right-5 w-9 h-9 rounded-full bg-[#212B52]/5 text-[#212B52] flex items-center justify-center hover:bg-[#D15031] hover:text-white transition-colors duration-300"
                    aria-label="Fermer"
                >
                    <i class="fa-solid fa-xmark"></i>
                </button>

                <p class="font-jost text-xs uppercase tracking-[0.2em] text-[#D15031] mb-2 font-semibold">Votre expérience</p>
                <h3 class="font-cinzel text-2xl sm:text-3xl font-semibold text-[#212B52] mb-6">Partagez votre avis</h3>

                <form method="POST" action="{{ route('testimonials.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block font-jost text-sm font-medium text-[#212B52] mb-2">Votre note</label>
                        <div class="flex gap-2">
                            <template x-for="star in [1,2,3,4,5]" :key="star">
                                <button
                                    type="button"
                                    @click="rating = star"
                                    @mouseenter="hoverRating = star"
                                    @mouseleave="hoverRating = 0"
                                    class="transition-transform duration-200 hover:scale-125"
                                >
                                    <i class="fa-solid fa-star text-2xl"
                                    :class="(hoverRating || rating) >= star ? 'text-[#D15031]' : 'text-gray-200'"></i>
                                </button>
                            </template>
                        </div>
                        <input type="hidden" name="rating" :value="rating" required>
                    </div>

                    <div>
                        <label for="name" class="block font-jost text-sm font-medium text-[#212B52] mb-2">Nom complet</label>
                        <input type="text" name="name" id="name" required
                               class="w-full border border-[#212B52]/15 rounded-xl px-4 py-3 text-sm font-jost focus:outline-none focus:ring-2 focus:ring-[#D15031] focus:border-transparent transition-all">
                    </div>

                    <div>
                        <label for="email" class="block font-jost text-sm font-medium text-[#212B52] mb-2">Email</label>
                        <input type="email" name="email" id="email" required
                               class="w-full border border-[#212B52]/15 rounded-xl px-4 py-3 text-sm font-jost focus:outline-none focus:ring-2 focus:ring-[#D15031] focus:border-transparent transition-all">
                    </div>

                    <div>
                        <label for="content" class="block font-jost text-sm font-medium text-[#212B52] mb-2">Votre témoignage</label>
                        <textarea name="content" id="content" rows="4" required minlength="20" maxlength="1000"
                                  placeholder="Racontez-nous votre expérience avec TS Multi-Techniques... (min. 20 caractères)"
                                  class="w-full border border-[#212B52]/15 rounded-xl px-4 py-3 text-sm font-jost focus:outline-none focus:ring-2 focus:ring-[#D15031] focus:border-transparent transition-all resize-none"></textarea>
                    </div>

                    <button type="submit" class="btn-primary w-full">
                        Envoyer mon avis
                    </button>
                </form>
            </div>
        </div>

    </div>
</section>


@endsection
