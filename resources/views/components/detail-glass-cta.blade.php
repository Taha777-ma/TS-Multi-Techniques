@props([
    'href',
    'label',
])

<div {{ $attributes->merge(['class' => 'detail-glass-cta']) }}>
    <a href="{{ $href }}" class="detail-glass-cta__link">
        <span class="detail-glass-cta__expand" aria-hidden="true"></span>
        <span class="detail-glass-cta__content">
            <span class="detail-glass-cta__label">{{ $label }}</span>
            <span class="detail-glass-cta__icon" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 8h10M9 4l4 4-4 4"/>
                </svg>
            </span>
        </span>
    </a>
</div>
