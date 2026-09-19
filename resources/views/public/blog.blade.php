@extends('public.layout')

@section('content')

{{-- HERO BANNER --}}
<section class="relative pt-32 sm:pt-40 pb-20 sm:pb-24 bg-[#212B52] overflow-hidden text-white">
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=80"
             alt="Conseils construction et renovation - TS Multi-Techniques"
             loading="lazy"
             decoding="async"
             class="w-full h-full object-cover opacity-20">
        <div class="absolute inset-0 bg-gradient-to-b from-[#212B52]/90 via-[#212B52]/82 to-[#212B52]/95"></div>
        <div class="absolute inset-0 bg-[radial-gradient(#D15031_1px,transparent_1px)] [background-size:24px_24px] opacity-10 pointer-events-none"></div>
    </div>

    <div class="relative z-10 max-w-[88rem] mx-auto px-4 sm:px-6 text-center">
        <p class="font-jost text-xs sm:text-sm uppercase tracking-[0.25em] text-[#D15031] mb-4 font-semibold">
            Actualites & Conseils
        </p>
        <h1 class="font-cinzel text-4xl sm:text-5xl lg:text-6xl font-semibold text-white leading-tight tracking-tight max-w-4xl mx-auto mb-6">
            Le Blog Construction
        </h1>
        <p class="font-jost text-white/70 text-sm sm:text-base lg:text-lg max-w-2xl mx-auto leading-relaxed">
            Guides pratiques, inspirations techniques et conseils de chantier pour mieux preparer vos projets de construction, renovation et amenagement a Marrakech.
        </p>
    </div>
</section>

{{-- BLOG LISTING --}}
<section class="py-16 sm:py-24 bg-[#F9F7F0]">
    <div class="max-w-[88rem] mx-auto px-4 sm:px-6">

        {{-- Filtres categories --}}
        @if($categories->count() > 0)
        <div class="flex flex-wrap gap-2.5 mb-10 justify-center">
            <a href="{{ route('blog.index') }}"
               class="px-5 py-2.5 rounded-full text-xs font-bold uppercase tracking-wider font-jost transition-all duration-300 shadow-sm
                      {{ !request('category') ? 'text-white bg-[#D15031]' : 'text-[#212B52] bg-white border border-[#212B52]/10 hover:border-[#D15031]' }}">
                Tous
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('blog.index', ['category' => $cat->slug]) }}"
               class="px-5 py-2.5 rounded-full text-xs font-bold uppercase tracking-wider font-jost transition-all duration-300 shadow-sm
                      {{ request('category') == $cat->slug ? 'text-white bg-[#D15031]' : 'text-[#212B52] bg-white border border-[#212B52]/10 hover:border-[#D15031]' }}">
                {{ $cat->name }}
            </a>
            @endforeach
        </div>
        @endif

        {{-- Articles grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            @forelse($posts as $post)
            <a href="{{ route('blog.show', $post->slug) }}"
               class="group flex flex-col bg-white rounded-[2rem] overflow-hidden border border-[#212B52]/5 hover:shadow-[0_20px_50px_rgba(33,43,82,0.08)] transition-all duration-500 transform hover:-translate-y-1">

                {{-- Image block --}}
                <div class="aspect-[16/10] bg-[#212B52]/5 relative overflow-hidden shrink-0">
                    @if($post->cover_image)
                        <img src="{{ Storage::url($post->cover_image) }}"
                             alt="{{ $post->title }}"
                             loading="lazy"
                             decoding="async"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-[#212B52]/5">
                            <i class="fa-solid fa-newspaper text-4xl text-[#D15031]/30 group-hover:scale-110 transition-transform duration-500"></i>
                        </div>
                    @endif

                    <div class="absolute inset-0 bg-gradient-to-t from-black/45 via-transparent to-transparent opacity-70"></div>

                    @if($post->category)
                        <span class="absolute left-5 top-5 px-3 py-1.5 rounded-full bg-[#D15031] text-white text-[0.68rem] font-jost font-bold uppercase tracking-wider shadow-md">
                            {{ $post->category->name }}
                        </span>
                    @endif
                </div>

                {{-- Text block --}}
                <div class="p-8 flex flex-col justify-between flex-1">
                    <div>
                        @if($post->published_at)
                            <p class="font-jost text-xs uppercase tracking-widest font-bold text-[#D15031] mb-3">
                                {{ $post->published_at->format('d M Y') }}
                            </p>
                        @endif

                        <h2 class="font-cinzel text-lg sm:text-xl font-bold text-[#212B52] mb-3 group-hover:text-[#D15031] transition-colors duration-300 uppercase tracking-wide leading-snug line-clamp-2">
                            {{ $post->title }}
                        </h2>

                        @if($post->excerpt)
                            <p class="font-jost text-sm text-[#212B52]/65 leading-relaxed mb-8 line-clamp-3">
                                {{ $post->excerpt }}
                            </p>
                        @endif
                    </div>

                    <div class="flex items-center gap-2 font-jost text-xs uppercase tracking-wider font-bold text-[#212B52] group-hover:text-[#D15031] transition-colors duration-300">
                        <span>Lire l'article</span>
                        <i class="fa-solid fa-arrow-right text-xs transform group-hover:translate-x-1.5 transition-transform duration-300"></i>
                    </div>
                </div>
            </a>
            @empty
            <div class="col-span-full text-center py-20 bg-white rounded-[2rem] border border-[#212B52]/5">
                <i class="fa-solid fa-newspaper text-5xl text-[#D15031]/20 mb-4 block"></i>
                <p class="font-jost text-[#212B52]/50 text-base">Aucun article n'est disponible pour le moment.</p>
            </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($posts->hasPages())
        <div class="mt-16 flex justify-center blog-pagination">
            {{ $posts->links() }}
        </div>
        @endif

    </div>
</section>

<style>
    .blog-pagination {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        padding-bottom: 0.25rem;
    }

    .blog-pagination nav {
        display: flex;
        justify-content: center;
        min-width: min(100%, max-content);
    }

    .blog-pagination nav > div {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 0.25rem;
    }
</style>

@endsection
