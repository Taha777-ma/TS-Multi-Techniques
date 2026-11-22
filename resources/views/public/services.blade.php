@extends('public.layout')

@section('content')

{{-- HERO BANNER --}}
<section class="relative pt-32 sm:pt-40 pb-20 sm:pb-28 bg-[#212B52] overflow-hidden">
    {{-- Background Image with overlay --}}
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1600&q=80"
             alt="Construction Marrakech - TS Multi-Techniques"
             loading="lazy"
             decoding="async"
             class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-b from-[#212B52]/90 via-[#212B52]/85 to-[#212B52]/90"></div>
        <div class="absolute inset-0 bg-[radial-gradient(#D15031_1px,transparent_1px)] [background-size:24px_24px] opacity-15 pointer-events-none"></div>
    </div>

    <div class="relative z-10 max-w-[88rem] mx-auto px-4 sm:px-6 text-center">
        <p class="font-jost text-xs sm:text-sm uppercase tracking-[0.25em] text-[#D15031] mb-4 font-semibold">
            TS Multi-Techniques
        </p>
        <h1 class="font-cinzel text-4xl sm:text-5xl lg:text-6xl font-semibold text-white leading-tight tracking-tight max-w-4xl mx-auto mb-6">
            Nos Services & Prestations
        </h1>
        <p class="font-jost text-white/70 text-sm sm:text-base lg:text-lg max-w-2xl mx-auto leading-relaxed">
            De l'étude de faisabilité technique à la livraison de finitions d'exception, découvrez comment nos équipes construisent et rénovent vos ouvrages à Marrakech.
        </p>
    </div>
</section>

{{-- SERVICES LIST --}}
<section class="py-16 sm:py-24 bg-[#F9F7F0]">
    <div class="max-w-[88rem] mx-auto px-4 sm:px-6">

        <div class="flex flex-wrap justify-center gap-8">
            @forelse($services as $index => $service)
            <a href="{{ route('services.show', $service->slug) }}"
               class="group flex flex-col w-full md:w-[calc((100%_-_2rem)/2)] lg:w-[calc((100%_-_4rem)/3)] max-w-[25rem] bg-white rounded-[2rem] overflow-hidden border border-[#212B52]/5 hover:shadow-[0_20px_50px_rgba(33,43,82,0.08)] transition-all duration-500 transform hover:-translate-y-1">

                {{-- Image block --}}
                <div class="aspect-[16/10] bg-[#212B52]/5 relative overflow-hidden shrink-0">


                    @if($service->image)
                        <img src="{{ Storage::url($service->image) }}"
                             alt="{{ $service->title }}"
                             loading="lazy"
                             decoding="async"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-[#212B52]/5">
                            <i class="fa-solid {{ $service->icon ?? 'fa-toolbox' }} text-4xl text-[#D15031]/30 group-hover:scale-110 transition-transform duration-500"></i>
                        </div>
                    @endif

                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-65"></div>
                </div>

                {{-- Text block --}}
                <div class="p-8 flex flex-col justify-between flex-1">
                    <div>
                        <h3 class="font-cinzel text-lg sm:text-xl font-bold text-[#212B52] mb-1 group-hover:text-[#D15031] transition-colors duration-300 uppercase tracking-wide leading-snug">
                            {{ $service->title }}
                        </h3>
                        @if($service->subtitle)
                            <p class="font-jost text-xs uppercase tracking-wider text-[#D15031] font-semibold mb-3">
                                {{ $service->subtitle }}
                            </p>
                        @endif
                        <p class="font-jost text-sm text-[#212B52]/65 leading-relaxed mb-8">
                            {{ Str::limit($service->description, 130) }}
                        </p>
                    </div>

                    <div class="flex items-center gap-2 font-jost text-xs uppercase tracking-wider font-bold text-[#212B52] group-hover:text-[#D15031] transition-colors duration-300">
                        <span>En savoir plus</span>
                        <i class="fa-solid fa-arrow-right text-xs transform group-hover:translate-x-1.5 transition-transform duration-300"></i>
                    </div>
                </div>

            </a>
            @empty
            <div class="w-full text-center py-20 bg-white rounded-[2rem] border border-[#212B52]/5">
                <i class="fa-solid fa-toolbox text-[#D15031]/30 text-5xl mb-4 block"></i>
                <p class="font-jost text-[#212B52]/50 text-base">Aucun service n'est disponible pour le moment.</p>
            </div>
            @endforelse
        </div>

        {{-- BOTTOM CTA --}}
        <div class="mt-16 sm:mt-24 max-w-4xl mx-auto text-center bg-gradient-to-br from-[#212B52] to-[#1B2342] text-white rounded-[2rem] p-8 sm:p-12 shadow-xl relative overflow-hidden">
            <div class="absolute top-[-50%] right-[-30%] w-[60%] h-[150%] rounded-full bg-[#D15031]/10 blur-[80px] pointer-events-none"></div>
            <div class="relative z-10 max-w-2xl mx-auto">
                <h3 class="font-cinzel text-xl sm:text-2xl lg:text-3xl font-semibold mb-4">
                    Vous avez un projet de construction ?
                </h3>
                <p class="font-jost text-white/70 text-sm sm:text-base mb-8 leading-relaxed">
                    Confiez-le à des professionnels. Nos ingénieurs et techniciens étudient votre dossier, vous conseillent et vous remettent un devis détaillé, sans engagement.
                </p>
                <a href="{{ route('contact') }}" class="btn-primary">
                    OBTENIR MON DEVIS GRATUIT
                </a>
            </div>
        </div>

    </div>
</section>

@endsection
