@php
    $footerInstagram = \App\Models\Setting::get('instagram') ?: 'https://www.instagram.com/ts.multitechniques/';
    $footerFacebook = \App\Models\Setting::get('facebook') ?: 'https://www.facebook.com/profile.php?id=61594150618247';
    $footerEmail = trim(\App\Models\Setting::get('site_email') ?? '') ?: 'ts.multitechniques@gmail.com';
    $footerPhone = trim(\App\Models\Setting::get('site_phone') ?? '') ?: '0771272879';
    $footerPhoneLink = preg_replace('/[^\d+]/', '', $footerPhone);
    $footerWhatsapp = trim(\App\Models\Setting::get('site_whatsapp') ?? '') ?: '0771272879';
    $footerAddress = trim(\App\Models\Setting::get('site_address') ?? '') ?: '84 BD MOHAMED ZERKTOUNI RESIDENCE ALICE 1er ETAGE BUREAU N°18 GUELIZ';
    $footerWhatsappLink = preg_replace('/\D+/', '', $footerWhatsapp);
    if (str_starts_with($footerWhatsappLink, '0')) {
        $footerWhatsappLink = '212' . substr($footerWhatsappLink, 1);
    }
@endphp

<div class="bg-[#212B52] text-white mt-12">

    {{-- Main columns padding centered --}}
    <div class="max-w-[88rem] mx-auto px-4 sm:px-6 py-12 sm:py-16 lg:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16">

            {{-- Column 1: Brand Info --}}
            <div class="lg:col-span-5 space-y-4">
                <div>
                    @include('public.partials.logo', ['class' => 'h-16 sm:h-20 lg:h-24 w-auto object-contain'])
                </div>

                <p class="font-jost text-white/70 text-sm leading-relaxed max-w-sm">
                    Entreprise générale de bâtiment à Marrakech. Nous concrétisons vos projets de construction de villas, gros œuvre, second œuvre et rénovations haut de gamme.
                </p>

                {{-- Social Buttons --}}
                <div class="flex gap-2.5 pt-2">
                    @if($footerInstagram)
                    <a href="{{ $footerInstagram }}" target="_blank" rel="noopener noreferrer"
                       class="w-10 h-10 rounded-lg bg-white/10 hover:bg-[#D15031] text-white flex items-center justify-center transition-all duration-300"
                       aria-label="Instagram">
                       <i class="fa-brands fa-instagram text-sm"></i>
                    </a>
                    @endif
                    @if($footerFacebook)
                    <a href="{{ $footerFacebook }}" target="_blank" rel="noopener noreferrer"
                       class="w-10 h-10 rounded-lg bg-white/10 hover:bg-[#D15031] text-white flex items-center justify-center transition-all duration-300"
                       aria-label="Facebook">
                       <i class="fa-brands fa-facebook-f text-sm"></i>
                    </a>
                    @endif
                    @if($footerEmail)
                    <a href="https://mail.google.com/mail/?view=cm&fs=1&to={{ urlencode($footerEmail) }}" target="_blank" rel="noopener noreferrer"
                       class="w-10 h-10 rounded-lg bg-white/10 hover:bg-[#D15031] text-white flex items-center justify-center transition-all duration-300"
                       aria-label="Email">
                       <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                           <path d="M4 6h16v12H4z" stroke-linejoin="round"/>
                           <path d="m4 7 8 6 8-6" stroke-linecap="round" stroke-linejoin="round"/>
                       </svg>
                    </a>
                    @endif
                    @if($footerWhatsappLink)
                    <a href="https://wa.me/{{ $footerWhatsappLink }}" target="_blank" rel="noopener noreferrer"
                       class="w-10 h-10 rounded-lg bg-white/10 hover:bg-[#D15031] text-white flex items-center justify-center transition-all duration-300"
                       aria-label="WhatsApp">
                       <i class="fa-brands fa-whatsapp text-sm"></i>
                    </a>
                    @endif
                </div>
            </div>

            {{-- Columns 2-4 Wrapper --}}
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-8 sm:gap-6">

                {{-- Heading 1: Nos Services --}}
                <div>
                    <p class="font-cinzel text-xs font-bold uppercase tracking-[0.2em] text-white/65 mb-5">
                        Nos Services
                    </p>
                    <ul class="font-jost text-sm space-y-3">
                        <li><a href="{{ route('services.show', 'gros-oeuvre') }}" class="text-white/70 hover:text-[#D15031] transition-colors duration-300">Gros Œuvre</a></li>
                        <li><a href="{{ route('services.show', 'etancheite') }}" class="text-white/70 hover:text-[#D15031] transition-colors duration-300">Étanchéité</a></li>
                        <li><a href="{{ route('services.show', 'second-oeuvre') }}" class="text-white/70 hover:text-[#D15031] transition-colors duration-300">Second Œuvre</a></li>
                        <li><a href="{{ route('services.show', 'coordination-de-projet') }}" class="text-white/70 hover:text-[#D15031] transition-colors duration-300">Coordination de Projet</a></li>
                        <li><a href="{{ route('services.show', 'design-conception') }}" class="text-white/70 hover:text-[#D15031] transition-colors duration-300">Design & Conception</a></li>
                    </ul>
                </div>

                {{-- Heading 2: Navigation --}}
                <div>
                    <p class="font-cinzel text-xs font-bold uppercase tracking-[0.2em] text-white/65 mb-5">
                        Navigation
                    </p>
                    <ul class="font-jost text-sm space-y-3">
                        <li><a href="{{ route('home') }}" class="text-white/70 hover:text-[#D15031] transition-colors duration-300">Accueil</a></li>
                        <li><a href="{{ route('services.index') }}" class="text-white/70 hover:text-[#D15031] transition-colors duration-300">Services</a></li>
                        <li><a href="{{ route('projects.index') }}" class="text-white/70 hover:text-[#D15031] transition-colors duration-300">Projets</a></li>
                        <li><a href="{{ route('blog.index') }}" class="text-white/70 hover:text-[#D15031] transition-colors duration-300">Blog</a></li>
                        <li><a href="{{ route('about') }}" class="text-white/70 hover:text-[#D15031] transition-colors duration-300">À propos</a></li>
                        <li><a href="{{ route('contact') }}" class="text-white/70 hover:text-[#D15031] transition-colors duration-300">Contact</a></li>
                    </ul>
                </div>

                {{-- Heading 3: Contact --}}
                <div>
                    <p class="font-cinzel text-xs font-bold uppercase tracking-[0.2em] text-white/65 mb-5">
                        Contact
                    </p>
                    <ul class="font-jost text-sm text-white/70 space-y-4">
                        <li class="flex items-start gap-2.5">
                            <i class="fa-solid fa-location-dot text-[#D15031] mt-0.5 shrink-0"></i>
                            <span class="leading-relaxed text-xs">
                                {{ $footerAddress }}
                            </span>
                        </li>
                        <li>
                            <a href="https://wa.me/{{ $footerWhatsappLink }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2.5 hover:text-[#D15031] transition-colors duration-300">
                                <i class="fa-brands fa-whatsapp text-[#D15031] shrink-0"></i>
                                <span class="text-xs">{{ $footerWhatsapp }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="tel:{{ $footerPhoneLink }}" class="flex items-center gap-2.5 hover:text-[#D15031] transition-colors duration-300">
                                <i class="fa-solid fa-phone text-[#D15031] shrink-0"></i>
                                <span class="text-xs">{{ $footerPhone }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://mail.google.com/mail/?view=cm&fs=1&to={{ urlencode($footerEmail) }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2.5 hover:text-[#D15031] transition-colors duration-300">
                                <i class="fa-solid fa-envelope text-[#D15031] shrink-0"></i>
                                <span class="text-xs break-all">{{ $footerEmail }}</span>
                            </a>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </div>

    {{-- Integrated Bottom Rights Banner --}}
    <div class="bg-[#19213D] py-5 px-4 text-center text-xs text-white/65 border-t border-white/5 font-jost tracking-wider">
        TS Multi-Techniques © {{ date('Y') }} — All Rights Reserved · Designed & Developed by Mohamed Taha El Aomari
    </div>

</div>
