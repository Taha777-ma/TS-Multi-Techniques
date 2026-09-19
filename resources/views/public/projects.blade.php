@extends('public.layout')

@section('content')

{{-- HERO BANNER --}}
<section class="relative pt-32 sm:pt-40 pb-20 sm:pb-24 bg-[#212B52] overflow-hidden text-white">
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=80"
             alt="Villas Marrakech - TS Multi-Techniques"
             loading="lazy"
             decoding="async"
             class="w-full h-full object-cover opacity-15">
        <div class="absolute inset-0 bg-gradient-to-b from-[#212B52]/90 via-[#212B52]/80 to-[#212B52]/95"></div>
        <div class="absolute inset-0 bg-[radial-gradient(#D15031_1px,transparent_1px)] [background-size:24px_24px] opacity-10 pointer-events-none"></div>
    </div>

    <div class="relative z-10 max-w-[88rem] mx-auto px-4 sm:px-6 text-center">
        <p class="font-jost text-xs sm:text-sm uppercase tracking-[0.25em] text-[#D15031] mb-4 font-semibold">
            Notre Portfolio
        </p>
        <h1 class="font-cinzel text-4xl sm:text-5xl lg:text-6xl font-semibold text-white leading-tight tracking-tight max-w-4xl mx-auto mb-6">
            Nos Projets Réalisés
        </h1>
        <p class="font-jost text-white/70 text-sm sm:text-base lg:text-lg max-w-2xl mx-auto leading-relaxed">
            Découvrez nos chantiers de construction de villas individuelles, projets de gros œuvre et rénovations d'exception menés à Marrakech et au Maroc.
        </p>
    </div>
</section>

{{-- PROJECTS LISTING --}}
<section class="py-16 sm:py-24 bg-[#F9F7F0]">
    <div class="max-w-[88rem] mx-auto px-4 sm:px-6">

        {{-- Filtres catégories --}}
        @if($categories->count() > 0)
        <div class="flex flex-wrap gap-2.5 mb-10 justify-center">
            <a href="{{ route('projects.index') }}"
               class="px-5 py-2.5 rounded-full text-xs font-bold uppercase tracking-wider font-jost transition-all duration-300 shadow-sm
                      {{ !request('category') ? 'text-white bg-[#D15031]' : 'text-[#212B52] bg-white border border-[#212B52]/10 hover:border-[#D15031]' }}">
                Tous
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('projects.index', ['category' => $cat->slug]) }}"
               class="px-5 py-2.5 rounded-full text-xs font-bold uppercase tracking-wider font-jost transition-all duration-300 shadow-sm
                      {{ request('category') == $cat->slug ? 'text-white bg-[#D15031]' : 'text-[#212B52] bg-white border border-[#212B52]/10 hover:border-[#D15031]' }}">
                {{ $cat->name }}
            </a>
            @endforeach
        </div>
        @endif

        {{-- Grille projets --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            @forelse($projects as $project)
            <a href="{{ route('projects.show', $project->slug) }}"
               class="group relative overflow-hidden rounded-[2rem] aspect-[16/10] block border border-[#212B52]/5 shadow-md hover:shadow-xl transition-all duration-500 transform hover:-translate-y-1">

                @if($project->cover_url)
                    <img src="{{ $project->cover_url }}"
                         alt="{{ $project->title }}"
                         loading="lazy"
                         decoding="async"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                @else
                    <div class="w-full h-full bg-[#212B52]/10 flex items-center justify-center">
                        <i class="fa-solid fa-building text-4xl text-[#212B52]/20"></i>
                    </div>
                @endif

                {{-- Overlay --}}
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>

                {{-- Text Content --}}
                <div class="absolute bottom-0 left-0 p-6 sm:p-8 text-white w-full">
                    <p class="text-xs text-[#D15031] font-bold uppercase tracking-widest mb-1.5 font-jost">{{ $project->category?->name ?? 'Projet' }}</p>
                    <h2 class="font-cinzel font-bold text-lg sm:text-xl uppercase tracking-wide leading-tight group-hover:text-[#D15031] transition-colors duration-300">{{ $project->title }}</h2>
                    @if($project->location)
                        <p class="text-white/70 text-xs font-jost mt-2 flex items-center gap-1.5">
                            <i class="fa-solid fa-location-dot text-[#D15031]"></i>
                            <span>{{ $project->location }}</span>
                        </p>
                    @endif
                </div>
            </a>
            @empty
            <div class="col-span-full text-center py-20 bg-white rounded-[2rem] border border-[#212B52]/5">
                <i class="fa-solid fa-building text-5xl text-[#D15031]/20 mb-4 block"></i>
                <p class="font-jost text-[#212B52]/50 text-base">Aucun projet trouvé dans cette catégorie.</p>
            </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($projects->hasPages())
        <div class="mt-16 flex justify-center projects-pagination">
            {{ $projects->links() }}
        </div>
        @endif

    </div>
</section>

<style>
    .projects-pagination {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        padding-bottom: 0.25rem;
    }

    .projects-pagination nav {
        display: flex;
        justify-content: center;
        min-width: min(100%, max-content);
    }

    .projects-pagination nav > div {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 0.25rem;
    }
</style>

@endsection
