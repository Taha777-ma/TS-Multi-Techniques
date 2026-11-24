@extends('public.layout')

@section('content')

<section class="relative pt-32 sm:pt-40 pb-16 sm:pb-24 bg-[#F9F7F0] overflow-hidden">
    <div class="absolute inset-x-0 top-20 text-center pointer-events-none select-none" aria-hidden="true">
        <span class="font-cinzel text-[6rem] sm:text-[10rem] lg:text-[14rem] font-bold uppercase text-[#212B52]/[0.025] leading-none">
            Blog
        </span>
    </div>

    <div class="relative max-w-[80rem] mx-auto px-4 sm:px-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-12">
            <a href="{{ route('blog.index') }}"
               class="inline-flex items-center gap-2 font-jost text-xs font-bold uppercase tracking-wider text-[#212B52]/55 hover:text-[#D15031] transition-colors duration-300">
                <i class="fa-solid fa-arrow-left text-[10px]" aria-hidden="true"></i>
                <span>Retour au blog</span>
            </a>

            <p class="font-jost text-xs font-bold uppercase tracking-[0.2em] text-[#212B52]/45">
                {{ $post->category?->name ?? 'Article Construction' }}
            </p>
        </div>

        {{-- Editorial header --}}
        <header class="max-w-4xl mx-auto text-center mb-10 sm:mb-14">
            <div class="mx-auto mb-5 flex h-14 w-14 items-center justify-center">
                <img src="{{ asset('images/ts-logo.png') }}" alt="TS Multi-Techniques - Entreprise de construction à Marrakech" loading="lazy" decoding="async" class="h-10 w-10 opacity-80 object-contain">
            </div>

            <p class="font-jost text-xs uppercase tracking-[0.26em] text-[#D15031] font-semibold mb-5">
                Soufyan Baraka
            </p>

            <h1 class="font-cinzel text-4xl sm:text-5xl lg:text-6xl font-semibold text-[#212B52] leading-[1.05] tracking-tight">
                {{ $post->title }}
            </h1>

            @if($post->published_at)
                <p class="font-jost text-xs sm:text-sm text-[#212B52]/45 mt-7">
                    {{ $post->published_at->format('d M Y') }}
                </p>
            @endif

            <div class="w-14 h-px bg-[#D15031] mx-auto mt-8"></div>

            @if($post->excerpt)
                <p class="font-jost text-sm sm:text-base text-[#212B52]/65 leading-relaxed max-w-2xl mx-auto mt-8">
                    {{ $post->excerpt }}
                </p>
            @endif
        </header>

        {{-- Main image --}}
        <div class="max-w-5xl mx-auto mb-10 sm:mb-14">
            <div class="aspect-[16/9] bg-white overflow-hidden border border-[#212B52]/5 shadow-[0_18px_50px_rgba(33,43,82,0.08)]">
                @if($post->cover_image)
                    <img src="{{ Storage::url($post->cover_image) }}"
                         alt="{{ $post->title }}"
                         loading="lazy"
                         decoding="async"
                         class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center bg-[#212B52]/5">
                        <i class="fa-solid fa-helmet-safety text-6xl text-[#D15031]/30" aria-hidden="true"></i>
                    </div>
                @endif
            </div>
        </div>

        {{-- Article body --}}
        <article class="max-w-3xl mx-auto">
            @if($post->content)
                <div class="post-article font-jost text-sm sm:text-base text-[#212B52]/80 leading-relaxed sm:leading-[1.68]">
                    {!! nl2br(e($post->content)) !!}
                </div>
            @else
                <p class="font-jost text-[#212B52]/45 text-center py-10">Contenu indisponible pour cet article.</p>
            @endif
        </article>

        {{-- Footer actions --}}
        <div class="max-w-3xl mx-auto mt-14 sm:mt-16">
            <div class="w-14 h-px bg-[#D15031] mx-auto mb-8"></div>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6 border-y border-[#212B52]/10 py-6">
                <div>
                    <p class="font-jost text-[10px] uppercase tracking-[0.22em] text-[#212B52]/45 font-bold mb-1">
                        Entreprise
                    </p>
                    <p class="font-cinzel text-sm font-bold uppercase tracking-wide text-[#212B52]">
                        TS Multi-Techniques
                    </p>
                </div>

                <div class="flex items-center gap-2.5">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="post-share-link"
                       aria-label="Partager sur Facebook">
                        <i class="fa-brands fa-facebook-f" aria-hidden="true"></i>
                    </a>
                    <a href="https://www.linkedin.com/shareArticle?url={{ urlencode(url()->current()) }}&title={{ urlencode($post->title) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="post-share-link"
                       aria-label="Partager sur LinkedIn">
                        <i class="fa-brands fa-linkedin-in" aria-hidden="true"></i>
                    </a>
                    <a href="https://wa.me/?text={{ urlencode($post->title . ' ' . url()->current()) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="post-share-link"
                       aria-label="Partager sur WhatsApp">
                        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

            <div class="mt-10 text-center">
                <a href="{{ route('contact') }}"
                   class="inline-flex items-center gap-2 font-jost text-xs font-bold uppercase tracking-wider text-[#212B52] hover:text-[#D15031] transition-colors duration-300">
                    <span>Demander un avis technique</span>
                    <i class="fa-solid fa-arrow-right text-[10px]" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Articles similaires --}}
@if($related->count() > 0)
<section class="py-16 sm:py-24 bg-[#F9F7F0]">
    <div class="max-w-[80rem] mx-auto px-4 sm:px-6">
        <div class="text-center mb-10 sm:mb-12">
            <p class="font-jost text-xs uppercase tracking-widest text-[#D15031] font-semibold mb-3">Notre blog</p>
            <h2 class="font-cinzel text-2xl sm:text-3xl font-semibold text-[#212B52] uppercase tracking-wide">
                Articles Similaires
            </h2>
        </div>

        <div class="flex flex-wrap justify-center gap-6 sm:gap-8">
            @foreach($related as $p)
            <a href="{{ route('blog.show', $p->slug) }}"
               class="group flex flex-col w-full md:w-[calc((100%_-_2rem)/2)] lg:w-[calc((100%_-_4rem)/3)] max-w-[25rem] bg-white rounded-[2rem] overflow-hidden border border-[#212B52]/5 hover:shadow-[0_20px_50px_rgba(33,43,82,0.08)] transition-all duration-500 transform hover:-translate-y-1">
                <div class="aspect-[16/10] bg-[#212B52]/5 relative overflow-hidden shrink-0">
                    @if($p->cover_image)
                        <img src="{{ Storage::url($p->cover_image) }}"
                             alt="{{ $p->title }}"
                             loading="lazy"
                             decoding="async"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-[#212B52]/5">
                            <i class="fa-solid fa-newspaper text-4xl text-[#D15031]/30" aria-hidden="true"></i>
                        </div>
                    @endif
                </div>

                <div class="p-7 flex flex-col justify-between flex-1">
                    <div>
                        <p class="font-jost text-xs uppercase tracking-widest font-bold text-[#D15031] mb-3">
                            {{ $p->category?->name ?? 'Article' }}
                        </p>
                        <h3 class="font-cinzel text-base sm:text-lg font-bold text-[#212B52] group-hover:text-[#D15031] transition-colors uppercase tracking-wide leading-snug line-clamp-2">
                            {{ $p->title }}
                        </h3>
                    </div>
                    <div class="flex items-center gap-2 font-jost text-xs uppercase tracking-wider font-bold text-[#212B52] group-hover:text-[#D15031] transition-colors duration-300 mt-6">
                        <span>Lire l'article</span>
                        <i class="fa-solid fa-arrow-right text-xs transform group-hover:translate-x-1.5 transition-transform duration-300" aria-hidden="true"></i>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<style>
    .post-article {
        line-height: 1.68;
    }

    .post-article h2,
    .post-article h3 {
        font-family: 'Cinzel', serif;
        color: #212B52;
        font-weight: 700;
        line-height: 1.25;
        text-transform: uppercase;
        letter-spacing: 0;
        text-align: center;
    }

    .post-article h2 {
        font-size: 1.45rem;
        margin-top: 2.4rem;
        margin-bottom: 1rem;
    }

    .post-article h3 {
        font-size: 1.15rem;
        margin-top: 2rem;
        margin-bottom: 0.85rem;
    }

    .post-article p {
        margin-bottom: 1.2rem;
    }

    .post-article blockquote {
        max-width: 38rem;
        margin: 2.75rem auto;
        font-family: 'Cinzel', serif;
        color: #212B52;
        font-size: 1.35rem;
        font-weight: 600;
        line-height: 1.45;
        text-align: center;
    }

    .post-share-link {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 2.35rem;
        height: 2.35rem;
        border-radius: 9999px;
        border: 1px solid rgba(33, 43, 82, 0.12);
        color: #212B52;
        font-size: 0.8rem;
        transition: transform 0.3s ease, color 0.3s ease, border-color 0.3s ease;
    }

    .post-share-link:hover {
        transform: translateY(-2px);
        color: #D15031;
        border-color: rgba(209, 80, 49, 0.45);
    }

    @media (min-width: 640px) {
        .post-article h2 {
            font-size: 1.85rem;
        }

        .post-article h3 {
            font-size: 1.35rem;
        }

        .post-article blockquote {
            font-size: 1.65rem;
        }
    }
</style>

@endsection
