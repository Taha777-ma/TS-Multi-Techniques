<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.svg') }}">
    <title>Admin — @yield('title', 'TS Multi-Technique')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        h1, h2, h3, h4, h5, .font-syne { font-family: 'Syne', sans-serif; }
        :root {
            --admin-bg: #F9F7F0;
            --admin-surface: rgba(255, 255, 255, 0.65);
            --admin-surface-strong: #ffffff;
            --admin-border: rgba(33, 43, 82, 0.09);
            --admin-text: #212B52;
            --admin-muted: rgba(33, 43, 82, 0.55);
            --admin-soft: rgba(209, 80, 49, 0.1);
            --admin-accent: #D15031;
            --admin-accent-dark: #b8442a;
        }
        html[data-admin-theme="dark"] {
            --admin-bg: #171D38;
            --admin-surface: rgba(255, 255, 255, 0.055);
            --admin-surface-strong: #212B52;
            --admin-border: rgba(249, 247, 240, 0.1);
            --admin-text: #F9F7F0;
            --admin-muted: rgba(249, 247, 240, 0.55);
            --admin-soft: rgba(209, 80, 49, 0.18);
            --admin-accent: #E0654A;
            --admin-accent-dark: #D15031;
        }
        body.admin-body {
            background:
                radial-gradient(circle at top right, rgba(122, 127, 93, 0.11), transparent 30rem),
                var(--admin-bg);
            color: var(--admin-text);
            transition: background-color 0.25s ease, color 0.25s ease;
        }
        .admin-sidebar,
        .admin-topbar {
            background: color-mix(in srgb, var(--admin-bg) 88%, transparent);
            border-color: var(--admin-border) !important;
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }
        .admin-brand,
        .admin-title,
        .admin-user-name {
            color: var(--admin-text) !important;
        }
        .admin-muted,
        .admin-user-email,
        .admin-section-label {
            color: var(--admin-muted) !important;
        }
        #sidebar a:not(.bg-\[\#D15031\]) {
            color: var(--admin-muted) !important;
        }
        #sidebar a:not(.bg-\[\#D15031\]):hover {
            color: var(--admin-text) !important;
            background: var(--admin-surface) !important;
        }
        html[data-admin-theme="dark"] main .bg-\[\#F9F7F0\],
        html[data-admin-theme="dark"] main .bg-white,
        html[data-admin-theme="dark"] main .bg-gray-50 {
            background-color: var(--admin-surface-strong) !important;
        }
        html[data-admin-theme="dark"] main .bg-gray-100 {
            background-color: rgba(249, 247, 240, 0.08) !important;
        }
        html[data-admin-theme="dark"] main .border-gray-100,
        html[data-admin-theme="dark"] main .border-gray-200,
        html[data-admin-theme="dark"] main .border-gray-300,
        html[data-admin-theme="dark"] main .border-\[\#212B52\]\/10 {
            border-color: var(--admin-border) !important;
        }
        html[data-admin-theme="dark"] main .text-\[\#212B52\],
        html[data-admin-theme="dark"] main .text-gray-600,
        html[data-admin-theme="dark"] main .text-gray-700,
        html[data-admin-theme="dark"] main .text-gray-800,
        html[data-admin-theme="dark"] main .text-gray-900 {
            color: var(--admin-text) !important;
        }
        html[data-admin-theme="dark"] main .text-gray-400,
        html[data-admin-theme="dark"] main .text-gray-500,
        html[data-admin-theme="dark"] main .text-gray-300,
        html[data-admin-theme="dark"] main .text-\[\#212B52\]\/40,
        html[data-admin-theme="dark"] main .text-\[\#212B52\]\/50,
        html[data-admin-theme="dark"] main .text-\[\#212B52\]\/60,
        html[data-admin-theme="dark"] main .text-\[\#212B52\]\/70 {
            color: var(--admin-muted) !important;
        }
        html[data-admin-theme="dark"] main table {
            color: var(--admin-text);
        }
        html[data-admin-theme="dark"] main thead,
        html[data-admin-theme="dark"] main thead.bg-gray-50 {
            background-color: rgba(249, 247, 240, 0.055) !important;
            border-color: var(--admin-border) !important;
        }
        html[data-admin-theme="dark"] main tbody,
        html[data-admin-theme="dark"] main tbody.divide-y > :not([hidden]) ~ :not([hidden]) {
            border-color: var(--admin-border) !important;
        }
        html[data-admin-theme="dark"] main tr:hover,
        html[data-admin-theme="dark"] main .hover\:bg-gray-50:hover {
            background-color: rgba(249, 247, 240, 0.055) !important;
        }
        html[data-admin-theme="dark"] main label {
            color: var(--admin-text);
        }
        html[data-admin-theme="dark"] main input,
        html[data-admin-theme="dark"] main textarea,
        html[data-admin-theme="dark"] main select {
            background-color: rgba(249, 247, 240, 0.07) !important;
            border-color: var(--admin-border) !important;
            color: var(--admin-text) !important;
        }
        html[data-admin-theme="dark"] main input::placeholder,
        html[data-admin-theme="dark"] main textarea::placeholder {
            color: rgba(249, 247, 240, 0.34) !important;
        }
        html[data-admin-theme="dark"] main input:focus,
        html[data-admin-theme="dark"] main textarea:focus,
        html[data-admin-theme="dark"] main select:focus {
            background-color: rgba(249, 247, 240, 0.1) !important;
            border-color: var(--admin-accent) !important;
            box-shadow: 0 0 0 3px rgba(224, 101, 74, 0.18) !important;
        }
        html[data-admin-theme="dark"] main select option {
            background-color: #212B52;
            color: #F9F7F0;
        }
        html[data-admin-theme="dark"] main input[type="file"]::file-selector-button {
            background-color: rgba(224, 101, 74, 0.18);
            color: var(--admin-accent);
        }
        html[data-admin-theme="dark"] main .border-dashed {
            border-color: rgba(249, 247, 240, 0.18) !important;
        }
        html[data-admin-theme="dark"] main .bg-\[\#D15031\],
        html[data-admin-theme="dark"] main a.bg-\[\#D15031\],
        html[data-admin-theme="dark"] main button.bg-\[\#D15031\] {
            background-color: var(--admin-accent) !important;
            color: #fff !important;
        }
        html[data-admin-theme="dark"] main .text-green-700 {
            color: #86EFAC !important;
        }
        html[data-admin-theme="dark"] main .text-red-500,
        html[data-admin-theme="dark"] main .text-red-600,
        html[data-admin-theme="dark"] main .text-red-700 {
            color: #FCA5A5 !important;
        }
        html[data-admin-theme="dark"] main .text-yellow-500,
        html[data-admin-theme="dark"] main .text-yellow-600 {
            color: #FDE68A !important;
        }
        html[data-admin-theme="dark"] main .text-blue-600,
        html[data-admin-theme="dark"] main .text-blue-700 {
            color: #93C5FD !important;
        }
        html[data-admin-theme="dark"] main .text-pink-500 {
            color: #F9A8D4 !important;
        }
        html[data-admin-theme="dark"] main .bg-red-50 {
            background-color: rgba(220, 38, 38, 0.12) !important;
        }
        html[data-admin-theme="dark"] main .bg-green-50,
        html[data-admin-theme="dark"] main .bg-green-100 {
            background-color: rgba(34, 197, 94, 0.12) !important;
        }
        html[data-admin-theme="dark"] main .bg-yellow-50,
        html[data-admin-theme="dark"] main .bg-yellow-100 {
            background-color: rgba(234, 179, 8, 0.14) !important;
        }
        html[data-admin-theme="dark"] main .shadow-sm,
        html[data-admin-theme="dark"] main .shadow,
        html[data-admin-theme="dark"] main .shadow-md,
        html[data-admin-theme="dark"] main .shadow-lg,
        html[data-admin-theme="dark"] main .shadow-xl {
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.16) !important;
        }
        .admin-theme-toggle {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            min-height: 2.35rem;
            padding: 0.35rem 0.75rem;
            border-radius: 9999px;
            background: var(--admin-surface);
            border: 1px solid var(--admin-border);
            color: var(--admin-text);
            font-size: 0.75rem;
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }
        .admin-theme-toggle:hover {
            border-color: color-mix(in srgb, var(--admin-accent) 45%, transparent);
        }
        .admin-notification-button {
            position: relative;
            width: 2.35rem;
            height: 2.35rem;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--admin-surface);
            border: 1px solid var(--admin-border);
            color: var(--admin-text);
            transition: background-color 0.25s ease, border-color 0.25s ease, transform 0.25s ease;
        }
        .admin-notification-button:hover {
            transform: translateY(-1px);
            border-color: color-mix(in srgb, var(--admin-accent) 45%, transparent);
        }
        .admin-notification-badge {
            position: absolute;
            top: -0.35rem;
            right: -0.35rem;
            min-width: 1.25rem;
            height: 1.25rem;
            padding: 0 0.3rem;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #DC2626;
            color: #fff;
            border: 2px solid var(--admin-bg);
            font-size: 0.68rem;
            font-weight: 700;
            line-height: 1;
        }
        .admin-notification-menu {
            position: absolute;
            top: calc(100% + 0.75rem);
            right: 0;
            z-index: 50;
            width: min(22rem, calc(100vw - 2rem));
            overflow: hidden;
            border-radius: 1rem;
            background: var(--admin-surface-strong);
            border: 1px solid var(--admin-border);
            box-shadow: 0 22px 55px rgba(30, 30, 28, 0.16);
        }
        .admin-notification-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.9rem 1rem;
            border-bottom: 1px solid var(--admin-border);
            color: var(--admin-text);
            font-size: 0.86rem;
            font-weight: 700;
        }
        .admin-notification-header a,
        .admin-notification-footer {
            color: var(--admin-accent);
            font-size: 0.75rem;
            font-weight: 700;
        }
        .admin-notification-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.85rem 1rem;
            border-bottom: 1px solid var(--admin-border);
            transition: background-color 0.25s ease;
        }
        .admin-notification-item:hover {
            background: var(--admin-soft);
        }
        .admin-notification-avatar {
            width: 2.25rem;
            height: 2.25rem;
            flex: 0 0 2.25rem;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--admin-soft);
            color: var(--admin-accent);
            font-size: 0.78rem;
            font-weight: 800;
        }
        .admin-notification-title,
        .admin-notification-meta {
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .admin-notification-title {
            color: var(--admin-text);
            font-size: 0.85rem;
            font-weight: 700;
        }
        .admin-notification-meta {
            margin-top: 0.1rem;
            color: var(--admin-muted);
            font-size: 0.74rem;
        }
        .admin-notification-empty {
            padding: 1.25rem 1rem;
            color: var(--admin-muted);
            font-size: 0.82rem;
            text-align: center;
        }
        .admin-notification-footer {
            display: block;
            padding: 0.85rem 1rem;
            text-align: center;
            background: var(--admin-soft);
        }
        html[data-admin-theme="dark"] .theme-icon-sun,
        html:not([data-admin-theme="dark"]) .theme-icon-moon,
        html[data-admin-theme="dark"] .theme-label-light,
        html:not([data-admin-theme="dark"]) .theme-label-dark {
            display: none;
        }
        @media (min-width: 1024px) {
            #sidebar { transform: translateX(0) !important; }
            #sidebar-overlay { display: none !important; }
            #main-content { margin-left: 256px; }
        }
        #sidebar { transition: transform 0.3s ease; }
    </style>
    <script>
        (function () {
            const storedTheme = localStorage.getItem('admin-theme');
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.dataset.adminTheme = storedTheme || (prefersDark ? 'dark' : 'light');
        })();
    </script>
</head>
<body class="admin-body font-sans">

    @php
        $adminUnreadCount = \App\Models\Contact::where('status', 'unread')->count();
        $adminUnreadContacts = \App\Models\Contact::where('status', 'unread')->latest()->take(4)->get();
        $adminPendingTestimonialsCount = \App\Models\Testimonial::where('status', 'pending')->count();
        $adminPendingTestimonials = \App\Models\Testimonial::where('status', 'pending')->latest()->take(4)->get();
        $adminTotalNotificationsCount = $adminUnreadCount + $adminPendingTestimonialsCount;
    @endphp

    {{-- Overlay mobile --}}
    <div id="sidebar-overlay"
         class="fixed inset-0 bg-black/50 z-20"
         style="display:none;"
         onclick="closeSidebar()"></div>

    {{-- SIDEBAR --}}
    <aside id="sidebar"
           class="admin-sidebar fixed top-0 left-0 h-full w-64 border-r flex flex-col z-30"
           style="transform: translateX(-100%);">

        {{-- Logo --}}
        <div class="h-16 flex items-center px-6 border-b border-[#212B52]/10 flex-shrink-0">
            <span class="admin-brand text-base font-semibold" style="font-family: 'Syne', sans-serif;">TS Multi-Technique</span>
            <span class="ml-auto text-xs text-[#D15031] font-medium bg-[#D15031]/10 px-2 py-0.5 rounded-full">Admin</span>
            <button onclick="closeSidebar()" class="ml-3 lg:hidden text-[#212B52]/40 hover:text-[#212B52]" id="close-btn">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-3 py-4 overflow-y-auto space-y-0.5">

            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors
                      {{ request()->routeIs('admin.dashboard') ? 'bg-[#D15031] text-white font-medium' : 'text-[#212B52]/70 hover:bg-[#212B52]/5 hover:text-[#212B52]' }}">
                <i class="fa-solid fa-gauge w-4 text-center"></i> Dashboard
            </a>

            <p class="admin-section-label px-3 pt-5 pb-1 text-xs font-semibold uppercase tracking-wider">Contenu</p>

            <a href="{{ route('admin.services.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors
                      {{ request()->routeIs('admin.services*') ? 'bg-[#D15031] text-white font-medium' : 'text-[#212B52]/70 hover:bg-[#212B52]/5 hover:text-[#212B52]' }}">
                <i class="fa-solid fa-toolbox w-4 text-center"></i> Services
            </a>

            <a href="{{ route('admin.projects.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors
                      {{ request()->routeIs('admin.projects*') ? 'bg-[#D15031] text-white font-medium' : 'text-[#212B52]/70 hover:bg-[#212B52]/5 hover:text-[#212B52]' }}">
                <i class="fa-solid fa-seedling w-4 text-center"></i> Projets
            </a>

            <a href="{{ route('admin.posts.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors
                      {{ request()->routeIs('admin.posts*') ? 'bg-[#D15031] text-white font-medium' : 'text-[#212B52]/70 hover:bg-[#212B52]/5 hover:text-[#212B52]' }}">
                <i class="fa-solid fa-newspaper w-4 text-center"></i> Blog
            </a>

            <a href="{{ route('admin.categories.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors
                      {{ request()->routeIs('admin.categories*') ? 'bg-[#D15031] text-white font-medium' : 'text-[#212B52]/70 hover:bg-[#212B52]/5 hover:text-[#212B52]' }}">
                <i class="fa-solid fa-tags w-4 text-center"></i> Catégories
            </a>

            <p class="admin-section-label px-3 pt-5 pb-1 text-xs font-semibold uppercase tracking-wider">Site</p>

            <a href="{{ route('admin.testimonials.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors
                      {{ request()->routeIs('admin.testimonials*') ? 'bg-[#D15031] text-white font-medium' : 'text-[#212B52]/70 hover:bg-[#212B52]/5 hover:text-[#212B52]' }}">
                <i class="fa-solid fa-star w-4 text-center"></i> Témoignages
                @if($adminPendingTestimonialsCount > 0)
                    <span class="ml-auto bg-amber-500 text-white text-xs rounded-full px-2 py-0.5 font-medium">{{ $adminPendingTestimonialsCount }}</span>
                @endif
            </a>

            <a href="{{ route('admin.team.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors
                      {{ request()->routeIs('admin.team*') ? 'bg-[#D15031] text-white font-medium' : 'text-[#212B52]/70 hover:bg-[#212B52]/5 hover:text-[#212B52]' }}">
                <i class="fa-solid fa-users w-4 text-center"></i> Équipe
            </a>

            <a href="{{ route('admin.contacts.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors
                      {{ request()->routeIs('admin.contacts*') ? 'bg-[#D15031] text-white font-medium' : 'text-[#212B52]/70 hover:bg-[#212B52]/5 hover:text-[#212B52]' }}">
                <i class="fa-solid fa-envelope w-4 text-center"></i> Messages
                @if($adminUnreadCount > 0)
                    <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-0.5">{{ $adminUnreadCount }}</span>
                @endif
            </a>

            <p class="admin-section-label px-3 pt-5 pb-1 text-xs font-semibold uppercase tracking-wider">Config</p>

            <a href="{{ route('admin.settings.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors
                      {{ request()->routeIs('admin.settings*') ? 'bg-[#D15031] text-white font-medium' : 'text-[#212B52]/70 hover:bg-[#212B52]/5 hover:text-[#212B52]' }}">
                <i class="fa-solid fa-gear w-4 text-center"></i> Paramètres
            </a>

        </nav>

        {{-- User --}}
        <div class="border-t border-[#212B52]/10 p-4 flex-shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full flex items-center justify-center text-white font-semibold text-sm flex-shrink-0"
                     style="background-color: #D15031;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="admin-user-name text-sm font-medium truncate">{{ auth()->user()->name }}</p>
                    <p class="admin-user-email text-xs truncate">{{ auth()->user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-[#212B52]/30 hover:text-red-500 transition-colors">
                        <i class="fa-solid fa-right-from-bracket text-sm"></i>
                    </button>
                </form>
            </div>
        </div>

    </aside>

    {{-- MAIN --}}
    <div id="main-content" class="flex flex-col min-h-screen">

        {{-- TOP BAR --}}
        <header class="admin-topbar sticky top-0 z-10 h-16 border-b flex items-center justify-between px-4 lg:px-6">
            <div class="flex items-center gap-3">
                <button onclick="openSidebar()" id="menu-btn"
                        class="text-[#212B52]/50 hover:text-[#212B52] p-1.5 rounded-lg hover:bg-[#212B52]/5">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>
                <h1 class="admin-title font-syne text-sm font-semibold truncate">@yield('title', 'Dashboard')</h1>
            </div>
            <div class="flex items-center gap-2 sm:gap-3">
                <div class="relative" x-data="{ open: false }">
                    <button type="button"
                            class="admin-notification-button"
                            @click="open = !open"
                            @keydown.escape.window="open = false"
                            aria-label="Notifications"
                            :aria-expanded="open.toString()">
                        <i class="fa-solid fa-bell"></i>
                        @if($adminTotalNotificationsCount > 0)
                            <span class="admin-notification-badge">{{ $adminTotalNotificationsCount > 9 ? '9+' : $adminTotalNotificationsCount }}</span>
                        @endif
                    </button>

                    <div x-cloak
                         x-show="open"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-1"
                         @click.outside="open = false"
                         class="admin-notification-menu">
                        <div class="admin-notification-header">
                            <span>Notifications</span>
                            @if($adminTotalNotificationsCount > 0)
                                <span class="text-xs text-gray-500 font-normal">{{ $adminTotalNotificationsCount }} en attente</span>
                            @endif
                        </div>

                        @if($adminTotalNotificationsCount > 0)
                            @foreach($adminPendingTestimonials as $testimonial)
                                <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="admin-notification-item">
                                    <span class="admin-notification-avatar" style="background: rgba(245, 158, 11, 0.15); color: #d97706;">
                                        <i class="fa-solid fa-star text-xs"></i>
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="admin-notification-title flex items-center justify-between gap-1">
                                            <span class="truncate">{{ $testimonial->name }}</span>
                                            <span class="text-[10px] bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300 px-1.5 py-0.5 rounded font-normal shrink-0">Témoignage</span>
                                        </span>
                                        <span class="admin-notification-meta block truncate">{{ Str::limit($testimonial->content, 40) }} · {{ $testimonial->created_at ? $testimonial->created_at->diffForHumans() : '' }}</span>
                                    </span>
                                </a>
                            @endforeach

                            @foreach($adminUnreadContacts as $contact)
                                <a href="{{ route('admin.contacts.show', $contact) }}" class="admin-notification-item">
                                    <span class="admin-notification-avatar">{{ strtoupper(substr($contact->name, 0, 1)) }}</span>
                                    <span class="min-w-0 flex-1">
                                        <span class="admin-notification-title flex items-center justify-between gap-1">
                                            <span class="truncate">{{ $contact->name }}</span>
                                            <span class="text-[10px] bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300 px-1.5 py-0.5 rounded font-normal shrink-0">Message</span>
                                        </span>
                                        <span class="admin-notification-meta block truncate">{{ $contact->subject ?: 'Nouveau message' }} · {{ $contact->created_at ? $contact->created_at->diffForHumans() : '' }}</span>
                                    </span>
                                </a>
                            @endforeach
                        @else
                            <div class="admin-notification-empty">Aucune nouvelle notification.</div>
                        @endif

                        <div class="border-t border-gray-100 dark:border-gray-800 grid grid-cols-2 divide-x divide-gray-100 dark:divide-gray-800 text-xs" style="background: var(--admin-soft);">
                            <a href="{{ route('admin.testimonials.index') }}" class="px-3 py-2 text-center text-gray-600 dark:text-gray-300 hover:text-[#D15031] font-medium">Témoignages</a>
                            <a href="{{ route('admin.contacts.index') }}" class="px-3 py-2 text-center text-gray-600 dark:text-gray-300 hover:text-[#D15031] font-medium">Messages</a>
                        </div>
                    </div>
                </div>

                <button type="button" class="admin-theme-toggle" onclick="toggleAdminTheme()">
                    <i class="fa-solid fa-sun theme-icon-sun"></i>
                    <i class="fa-solid fa-moon theme-icon-moon"></i>
                    <span class="hidden sm:inline theme-label-light">Clair</span>
                    <span class="hidden sm:inline theme-label-dark">Sombre</span>
                </button>
                <a href="{{ url('/') }}" target="_blank"
                   class="admin-muted flex items-center gap-1.5 text-xs hover:text-[#D15031] transition-colors">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    <span class="hidden sm:inline">Voir le site</span>
                </a>
            </div>
        </header>

        {{-- FLASH MESSAGES --}}
        @if(session('success') || session('error'))
        <div class="px-4 lg:px-6 pt-4">
            @if(session('success'))
                <div class="border text-sm rounded-lg px-4 py-3 flex items-center gap-2"
                     style="background-color: #D1503115; border-color: #D1503140; color: #D15031;">
                    <i class="fa-solid fa-circle-check"></i>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg px-4 py-3 flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    {{ session('error') }}
                </div>
            @endif
        </div>
        @endif

        {{-- CONTENT --}}
        <main class="flex-1 p-4 lg:p-6">
            @yield('content')
        </main>

    </div>

    <script>
        function openSidebar() {
            document.getElementById('sidebar').style.transform = 'translateX(0)';
            document.getElementById('sidebar-overlay').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeSidebar() {
            if (window.innerWidth >= 1024) return;
            document.getElementById('sidebar').style.transform = 'translateX(-100%)';
            document.getElementById('sidebar-overlay').style.display = 'none';
            document.body.style.overflow = '';
        }

        function checkWidth() {
            const btn = document.getElementById('menu-btn');
            if (window.innerWidth >= 1024) {
                btn.style.display = 'none';
            } else {
                btn.style.display = 'block';
            }
        }
        checkWidth();
        window.addEventListener('resize', checkWidth);

        function toggleAdminTheme() {
            const current = document.documentElement.dataset.adminTheme === 'dark' ? 'dark' : 'light';
            const next = current === 'dark' ? 'light' : 'dark';
            document.documentElement.dataset.adminTheme = next;
            localStorage.setItem('admin-theme', next);
        }
    </script>

</body>
</html>
