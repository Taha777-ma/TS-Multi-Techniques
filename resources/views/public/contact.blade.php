@extends('public.layout')

@section('content')

@php
    $siteEmail = trim(\App\Models\Setting::get('site_email') ?? '') ?: 'ts.multitechniques@gmail.com';
    $sitePhone = trim(\App\Models\Setting::get('site_phone') ?? '') ?: '+212 7 71 27 28 79';
    $siteAddress = trim(\App\Models\Setting::get('site_address') ?? '') ?: '84 BD MOHAMED ZERKTOUNI RESIDENCE ALICE 1er ETAGE BUREAU N°18 GUELIZ';

    $contactCards = [
        ['label' => 'Téléphone', 'value' => $sitePhone, 'href' => 'tel:' . preg_replace('/[^\d+]/', '', $sitePhone)],
        ['label' => 'Email', 'value' => $siteEmail, 'href' => 'https://mail.google.com/mail/?view=cm&fs=1&to=' . urlencode($siteEmail), 'target' => '_blank'],
        ['label' => 'Adresse', 'value' => $siteAddress, 'href' => null],
        ['label' => 'Horaires', 'value' => 'Lun - Sam : 9h00 - 18h00', 'href' => null],
    ];

    $subjects = [
        'Demande de devis',
        'Construction de villa',
        'Rénovation',
        'Gros œuvre',
        'Second œuvre',
        'Travaux techniques',
        'Autre',
    ];
@endphp

<section class="pt-28 sm:pt-36 pb-16 sm:pb-24 bg-[#F8F6F0]">
    <div class="max-w-[88rem] mx-auto px-4 sm:px-6">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-end mb-10 sm:mb-14">
            <div class="lg:col-span-7">
                <div class="flex items-center gap-3 mb-4">
                    <span class="w-10 h-px bg-[#D15031]" aria-hidden="true"></span>
                    <p class="font-jost text-xs uppercase tracking-[0.2em] text-[#D15031] font-bold">Contact</p>
                </div>
                <h1 class="font-cinzel text-3xl sm:text-5xl lg:text-6xl font-semibold text-[#212B52] leading-tight uppercase tracking-tight">
                    Parlons de votre projet de construction
                </h1>
            </div>
            <div class="lg:col-span-5">
                <p class="font-jost text-base sm:text-lg text-[#212B52]/65 leading-relaxed lg:pb-2">
                    Construction, rénovation, gros œuvre, second œuvre ou travaux techniques : décrivez votre besoin et notre équipe vous répond rapidement pour cadrer les prochaines étapes.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
            <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-28">
                <div class="bg-[#101B3D] text-white rounded-[1.65rem] p-7 sm:p-8 shadow-[0_22px_55px_rgba(16,27,61,0.20)] overflow-hidden relative">
                    <div class="absolute inset-y-0 right-0 w-1/2 border-l border-white/5 opacity-50" aria-hidden="true"></div>
                    <div class="relative">
                        <p class="font-jost text-xs uppercase tracking-[0.2em] text-[#D15031] font-bold mb-4">TS Multi-Techniques</p>
                        <h2 class="font-cinzel text-xl sm:text-2xl font-semibold uppercase tracking-wide leading-tight mb-5">
                            Une réponse claire pour démarrer votre chantier
                        </h2>
                        <p class="font-jost text-sm text-white/70 leading-relaxed">
                            Nous analysons votre demande, la localisation, les contraintes techniques et le niveau de finition attendu afin de vous orienter avec précision.
                        </p>
                    </div>
                </div>

                <div class="bg-white rounded-[1.65rem] p-6 sm:p-7 border border-[#212B52]/6 shadow-[0_14px_38px_rgba(33,43,82,0.07)]">
                    <h2 class="font-cinzel text-lg font-bold text-[#212B52] uppercase tracking-wide">Coordonnées</h2>
                    <span class="block w-10 h-px bg-[#D15031] mt-3 mb-4" aria-hidden="true"></span>

                    <div class="divide-y divide-[#212B52]/10">
                        @foreach($contactCards as $item)
                            @if($item['href'])
                                <a href="{{ $item['href'] }}" @if(isset($item['target'])) target="{{ $item['target'] }}" rel="noopener noreferrer" @endif class="block py-4 group">
                                    <p class="font-jost text-[0.7rem] uppercase tracking-[0.16em] text-[#212B52]/42 font-bold">{{ $item['label'] }}</p>
                                    <p class="font-jost text-sm sm:text-base text-[#212B52] font-bold mt-1 group-hover:text-[#D15031] transition-colors">{{ $item['value'] }}</p>
                                </a>
                            @else
                                <div class="py-4">
                                    <p class="font-jost text-[0.7rem] uppercase tracking-[0.16em] text-[#212B52]/42 font-bold">{{ $item['label'] }}</p>
                                    <p class="font-jost text-sm sm:text-base text-[#212B52] font-bold mt-1">{{ $item['value'] }}</p>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div class="bg-white rounded-[1.65rem] p-6 sm:p-7 border border-[#212B52]/6 shadow-[0_14px_38px_rgba(33,43,82,0.07)]">
                    <p class="font-jost text-xs uppercase tracking-[0.18em] text-[#D15031] font-bold mb-3">Avant le rendez-vous</p>
                    <ul class="font-jost text-sm text-[#212B52]/65 leading-relaxed space-y-3">
                        <li>Surface approximative du projet</li>
                        <li>Localisation du chantier</li>
                        <li>Type de travaux souhaités</li>
                        <li>Délai ou urgence de réalisation</li>
                    </ul>
                </div>
            </aside>

            <div class="lg:col-span-8">
                <div class="bg-white rounded-[1.65rem] p-6 sm:p-8 lg:p-10 border border-[#212B52]/6 shadow-[0_22px_55px_rgba(33,43,82,0.09)]">
                    @if(session('success'))
                    <div class="mb-6 rounded-2xl bg-[#D15031]/10 border border-[#D15031]/25 px-5 py-4 font-jost text-sm text-[#212B52]">
                        {{ session('success') }}
                    </div>
                    @endif

                    <form method="POST" action="{{ route('contact.send') }}">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="name" class="contact-label">Nom complet *</label>
                                <input id="name" type="text" name="name" value="{{ old('name') }}" required
                                       placeholder="Votre nom"
                                       class="contact-field">
                                @error('name') <p class="contact-error">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="email" class="contact-label">Email *</label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                       placeholder="votre@email.com"
                                       class="contact-field">
                                @error('email') <p class="contact-error">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="phone" class="contact-label">Téléphone</label>
                                <input id="phone" type="tel" name="phone" value="{{ old('phone') }}"
                                       placeholder="+212 6 XX XX XX XX"
                                       class="contact-field">
                            </div>

                            <div>
                                <label for="subject" class="contact-label">Type de demande</label>
                                <select id="subject" name="subject" class="contact-field">
                                    <option value="">Choisir un sujet</option>
                                    @foreach($subjects as $subject)
                                        <option value="{{ $subject }}" @selected(old('subject') === $subject)>{{ $subject }}</option>
                                    @endforeach
                                </select>
                                @error('subject') <p class="contact-error">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="mt-5">
                            <label for="message" class="contact-label">Message *</label>
                            <textarea id="message" name="message" rows="7" required
                                      placeholder="Décrivez votre projet : type de travaux, surface, localisation, état actuel, délai souhaité..."
                                      class="contact-field resize-none">{{ old('message') }}</textarea>
                            @error('message') <p class="contact-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="mt-7 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <p class="font-jost text-xs sm:text-sm text-[#212B52]/48 leading-relaxed max-w-md">
                                Vos informations restent confidentielles et servent uniquement à répondre à votre demande.
                            </p>
                            <button type="submit" class="btn-primary">
                                Envoyer le message
                            </button>
                        </div>
                    </form>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-8">
                    <article class="bg-[#F8F6F0] rounded-[1.35rem] p-6 border border-[#212B52]/8">
                        <p class="font-cinzel text-3xl font-semibold text-[#D15031] mb-3">01</p>
                        <h3 class="font-jost text-sm font-bold text-[#212B52] uppercase tracking-[0.12em] mb-2">Analyse</h3>
                        <p class="font-jost text-sm text-[#212B52]/62 leading-relaxed">Nous étudions votre demande et les contraintes principales.</p>
                    </article>
                    <article class="bg-[#F8F6F0] rounded-[1.35rem] p-6 border border-[#212B52]/8">
                        <p class="font-cinzel text-3xl font-semibold text-[#D15031] mb-3">02</p>
                        <h3 class="font-jost text-sm font-bold text-[#212B52] uppercase tracking-[0.12em] mb-2">Échange</h3>
                        <p class="font-jost text-sm text-[#212B52]/62 leading-relaxed">Nous clarifions les besoins, les priorités et le budget.</p>
                    </article>
                    <article class="bg-[#F8F6F0] rounded-[1.35rem] p-6 border border-[#212B52]/8">
                        <p class="font-cinzel text-3xl font-semibold text-[#D15031] mb-3">03</p>
                        <h3 class="font-jost text-sm font-bold text-[#212B52] uppercase tracking-[0.12em] mb-2">Devis</h3>
                        <p class="font-jost text-sm text-[#212B52]/62 leading-relaxed">Nous vous orientons vers une solution claire et chiffrée.</p>
                    </article>
                </div>
            </div>
        </div>

    </div>
</section>

<style>
    .contact-label {
        display: block;
        margin-bottom: 0.55rem;
        font-family: "Jost", sans-serif;
        font-size: 0.8125rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: rgba(33, 43, 82, 0.66);
    }

    .contact-field {
        width: 100%;
        border-radius: 1rem;
        border: 1px solid rgba(33, 43, 82, 0.12);
        background: #F8F6F0;
        color: #212B52;
        padding: 0.95rem 1rem;
        font-family: "Jost", sans-serif;
        font-size: 0.975rem;
        outline: none;
        transition: border-color 0.25s ease, background-color 0.25s ease, box-shadow 0.25s ease;
    }

    .contact-field::placeholder {
        color: rgba(33, 43, 82, 0.38);
    }

    .contact-field:focus {
        border-color: rgba(209, 80, 49, 0.62);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(209, 80, 49, 0.1);
    }

    .contact-error {
        margin-top: 0.45rem;
        font-family: "Jost", sans-serif;
        font-size: 0.78rem;
        color: #B91C1C;
    }
</style>

@endsection
