@extends('admin.layout')
@section('title', 'Paramètres')

@section('content')
@php
    $requiredSettings = ['site_email', 'site_whatsapp', 'site_address', 'instagram', 'facebook'];
    $missingSettings = collect($requiredSettings)->filter(fn ($key) => blank($settings[$key] ?? null));
@endphp

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="lg:col-span-2">
        <form method="POST" action="{{ route('admin.settings.update') }}" id="settings-form">
            @csrf

            <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-6 space-y-5">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Informations générales</p>

                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Nom du site</label>
                    <input type="text" name="site_name" value="{{ $settings['site_name'] ?? '' }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Description</label>
                    <textarea name="site_description" rows="3"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">{{ $settings['site_description'] ?? '' }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-[#212B52] mb-1">Email</label>
                        <input type="email" name="site_email" value="{{ $settings['site_email'] ?? '' }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#212B52] mb-1">Téléphone</label>
                        <input type="text" name="site_phone" value="{{ $settings['site_phone'] ?? '' }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">Adresse</label>
                    <input type="text" name="site_address" value="{{ $settings['site_address'] ?? '' }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                </div>
            </div>

            <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-6 space-y-5 mt-6">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Réseaux sociaux</p>

                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">
                        <i class="fa-brands fa-instagram text-pink-500 mr-1"></i> Instagram
                    </label>
                    <input type="url" name="instagram" value="{{ $settings['instagram'] ?? '' }}"
                           placeholder="https://www.instagram.com/ts.multitechniques/"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">
                        <i class="fa-brands fa-facebook text-blue-600 mr-1"></i> Facebook
                    </label>
                    <input type="url" name="facebook" value="{{ $settings['facebook'] ?? '' }}"
                           placeholder="https://www.facebook.com/profile.php?id=61594150618247"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#212B52] mb-1">
                        <i class="fa-brands fa-whatsapp text-green-600 mr-1"></i> WhatsApp
                    </label>
                    <input type="text" name="site_whatsapp" value="{{ $settings['site_whatsapp'] ?? '' }}"
                           placeholder="0771272879"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#D15031]">
                </div>
            </div>

            <div class="flex items-center gap-3 mt-4">
                <button type="submit" class="bg-[#D15031] text-white text-sm px-6 py-2.5 rounded-lg hover:bg-[#b8442a]">
                    Sauvegarder les paramètres
                </button>
            </div>

        </form>
    </div>

    {{-- Sidebar --}}
    <div class="space-y-4">
        <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-5">
            <h3 class="text-sm font-semibold text-[#212B52] mb-3">Informations</h3>
            <ul class="space-y-3 text-xs text-gray-500">
                <li class="flex items-start gap-2">
                    <i class="fa-solid fa-circle-info text-green-500 mt-0.5"></i>
                    <span>Ces paramètres s'affichent sur le site public dans le footer et la page contact.</span>
                </li>
                <li class="flex items-start gap-2">
                    <i class="fa-solid fa-circle-info text-green-500 mt-0.5"></i>
                    <span>Les réseaux sociaux apparaissent dans le footer et la page à propos.</span>
                </li>
            </ul>
        </div>

        <div class="bg-[#F9F7F0] rounded-xl border border-gray-200 p-5">
            <h3 class="text-sm font-semibold text-[#212B52] mb-4">Aperçu contact</h3>
            <ul class="space-y-3 text-xs text-gray-500">
                <li class="flex items-center gap-2">
                    <i class="fa-solid fa-envelope text-green-500"></i>
                    <span>{{ $settings['site_email'] ?? 'Non défini' }}</span>
                </li>
                <li class="flex items-center gap-2">
                    <i class="fa-solid fa-phone text-green-500"></i>
                    <span>{{ $settings['site_phone'] ?? 'Non défini' }}</span>
                </li>
                <li class="flex items-center gap-2">
                    <i class="fa-brands fa-whatsapp text-green-500"></i>
                    <span>{{ $settings['site_whatsapp'] ?? 'Non défini' }}</span>
                </li>
                <li class="flex items-start gap-2">
                    <i class="fa-solid fa-location-dot text-green-500 mt-0.5"></i>
                    <span>{{ $settings['site_address'] ?? 'Non défini' }}</span>
                </li>
            </ul>
        </div>

        <div class="{{ $missingSettings->isEmpty() ? 'bg-green-50 border-green-200' : 'bg-[#D15031]/10 border-[#D15031]/30' }} rounded-xl border p-5">
            <h3 class="text-sm font-semibold {{ $missingSettings->isEmpty() ? 'text-green-700' : 'text-[#D15031]' }} mb-2">
                <i class="fa-solid {{ $missingSettings->isEmpty() ? 'fa-check-circle' : 'fa-triangle-exclamation' }} mr-1"></i> Statut
            </h3>
            <p class="text-xs {{ $missingSettings->isEmpty() ? 'text-green-700' : 'text-[#D15031]' }}">
                {{ $missingSettings->isEmpty() ? 'Tous les paramètres essentiels sont configurés.' : 'Certains paramètres essentiels sont encore à compléter.' }}
            </p>
        </div>
    </div>

</div>
@endsection
