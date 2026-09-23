@php
    $isHome = request()->routeIs('home');
    $navLinks = [
        ['label' => 'Accueil', 'route' => 'home', 'match' => 'home', 'icon' => 'fa-house'],
        ['label' => 'Services', 'route' => 'services.index', 'match' => 'services*', 'icon' => 'fa-toolbox'],
        ['label' => 'Projets', 'route' => 'projects.index', 'match' => 'projects*', 'icon' => 'fa-building'],
        ['label' => 'Blog', 'route' => 'blog.index', 'match' => 'blog*', 'icon' => 'fa-newspaper'],
        ['label' => 'À propos', 'route' => 'about', 'match' => 'about', 'icon' => 'fa-circle-info'],
        ['label' => 'Contact', 'route' => 'contact', 'match' => 'contact', 'icon' => 'fa-envelope'],
    ];
@endphp

<div
    x-data="{ scrolled: @js(!$isHome), isHome: @js($isHome) }"
    x-init="
        const onScroll = () => { scrolled = !isHome || window.scrollY > 40 };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    "
>
        {{-- Logo centré mobile — visible uniquement en haut, disparaît au scroll --}}
        <div
        x-show="!scrolled"
        class="lg:hidden fixed top-0 left-0 right-0 z-40 flex justify-center pt-4 pointer-events-none"
    >
        <a href="{{ route('home') }}" class="pointer-events-auto focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#D15031] focus-visible:ring-offset-2 rounded-sm">
            @include('public.partials.logo', ['class' => 'h-16 w-auto'])
        </a>
    </div>

    {{-- État NON scrollé : header pleine largeur, logo centré au-dessus de la nav --}}
    <header
    x-show="!scrolled"
    class="hidden lg:block fixed top-0 left-0 right-0 z-40 bg-transparent"
>
        <div class="flex flex-col items-center px-4 sm:px-10 py-4 sm:py-6">
            <a href="{{ route('home') }}" class="shrink-0 mb-4 sm:mb-6 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#D15031] focus-visible:ring-offset-2 rounded-sm">
                @include('public.partials.logo', ['class' => 'h-16 w-auto sm:h-20 lg:h-24'])
            </a>

            <nav class="hidden lg:flex items-center gap-8 xl:gap-10" aria-label="Navigation principale">
                @foreach($navLinks as $link)
                <a href="{{ route($link['route']) }}"
                   class="font-jost text-xs uppercase tracking-[0.14em] font-bold text-white/85 hover:text-[#D15031] transition-colors duration-300 {{ request()->routeIs($link['match']) ? 'text-[#D15031]' : '' }}">
                    {{ $link['label'] }}
                </a>
                @endforeach
            </nav>
        </div>
    </header>

    {{-- État SCROLLÉ : pilule flottante centrée (desktop) --}}
    <header
    x-show="scrolled"
    x-cloak
    class="hidden lg:flex fixed top-4 sm:top-6 left-0 right-0 z-40 justify-center px-4"
>
    <div class="flex items-center gap-6 xl:gap-8 bg-[#212B52]/85 backdrop-blur-md border border-white/10 rounded-full shadow-[0_8px_30px_rgba(0,0,0,0.25)] px-6 sm:px-10 py-2.5 sm:py-3 w-full max-w-fit">
        <nav class="hidden lg:flex items-center gap-6 xl:gap-8" aria-label="Navigation principale">
                @foreach($navLinks as $link)
                <a href="{{ route($link['route']) }}"
                   class="font-jost text-xs uppercase tracking-[0.14em] font-bold text-white/85 hover:text-[#D15031] transition-colors duration-300 {{ request()->routeIs($link['match']) ? 'text-[#D15031]' : '' }}">
                    {{ $link['label'] }}
                </a>
                @endforeach
            </nav>
        </div>
    </header>

    {{-- Bottom nav bar — mobile / tablette uniquement --}}
    <nav
        class="lg:hidden fixed bottom-0 left-0 right-0 z-50 bg-[#212B52] border-t border-white/10"
        style="padding-bottom: env(safe-area-inset-bottom);"
        aria-label="Navigation mobile"
    >
        <ul class="grid grid-cols-6">
            @foreach($navLinks as $link)
            <li class="relative">
                <a href="{{ route($link['route']) }}"
                   class="flex flex-col items-center justify-center gap-1 py-2.5 {{ request()->routeIs($link['match']) ? 'text-[#D15031]' : 'text-white/75' }}">
                    <i class="fa-solid {{ $link['icon'] }} text-base"></i>
                    <span class="font-jost text-[9px] uppercase tracking-wide leading-none font-bold">{{ $link['label'] }}</span>
                </a>
                @if(request()->routeIs($link['match']))
                <span class="absolute top-0 left-1/2 -translate-x-1/2 w-8 h-[2px] bg-[#D15031] rounded-full"></span>
                @endif
            </li>
            @endforeach
        </ul>
    </nav>
</div>

<style>
    @media (max-width: 1023px) {
        body {
            padding-bottom: calc(4.25rem + env(safe-area-inset-bottom));
        }
    }
</style>
