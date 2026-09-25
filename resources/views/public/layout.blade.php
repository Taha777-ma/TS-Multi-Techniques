<!DOCTYPE html>
<html lang="fr" class="overflow-x-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ SEOMeta::getTitle() ?? 'TS Multi-Techniques | Construction & Bâtiment à Marrakech' }}</title>
    <meta name="description" content="{{ SEOMeta::getDescription() ?? 'TS Multi-Techniques est une entreprise de construction à Marrakech spécialisée en gros œuvre, second œuvre, étanchéité, rénovation et suivi de chantier.' }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    {!! OpenGraph::generate() !!}
    @stack('head')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Jost:wght@400;500;600;700&display=swap" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Jost:wght@400;500;600;700&display=swap"></noscript>
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"></noscript>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-schema-local />
    <style>
        body, p, a, button, input, textarea, select, span, li {
            font-family: 'Jost', sans-serif;
        }
        h1, h2, h3, h4, h5, h6, .font-cinzel {
            font-family: 'Cinzel', serif;
        }
        .font-jost {
            font-family: 'Jost', sans-serif;
        }
        [x-cloak] {
            display: none !important;
        }
        html {
            -webkit-text-size-adjust: 100%;
        }
        img,
        video {
            max-width: 100%;
        }
        .site-logo {
            opacity: 1;
            filter: none;
            mix-blend-mode: normal;
            -webkit-mask-image: none;
            mask-image: none;
        }
    </style>
</head>
<body class="@yield('body-class', 'bg-[#F9F7F0] text-[#212B52]') antialiased overflow-x-hidden min-w-0">

@include('public.partials.navigation')

{{-- PAGE CONTENT --}}
@yield('content')

@include('public.partials.site-footer')

{{-- Back to top --}}
<button type="button"
        id="back-to-top"
        class="back-to-top"
        aria-label="Retour en haut de la page">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
        <path d="M12 19V5M7 10l5-5 5 5" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
</button>

<style>
    .back-to-top {
        --back-top-ease: cubic-bezier(0.23, 1, 0.32, 1);
        position: fixed;
        bottom: calc(5rem + env(safe-area-inset-bottom, 0px));
        right: 1.25rem;
        z-index: 40;
        width: 3rem;
        height: 3rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background-color: rgba(209, 80, 49, 0.85);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, 0.28);
        box-shadow:
            0 8px 28px rgba(30, 30, 28, 0.18),
            inset 0 1px 0 rgba(255, 255, 255, 0.15);
        cursor: pointer;
        opacity: 0;
        visibility: hidden;
        transform: translateY(0.75rem) scale(0.9);
        transition:
            opacity 0.4s var(--back-top-ease),
            visibility 0.4s var(--back-top-ease),
            transform 0.45s var(--back-top-ease),
            background-color 0.45s var(--back-top-ease),
            border-color 0.45s var(--back-top-ease),
            box-shadow 0.45s var(--back-top-ease);
    }

    .back-to-top svg {
        width: 1.25rem;
        height: 1.25rem;
        transition: transform 0.45s var(--back-top-ease);
    }

    .back-to-top.is-visible {
        opacity: 1;
        visibility: visible;
        transform: translateY(0) scale(1);
    }

    .back-to-top.is-visible:hover {
        background-color: rgba(209, 80, 49, 1);
        border-color: rgba(255, 255, 255, 0.45);
        transform: translateY(-5px) scale(1.1);
        box-shadow:
            0 14px 36px rgba(209, 80, 49, 0.4),
            0 8px 24px rgba(30, 30, 28, 0.2),
            inset 0 1px 0 rgba(255, 255, 255, 0.22);
    }

    .back-to-top.is-visible:hover svg {
        transform: translateY(-3px);
    }

    .back-to-top:focus-visible {
        outline: 2px solid #D15031;
        outline-offset: 4px;
    }

    @media (min-width: 1024px) {
        .back-to-top {
            bottom: 2.5rem;
            right: 2.5rem;
            width: 3.25rem;
            height: 3.25rem;
        }

        .back-to-top svg {
            width: 1.375rem;
            height: 1.375rem;
        }
    }
</style>

<script>
    const backToTop = document.getElementById('back-to-top');
    if (backToTop) {
        const toggleBackToTop = () => {
            backToTop.classList.toggle('is-visible', window.scrollY > 400);
        };
        toggleBackToTop();
        window.addEventListener('scroll', toggleBackToTop, { passive: true });
        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
</script>

</body>
</html>
