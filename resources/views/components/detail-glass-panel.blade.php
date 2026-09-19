@props([
    'badge',
    'heading' => 'En bref',
    'items' => [],
    'columns' => 2,
])

@once
<style>
    .detail-glass-panel {
        background-color: rgba(30, 30, 28, 0.92);
        border: 1px solid rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        box-shadow:
            0 20px 56px rgba(30, 30, 28, 0.22),
            inset 0 1px 0 rgba(255, 255, 255, 0.07);
    }

    .detail-glass-panel__glow {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
        filter: blur(44px);
    }

    .detail-glass-panel__glow--olive {
        top: -12%;
        right: -10%;
        width: 50%;
        height: 45%;
        background: rgba(122, 127, 93, 0.28);
    }

    .detail-glass-panel__glow--cream {
        bottom: -18%;
        left: -12%;
        width: 45%;
        height: 40%;
        background: rgba(245, 241, 235, 0.06);
    }

    .detail-glass-panel__grid-item {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.08);
        transition: background-color 0.35s ease, border-color 0.35s ease;
    }

    .detail-glass-panel__grid-item:hover {
        background: rgba(255, 255, 255, 0.08);
        border-color: rgba(255, 255, 255, 0.14);
    }

    .detail-glass-panel__icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 2.25rem;
        height: 2.25rem;
        border-radius: 9999px;
        background: rgba(122, 127, 93, 0.22);
        border: 1px solid rgba(122, 127, 93, 0.35);
        color: #b8bd96;
    }

    .detail-glass-cta {
        --detail-glass-cta-ease: cubic-bezier(0.23, 1, 0.32, 1);
        --detail-glass-cta-duration: 0.6s;
    }

    .detail-glass-cta .detail-glass-cta__link {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        overflow: hidden;
        isolation: isolate;
        border-radius: 9999px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.875rem;
        font-weight: 500;
        letter-spacing: 0.04em;
        text-decoration: none;
        color: #fff;
        background-color: rgba(122, 127, 93, 0.35);
        border: 1px solid rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        transition:
            border-color var(--detail-glass-cta-duration) var(--detail-glass-cta-ease),
            box-shadow var(--detail-glass-cta-duration) var(--detail-glass-cta-ease);
    }

    .detail-glass-cta .detail-glass-cta__expand {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 120%;
        aspect-ratio: 1;
        border-radius: 50%;
        background-color: rgba(122, 127, 93, 0.55);
        transform: translate(-50%, -50%) scale(0);
        transition: transform var(--detail-glass-cta-duration) var(--detail-glass-cta-ease);
        z-index: 0;
        pointer-events: none;
    }

    .detail-glass-cta .detail-glass-cta__link:hover .detail-glass-cta__expand,
    .detail-glass-cta .detail-glass-cta__link:focus-visible .detail-glass-cta__expand {
        transform: translate(-50%, -50%) scale(1.35);
    }

    .detail-glass-cta .detail-glass-cta__content {
        position: relative;
        z-index: 1;
        display: inline-flex;
        align-items: center;
        gap: 0.625rem;
        padding: 0.875rem 1.5rem;
        transition: transform var(--detail-glass-cta-duration) var(--detail-glass-cta-ease);
    }

    .detail-glass-cta .detail-glass-cta__link:hover .detail-glass-cta__content,
    .detail-glass-cta .detail-glass-cta__link:focus-visible .detail-glass-cta__content {
        transform: translateX(-3px);
    }

    .detail-glass-cta .detail-glass-cta__icon {
        display: flex;
        width: 1rem;
        height: 1rem;
        transition: transform var(--detail-glass-cta-duration) var(--detail-glass-cta-ease);
    }

    .detail-glass-cta .detail-glass-cta__icon svg {
        width: 100%;
        height: 100%;
    }

    .detail-glass-cta .detail-glass-cta__link:hover .detail-glass-cta__icon,
    .detail-glass-cta .detail-glass-cta__link:focus-visible .detail-glass-cta__icon {
        transform: translateX(4px);
    }

    .detail-glass-cta .detail-glass-cta__link:hover,
    .detail-glass-cta .detail-glass-cta__link:focus-visible {
        border-color: rgba(255, 255, 255, 0.28);
        box-shadow: 0 8px 28px rgba(30, 30, 28, 0.25);
    }

    .detail-glass-cta .detail-glass-cta__link:focus-visible {
        outline: 2px solid #7A7F5D;
        outline-offset: 3px;
    }
</style>
@endonce

<div {{ $attributes->merge(['class' => 'detail-glass-panel relative overflow-hidden rounded-2xl sm:rounded-3xl']) }}>
    <div class="detail-glass-panel__glow detail-glass-panel__glow--olive" aria-hidden="true"></div>
    <div class="detail-glass-panel__glow detail-glass-panel__glow--cream" aria-hidden="true"></div>

    <div class="relative z-10 p-6 sm:p-7 lg:p-8">
        <p class="font-dm text-xs uppercase tracking-[0.22em] text-white/45 mb-2">
            {{ $badge }}
        </p>
        <h2 class="font-syne text-xl sm:text-2xl font-medium text-white mb-6 sm:mb-7">
            {{ $heading }}
        </h2>

        @if(count($items) > 0)
        <div @class([
            'detail-glass-panel__grid grid gap-3 sm:gap-3.5',
            'grid-cols-2' => (int) $columns === 2,
            'grid-cols-1' => (int) $columns === 1,
        ])>
            @foreach($items as $item)
            <div class="detail-glass-panel__grid-item rounded-xl sm:rounded-2xl p-4 sm:p-5">
                <div class="detail-glass-panel__icon" aria-hidden="true">
                    <i class="fa-solid {{ $item['icon'] }} text-sm"></i>
                </div>
                <p class="font-dm text-[0.65rem] sm:text-xs uppercase tracking-[0.14em] text-white/40 mt-4 mb-1">
                    {{ $item['label'] }}
                </p>
                <p class="font-dm text-sm sm:text-[0.9375rem] text-white font-medium leading-snug">
                    {{ $item['value'] }}
                </p>
            </div>
            @endforeach
        </div>
        @endif

        @if($slot->isNotEmpty())
        <div class="mt-6 sm:mt-7 pt-6 border-t border-white/10">
            {{ $slot }}
        </div>
        @endif
    </div>
</div>
