@extends('public.layout')

@section('content')

@php
    $sliderImages = collect();
    $seenPaths = collect();

    $addSliderImage = function (string $storagePath) use (&$sliderImages, &$seenPaths) {
        if ($seenPaths->contains($storagePath)) {
            return;
        }

        $seenPaths->push($storagePath);
        $sliderImages->push(['path' => Storage::url($storagePath)]);
    };

    if ($project->cover_image) {
        $addSliderImage($project->cover_image);
    }

    foreach ($project->images as $img) {
        $addSliderImage($img->image_path);
    }

    if ($sliderImages->isEmpty() && ($fallbackPath = $project->resolvedCoverPath())) {
        $addSliderImage($fallbackPath);
    }

    $technicalItems = [
        [
            'num' => '01',
            'label' => 'CATÉGORIE',
            'value' => $project->category?->name ?? 'Gros œuvre',
            'icon' => 'fa-solid fa-city',
        ],
        [
            'num' => '02',
            'label' => 'ENTREPRISE',
            'value' => $project->client ?: 'TS Multi-Techniques',
            'icon' => 'fa-solid fa-briefcase',
        ],
        [
            'num' => '03',
            'label' => 'LOCALISATION',
            'value' => $project->location ?: 'Marrakech, Maroc',
            'icon' => 'fa-solid fa-location-dot',
        ],
        [
            'num' => '04',
            'label' => 'ANNÉE DE RÉALISATION',
            'value' => $project->year ?: date('Y'),
            'icon' => 'fa-solid fa-calendar-days',
        ],
    ];

    $qualityItems = [
        ['title' => 'Qualité', 'text' => 'Matériaux et finitions haut de gamme'],
        ['title' => 'Expertise', 'text' => 'Équipe qualifiée et expérimentée'],
        ['title' => 'Respect des délais', 'text' => 'Planification rigoureuse et suivi constant'],
        ['title' => 'Satisfaction', 'text' => 'Un résultat à la hauteur des attentes'],
    ];
@endphp

<section class="pt-28 sm:pt-36 pb-16 sm:pb-24 bg-[#F8F6F0]">
    <div class="max-w-[88rem] mx-auto px-4 sm:px-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 pb-4 border-b border-[#212B52]/10">
            <nav class="flex flex-wrap items-center gap-2 text-xs text-[#212B52]/55 font-jost" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-[#D15031] transition-colors">Accueil</a>
                <span>/</span>
                <a href="{{ route('projects.index') }}" class="hover:text-[#D15031] transition-colors">Projets</a>
                <span>/</span>
                <span class="text-[#212B52] font-medium">{{ $project->title }}</span>
            </nav>
            <a href="{{ route('projects.index') }}" class="inline-flex w-fit items-center text-xs font-bold font-jost uppercase tracking-[0.18em] text-[#212B52] hover:text-[#D15031] transition-colors duration-300">
                Tous les projets
            </a>
        </div>

        {{-- Galerie centrée (pleine largeur) --}}
        @if($sliderImages->isNotEmpty())
        <div
            class="text-center mb-10 sm:mb-14"
            x-data="{ active: 0, total: {{ $sliderImages->count() }} }"
        >
            <h1 class="font-cinzel text-2xl sm:text-3xl lg:text-4xl font-semibold text-[#212B52] uppercase tracking-wide mb-6 sm:mb-8 px-2">
                {{ $project->title }}
            </h1>

            <div class="relative max-w-4xl mx-auto px-4 sm:px-14">
                {{-- Flèche gauche --}}
                @if($sliderImages->count() > 1)
                <button
                    type="button"
                    @click="active = (active - 1 + total) % total"
                    class="absolute left-0 sm:left-1 top-1/2 -translate-y-1/2 z-40 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white text-[#212B52] flex items-center justify-center shadow-lg transition-all duration-300 hover:bg-[#D15031] hover:text-white"
                    aria-label="Image précédente"
                >
                    <i class="fa-solid fa-chevron-left text-sm"></i>
                </button>
                @endif

                {{-- Cadre d'image --}}
                <div class="relative max-w-3xl mx-auto border-[3px] sm:border-4 border-[#212B52] bg-[#212B52] overflow-hidden">
                    <div class="relative w-full aspect-[4/3] sm:aspect-[16/10] bg-[#212B52]/5">
                        @foreach($sliderImages as $index => $slide)
                        <div
                            x-show="active === {{ $index }}"
                            x-cloak
                            class="absolute inset-0"
                            x-transition:enter="transition duration-500 ease-out"
                            x-transition:enter-start="opacity-0"
                            x-transition:enter-end="opacity-100"
                            x-transition:leave="transition duration-300 ease-in"
                            x-transition:leave-start="opacity-100"
                            x-transition:leave-end="opacity-0"
                        >
                            <img
                                src="{{ $slide['path'] }}"
                                alt="{{ $project->title }} — photo {{ $index + 1 }}"
                                loading="lazy"
                                decoding="async"
                                class="w-full h-full object-cover"
                            >
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Flèche droite --}}
                @if($sliderImages->count() > 1)
                <button
                    type="button"
                    @click="active = (active + 1) % total"
                    class="absolute right-0 sm:right-1 top-1/2 -translate-y-1/2 z-40 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white text-[#212B52] flex items-center justify-center shadow-lg transition-all duration-300 hover:bg-[#D15031] hover:text-white"
                    aria-label="Image suivante"
                >
                    <i class="fa-solid fa-chevron-right text-sm"></i>
                </button>
                @endif
            </div>

            @if($sliderImages->count() > 1)
            <div class="flex items-center justify-center gap-2 mt-5 sm:mt-6" role="tablist" aria-label="Photos du projet">
                @foreach($sliderImages as $index => $slide)
                <button
                    type="button"
                    @click="active = {{ $index }}"
                    class="w-2 h-2 sm:w-2.5 sm:h-2.5 rounded-full transition-all duration-300"
                    :class="active === {{ $index }} ? 'bg-[#212B52] scale-110' : 'bg-[#212B52]/25 hover:bg-[#212B52]/45'"
                    :aria-selected="(active === {{ $index }}).toString()"
                    aria-label="Photo {{ $index + 1 }}"
                ></button>
                @endforeach
            </div>
            @endif
        </div>
        @endif

        {{-- Présentation + sidebar en parallèle --}}
        <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_25rem] xl:grid-cols-[minmax(0,1fr)_28rem] gap-8 xl:gap-10 items-start">
            <article class="bg-white rounded-[1.45rem] sm:rounded-[1.65rem] overflow-hidden shadow-[0_18px_55px_rgba(33,43,82,0.10)] border border-[#212B52]/5">
                <div class="relative px-6 sm:px-10 lg:px-12 pt-8 sm:pt-10 pb-8 sm:pb-10">
                    <div class="max-w-3xl">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="w-9 h-px bg-[#D15031]" aria-hidden="true"></span>
                            <p class="font-jost text-xs uppercase tracking-[0.16em] text-[#D15031] font-bold">Présentation du projet</p>
                        </div>
                        @if($sliderImages->isEmpty())
                        <h1 class="font-jost text-3xl sm:text-4xl font-bold text-[#212B52] leading-tight tracking-normal mb-5">
                            {{ $project->title }}
                        </h1>
                        @endif
                        @if($project->excerpt)
                        <p class="font-jost text-base text-[#212B52]/65 leading-relaxed mt-5">
                            {{ $project->excerpt }}
                        </p>
                        @endif
                        <span class="block w-9 h-px bg-[#D15031] mt-6 mb-6" aria-hidden="true"></span>

                        @if($project->description)
                            <div class="font-jost text-sm sm:text-base text-[#212B52]/75 leading-8 whitespace-pre-line">
                                {!! nl2br(e($project->description)) !!}
                            </div>
                        @else
                            <p class="font-jost text-sm text-[#212B52]/45">Aucune description disponible pour ce projet.</p>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-y-6 mt-10 sm:mt-12 border-t border-[#212B52]/10 pt-8">
                        @foreach($qualityItems as $index => $item)
                        <div class="sm:px-5 first:pl-0 xl:border-r xl:border-[#212B52]/10 last:border-r-0">
                            <p class="font-jost text-xs font-bold text-[#D15031] uppercase tracking-[0.16em] mb-2">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</p>
                            <h3 class="font-jost text-sm font-bold text-[#212B52] mb-1">{{ $item['title'] }}</h3>
                            <p class="font-jost text-xs sm:text-sm text-[#212B52]/70 leading-relaxed">{{ $item['text'] }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </article>

            <aside class="space-y-7 lg:sticky lg:top-28">
                <div class="bg-white rounded-[1.45rem] sm:rounded-[1.65rem] p-6 sm:p-7 shadow-[0_18px_55px_rgba(33,43,82,0.08)] border border-[#212B52]/10">
                    <div class="mb-3">
                        <h2 class="font-cinzel text-lg font-bold text-[#212B52] uppercase tracking-wide">Fiche Technique</h2>
                        <p class="font-jost text-xs uppercase tracking-[0.16em] text-[#212B52]/50 font-semibold mt-1">TS Multi-Techniques</p>
                    </div>
                    <div class="h-px w-full bg-[#212B52]/10 mb-2"></div>

                    <div class="divide-y divide-[#212B52]/10 font-jost">
                        @foreach($technicalItems as $item)
                        <div class="flex items-center gap-4 py-3.5 first:pt-2 last:pb-1">
                            <div class="w-11 h-11 rounded-full bg-[#212B52] text-white flex items-center justify-center shrink-0 shadow-sm">
                                <i class="{{ $item['icon'] }} text-base text-white"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs uppercase font-bold text-[#212B52] tracking-[0.12em]">{{ $item['num'] }} — {{ $item['label'] }}</p>
                                <p class="text-sm sm:text-[0.92rem] text-[#212B52]/75 font-normal mt-0.5 truncate">{{ $item['value'] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="relative overflow-hidden bg-[#101B3D] text-white rounded-[1.45rem] sm:rounded-[1.65rem] p-7 sm:p-8 shadow-[0_18px_45px_rgba(16,27,61,0.22)]">
                    <div class="absolute inset-y-0 right-0 w-1/2 border-l border-white/5 opacity-40" aria-hidden="true"></div>
                    <div class="relative">
                        <p class="font-jost text-xs text-[#D15031] font-bold uppercase tracking-[0.18em] mb-4">Devis & conseil</p>
                        <h2 class="font-cinzel text-lg sm:text-xl font-bold uppercase tracking-wide">Un projet similaire ?</h2>
                        <span class="block w-10 h-px bg-[#D15031] mt-4 mb-6" aria-hidden="true"></span>
                        <p class="font-jost text-sm text-white/78 leading-relaxed mb-7">Faites estimer vos travaux de construction ou de rénovation par notre équipe.</p>
                        <a href="{{ route('contact') }}" class="btn-primary w-full">
                            Nous contacter
                        </a>
                        <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-1 xl:grid-cols-3 gap-3 mt-6 text-[0.7rem] font-jost text-white/78">
                            <span>Réponse rapide</span>
                            <span>Devis gratuit</span>
                            <span>Accompagnement dédié</span>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

@if($related->count() > 0)
<section class="py-16 sm:py-24 bg-white">
    <div class="max-w-[88rem] mx-auto px-4 sm:px-6">
        <div class="mb-10 sm:mb-12">
            <div class="flex items-center gap-3 mb-3">
                <span class="w-9 h-px bg-[#D15031]" aria-hidden="true"></span>
                <p class="font-jost text-xs uppercase tracking-[0.16em] text-[#D15031] font-bold">Portfolio</p>
            </div>
            <h2 class="font-cinzel text-2xl sm:text-3xl font-semibold text-[#212B52] uppercase tracking-wide">
                Autres Projets Réalisés
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            @foreach($related as $p)
            <a href="{{ route('projects.show', $p->slug) }}"
               class="group relative overflow-hidden rounded-[1.35rem] aspect-[16/10] block border border-[#212B52]/5 shadow-sm hover:shadow-lg transition-all duration-300 bg-[#212B52]/5">
                @if($p->cover_url)
                    <img src="{{ $p->cover_url }}"
                         alt="{{ $p->title }}"
                         loading="lazy"
                         decoding="async"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                @else
                    <div class="w-full h-full bg-[#212B52]/8"></div>
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent" aria-hidden="true"></div>
                <div class="absolute bottom-0 left-0 p-6 text-white w-full">
                    <p class="text-[10px] text-[#D15031] font-bold uppercase tracking-widest mb-1 font-jost">{{ $p->category?->name ?? 'Projet' }}</p>
                    <h3 class="font-cinzel font-bold text-base uppercase tracking-wide group-hover:text-[#D15031] transition-colors leading-tight">{{ $p->title }}</h3>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
