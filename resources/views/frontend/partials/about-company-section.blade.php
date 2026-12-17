@php
    $aboutStats = $aboutStats ?? [
        ['icon' => 'users', 'value' => 500, 'suffix' => '+', 'label' => 'Launches Supported'],
        ['icon' => 'handshake', 'value' => 10, 'suffix' => '+', 'label' => 'Years of Excellence'],
        ['icon' => 'globe', 'value' => 40, 'suffix' => '+', 'label' => 'Modules & APIs'],
        ['icon' => 'shield', 'value' => 99.98, 'suffix' => '%', 'decimal' => true, 'label' => 'Platform Uptime'],
    ];

    $aboutBottomWidgets = $aboutBottomWidgets ?? [
        ['icon' => 'chip', 'title' => 'Cutting-Edge', 'sub' => 'AI Technology'],
        ['icon' => 'bolt', 'title' => 'Secure & Scalable', 'sub' => 'Infrastructure'],
        ['icon' => 'gem', 'title' => 'Global Business', 'sub' => 'Opportunity'],
        ['icon' => 'headset', 'title' => 'Dedicated Support', 'sub' => 'Always'],
    ];
@endphp

<!-- SECTION 04 — ABOUT OUR COMPANY (Exact Reference Visual Recreation) -->
<section id="about-company" class="about-ref-section" data-mouse-zone aria-labelledby="aboutCompanyTitle">
    <span id="mobile-showcase" class="eco-anchor-offset" aria-hidden="true"></span>
    <span id="why-choose-us" class="eco-anchor-offset" aria-hidden="true"></span>

    <!-- Ice-Blue & Lavender Wave Backdrop + Floating Spheres -->
    <div class="about-ref-bg" aria-hidden="true">
        <div class="about-ref-wave-img">
            <picture>
                <source srcset="{{ asset('frontendassets/images/hero/hero-waves-bg.webp') }}" type="image/webp">
                <img src="{{ asset('frontendassets/images/hero/hero-waves-bg.jpg') }}" alt="" width="1440" height="810" loading="lazy" decoding="async">
            </picture>
        </div>
        <svg class="about-ref-waves-svg" viewBox="0 0 1440 860" preserveAspectRatio="none">
            <defs>
                <linearGradient id="aboutWaveBL" x1="0%" y1="100%" x2="80%" y2="0%">
                    <stop offset="0%" stop-color="#087BFF" stop-opacity="0.72" />
                    <stop offset="52%" stop-color="#168BFF" stop-opacity="0.22" />
                    <stop offset="100%" stop-color="#EAF5FF" stop-opacity="0" />
                </linearGradient>
                <linearGradient id="aboutWaveR" x1="100%" y1="20%" x2="10%" y2="90%">
                    <stop offset="0%" stop-color="#7900E8" stop-opacity="0.52" />
                    <stop offset="55%" stop-color="#087BFF" stop-opacity="0.18" />
                    <stop offset="100%" stop-color="#E9E7FF" stop-opacity="0" />
                </linearGradient>
            </defs>
            <path d="M0,860 L0,645 C260,620 490,770 820,860 Z" fill="url(#aboutWaveBL)" />
            <path d="M1440,260 C1180,350 1120,620 1440,860 Z" fill="url(#aboutWaveR)" />
            <path d="M0,730 C320,695 560,810 860,860" stroke="rgba(255,255,255,0.75)" stroke-width="2" fill="none" />
        </svg>

        <span class="about-sphere about-sphere-tr" data-mouse-ball="-28" data-ball-float="0.5"></span>
        <span class="about-sphere about-sphere-ml" data-mouse-ball="34" data-ball-float="1.4"></span>
        <span class="about-sphere about-sphere-bl" data-mouse-ball="-38" data-ball-float="2.3"></span>
        <span class="about-sphere about-sphere-br" data-mouse-ball="30" data-ball-float="3.1"></span>
        <span class="footer-ball home-sec-ball home-sec-ball--1" data-mouse-ball="44" data-ball-float="0.8"></span>
        <span class="footer-ball home-sec-ball home-sec-ball--2" data-mouse-ball="-26" data-ball-float="1.7"></span>
        <span class="footer-ball home-sec-ball home-sec-ball--3" data-mouse-ball="36" data-ball-float="2.6"></span>
        <span class="footer-ball home-sec-ball home-sec-ball--4" data-mouse-ball="-42" data-ball-float="3.4"></span>
        <span class="footer-ball home-sec-ball home-sec-ball--5" data-mouse-ball="24" data-ball-float="4.2"></span>
        <span class="footer-ball home-sec-ball home-sec-ball--6" data-mouse-ball="-30" data-ball-float="4.9"></span>
    </div>

    <div class="container about-ref-container">
        <!-- 1. Centered Heading Composition -->
        <div class="about-ref-heading text-center reveal">
            <span class="sol-ref-eyebrow about-eyebrow-pill">
                @include('frontend.partials.icon', ['name' => 'building'])
                <span>About Our Company</span>
            </span>
            <h2 id="aboutCompanyTitle">
                Building the Future of<br>
                <span class="hero-gradient-text">AI-Powered</span> MLM
            </h2>
            <p>Innovative technology. Transparent business. Endless opportunities.</p>
            <span class="about-heading-bar" aria-hidden="true"></span>
        </div>

        <!-- 2. Main Split Composition: Left 3D Building + Right Stats & Mission -->
        <div class="about-ref-main">
            <!-- Left Side: 3D Corporate AI MLM Company Building + Orbital Rings + Floating Icons -->
            <div class="about-building-stage reveal" aria-label="AI MLM Company futuristic architectural headquarters">
                <div class="about-building-aura" aria-hidden="true"></div>

                <!-- Floating Security Shield & Growth Analytics Glass Tiles -->
                <div class="about-float-tile tile-shield" aria-hidden="true">
                    <picture>
                        <source srcset="{{ asset('frontendassets/images/hero/tile-shield.webp') }}" type="image/webp">
                        <img src="{{ asset('frontendassets/images/hero/tile-shield.png') }}" alt="" width="420" height="420" loading="lazy" decoding="async">
                    </picture>
                </div>
                <div class="about-float-tile tile-growth" aria-hidden="true">
                    <picture>
                        <source srcset="{{ asset('frontendassets/images/hero/tile-growth.webp') }}" type="image/webp">
                        <img src="{{ asset('frontendassets/images/hero/tile-growth.png') }}" alt="" width="420" height="432" loading="lazy" decoding="async">
                    </picture>
                </div>

                <!-- 3D Sapphire Glass Skyscraper Render -->
                <div class="about-building-visual">
                    <picture>
                        <source srcset="{{ asset('frontendassets/images/sections/about-building.webp') }}" type="image/webp">
                        <img src="{{ asset('frontendassets/images/sections/about-building.jpg') }}" alt="AI MLM Company futuristic blue glass corporate headquarters" width="1152" height="864" loading="lazy" decoding="async">
                    </picture>
                </div>

                <!-- Futuristic Orbital Light Ring Sweeping Around Building -->
                <svg class="about-building-orbit" viewBox="0 0 600 220" fill="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="aboutBldOrbitG" x1="20" y1="110" x2="580" y2="110" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#38BDF8" stop-opacity="0.92" />
                            <stop offset="45%" stop-color="#FFFFFF" stop-opacity="0.98" />
                            <stop offset="80%" stop-color="#A855F7" stop-opacity="0.88" />
                            <stop offset="100%" stop-color="#7900E8" stop-opacity="0" />
                        </linearGradient>
                    </defs>
                    <g transform="rotate(-11 300 110)">
                        <path d="M 32 110 A 268 64 0 0 0 568 110" stroke="url(#aboutBldOrbitG)" stroke-width="4.5" stroke-linecap="round" />
                        <path d="M 32 110 A 268 64 0 0 0 568 110" stroke="#FFFFFF" stroke-width="1.5" stroke-opacity="0.9" stroke-linecap="round" />
                    </g>
                </svg>

                <span class="about-building-orb" aria-hidden="true"></span>
            </div>

            <!-- Right Side: 4 Verified Statistic Cards + Our Mission Panel with 3D Globe -->
            <div class="about-right-stack">
                <!-- Top Container: 4 Statistics Glass Cards -->
                <div class="about-stats-shell reveal">
                    @foreach ($aboutStats as $stat)
                        <div class="about-stat-tile">
                            <span class="about-stat-icon" aria-hidden="true">
                                @if ($stat['icon'] === 'users')
                                    <svg viewBox="0 0 36 36" fill="none"><defs><linearGradient id="abSt1" x1="4" y1="6" x2="32" y2="30" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#38BDF8"/><stop offset="100%" stop-color="#174DEB"/></linearGradient></defs><circle cx="18" cy="12" r="4.8" fill="url(#abSt1)"/><path d="M10 27C10 22.8 13.6 20 18 20C22.4 20 26 22.8 26 27H10Z" fill="url(#abSt1)"/><circle cx="9.5" cy="15" r="3.4" fill="#60A5FA"/><path d="M4.5 26C4.5 23 6.8 21.2 9.8 21.2" stroke="#60A5FA" stroke-width="3" stroke-linecap="round"/><circle cx="26.5" cy="15" r="3.4" fill="#60A5FA"/><path d="M31.5 26C31.5 23 29.2 21.2 26.2 21.2" stroke="#60A5FA" stroke-width="3" stroke-linecap="round"/></svg>
                                @elseif ($stat['icon'] === 'handshake')
                                    <svg viewBox="0 0 36 36" fill="none"><defs><linearGradient id="abSt2" x1="4" y1="8" x2="32" y2="28" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#168BFF"/><stop offset="100%" stop-color="#174DEB"/></linearGradient></defs><path d="M6 16L12 10L18 15L24 10L30 16L22 25C20.4 26.6 17.8 26.6 16.2 25L6 16Z" fill="url(#abSt2)"/><path d="M13 18L16.5 21.5M17 15L20.5 18.5" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/></svg>
                                @elseif ($stat['icon'] === 'globe')
                                    <svg viewBox="0 0 36 36" fill="none"><circle cx="18" cy="18" r="11.5" stroke="#087BFF" stroke-width="2.2" fill="rgba(8,123,255,0.08)"/><ellipse cx="18" cy="18" rx="5.5" ry="11.5" stroke="#174DEB" stroke-width="1.8"/><path d="M7 18H29M8.5 13H27.5M8.5 23H27.5" stroke="#168BFF" stroke-width="1.7"/></svg>
                                @else
                                    <svg viewBox="0 0 36 36" fill="none"><defs><linearGradient id="abSt4" x1="8" y1="5" x2="28" y2="31" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#168BFF"/><stop offset="100%" stop-color="#174DEB"/></linearGradient></defs><path d="M18 5.5L8 9.8V17.4C8 23.8 12.2 29.2 18 31C23.8 29.2 28 23.8 28 17.4V9.8L18 5.5Z" fill="url(#abSt4)"/><path d="M14 18.2L16.8 21L22.5 15.2" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                @endif
                            </span>
                            <strong
                                @if (empty($stat['decimal']))
                                    data-count-to="{{ $stat['value'] }}" data-count-suffix="{{ $stat['suffix'] }}"
                                @endif
                            >{{ $stat['value'] }}{{ $stat['suffix'] }}</strong>
                            <span>{{ $stat['label'] }}</span>
                        </div>
                    @endforeach
                </div>

                <!-- Large Horizontal Our Mission Card -->
                <div class="about-mission-card reveal">
                    <div class="about-mission-copy">
                        <span class="about-mission-title-row">
                            <span class="about-mission-star" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.2L22 9.2l-5 4.8 1.2 6.8L12 17.5l-6.2 3.3L7 14 2 9.2l7.1-1L12 2z"/></svg>
                            </span>
                            <strong>Our Mission</strong>
                        </span>
                        <p>To empower people with AI-driven MLM solutions for greater financial freedom.</p>
                        <button type="button" class="about-watch-btn" data-watch-demo-open>
                            <span class="about-watch-play" aria-hidden="true">
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5L8 5.5z" /></svg>
                            </span>
                            <span>Watch Video</span>
                        </button>
                    </div>

                    <div class="about-mission-globe" aria-hidden="true">
                        <div class="about-globe-img">
                            <picture>
                                <source srcset="{{ asset('frontendassets/images/sections/about-globe.webp') }}" type="image/webp">
                                <img src="{{ asset('frontendassets/images/sections/about-globe.jpg') }}" alt="" width="1024" height="1024" loading="lazy" decoding="async">
                            </picture>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Bottom Four Feature Widgets Container -->
        <div class="about-bottom-strip reveal">
            @foreach ($aboutBottomWidgets as $widget)
                <div class="about-bottom-item">
                    <span class="icon-squircle-3d tone-{{ $loop->odd ? 'blue' : 'purple' }}">
                        @include('frontend.partials.icon', ['name' => $widget['icon']])
                    </span>
                    <div>
                        <strong>{{ $widget['title'] }}</strong>
                        <span>{{ $widget['sub'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
