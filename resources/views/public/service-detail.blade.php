@extends('public.layout')

@section('content')

<section class="pt-32 sm:pt-40 pb-16 sm:pb-24 bg-[#F9F7F0]">
    <div class="max-w-[80rem] mx-auto px-4 sm:px-6">

        {{-- Breadcrumbs & Back link --}}
        <div class="flex items-center justify-between mb-8 pb-4 border-b border-[#212B52]/5">
            <nav class="flex items-center gap-2 text-xs text-[#212B52]/50 font-jost" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-[#D15031] transition-colors">Accueil</a>
                <span>&gt;</span>
                <a href="{{ route('services.index') }}" class="hover:text-[#D15031] transition-colors">Services</a>
                <span>&gt;</span>
                <span class="text-[#212B52]/80 font-medium">{{ $service->title }}</span>
            </nav>
            <a href="{{ route('services.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold font-jost uppercase tracking-wider text-[#212B52] hover:text-[#D15031] transition-colors duration-300">
                <i class="fa-solid fa-arrow-left text-[10px]"></i>
                <span>Tous les services</span>
            </a>
        </div>

        {{-- Split Layout --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">

            {{-- Left Side: Beautiful Rounded Image --}}
            <div class="lg:col-span-6">
                <div class="rounded-[2.25rem] overflow-hidden shadow-[0_15px_40px_rgba(33,43,82,0.08)] border border-[#212B52]/5 aspect-[4/3] bg-[#212B52]/5 relative">
                    @if($service->image)
                        <img src="{{ Storage::url($service->image) }}"
                             alt="{{ $service->title }}"
                             loading="lazy"
                             decoding="async"
                             class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fa-solid {{ $service->icon ?? 'fa-toolbox' }} text-6xl text-[#D15031]/30"></i>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Right Side: Service Information --}}
            <div class="lg:col-span-6 space-y-6">
                <div>
                    <span class="font-jost text-xs uppercase tracking-[0.2em] text-[#D15031] font-semibold block mb-2">
                        Prestation Technique
                    </span>
                    <h1 class="font-cinzel text-3xl sm:text-4xl lg:text-5xl font-semibold text-[#212B52] leading-tight tracking-tight uppercase">
                        {{ $service->title }}
                    </h1>
                    @if($service->subtitle)
                        <p class="font-jost text-base sm:text-lg text-[#212B52]/70 font-medium mt-2">
                            {{ $service->subtitle }}
                        </p>
                    @endif
                </div>

                {{-- Description text --}}
                <div class="font-jost text-sm sm:text-base text-[#212B52]/70 leading-relaxed whitespace-pre-line">
                    {!! nl2br(e($service->description)) !!}
                </div>

                {{-- Guarantee list --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 py-4 border-y border-[#212B52]/5 font-jost text-xs text-[#212B52]/60">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-[#D15031]"></i>
                        <span>Étude technique approfondie</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-[#D15031]"></i>
                        <span>Respect du cahier des charges</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-[#D15031]"></i>
                        <span>Garantie décennale et assurances</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-[#D15031]"></i>
                        <span>Équipe qualifiée & suivi de chantier</span>
                    </div>
                </div>

                {{-- CTA button --}}
                <div class="pt-2">
                    <a href="{{ route('contact') }}" class="btn-primary">
                        Demander un devis personnalisé
                    </a>
                </div>
            </div>

        </div>

    </div>
</section>

@endsection
