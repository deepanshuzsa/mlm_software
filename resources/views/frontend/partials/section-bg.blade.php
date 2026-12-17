@php
    $tone = $tone ?? 'blue';
    $sid = 'sbg-' . $tone . '-' . substr(md5(uniqid((string) mt_rand(), true)), 0, 6);
@endphp
<div class="inner-section-bg inner-section-bg--{{ $tone }}" aria-hidden="true">
    <div class="inner-section-wave-img">
        <picture>
            <source srcset="{{ asset('frontendassets/images/hero/hero-waves-bg.webp') }}" type="image/webp">
            <img src="{{ asset('frontendassets/images/hero/hero-waves-bg.jpg') }}" alt="" width="1440" height="810" loading="lazy" decoding="async">
        </picture>
    </div>
    <svg class="inner-section-waves-svg" viewBox="0 0 1440 720" preserveAspectRatio="none">
        <defs>
            <linearGradient id="{{ $sid }}-a" x1="0%" y1="100%" x2="80%" y2="0%">
                <stop offset="0%" stop-color="{{ $tone === 'purple' ? '#7900E8' : '#087BFF' }}" stop-opacity="0.28" />
                <stop offset="55%" stop-color="{{ $tone === 'purple' ? '#087BFF' : '#7900E8' }}" stop-opacity="0.10" />
                <stop offset="100%" stop-color="#EAF5FF" stop-opacity="0" />
            </linearGradient>
            <linearGradient id="{{ $sid }}-b" x1="100%" y1="0%" x2="15%" y2="100%">
                <stop offset="0%" stop-color="{{ $tone === 'purple' ? '#087BFF' : '#7900E8' }}" stop-opacity="0.28" />
                <stop offset="55%" stop-color="#168BFF" stop-opacity="0.10" />
                <stop offset="100%" stop-color="#E9E7FF" stop-opacity="0" />
            </linearGradient>
        </defs>
        <path d="M0,720 L0,500 C240,465 470,610 780,720 Z" fill="url(#{{ $sid }}-a)" />
        <path d="M1440,0 L1440,390 C1180,295 980,120 710,0 Z" fill="url(#{{ $sid }}-b)" />
        <path d="M0,585 C290,545 520,660 820,720" stroke="rgba(255,255,255,0.72)" stroke-width="2" fill="none" />
    </svg>
    <span class="inner-sec-sphere is-tr"></span>
    <span class="inner-sec-sphere is-bl"></span>
</div>

