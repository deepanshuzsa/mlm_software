@php
    $ecosystemCards = $ecosystemCards ?? [
        [
            'key' => 'voice',
            'pos' => 'eco-pos-top',
            'arrow' => 'blue',
            'float' => 'float-a',
            'title' => 'AI Voice Assistant',
            'subtitle' => 'Talk • Get • Done',
            'href' => route('frontend.ai-integration') . '#mod-voice',
        ],
        [
            'key' => 'chat',
            'pos' => 'eco-pos-ul',
            'arrow' => 'blue',
            'float' => 'float-b',
            'title' => 'AI Chat Assistant',
            'subtitle' => 'Smart Conversations',
            'href' => route('frontend.ai-integration') . '#mod-chat',
        ],
        [
            'key' => 'expander',
            'pos' => 'eco-pos-ur',
            'arrow' => 'purple',
            'float' => 'float-c',
            'title' => 'AI Text Expander',
            'subtitle' => 'Write • Expand • Improve',
            'href' => route('frontend.ai-integration') . '#mod-plan',
        ],
        [
            'key' => 'nav',
            'pos' => 'eco-pos-ml',
            'arrow' => 'blue',
            'float' => 'float-c',
            'title' => 'AI Navigation',
            'subtitle' => 'Find • Explore • Go',
            'href' => route('frontend.ai-integration') . '#mod-nav',
        ],
        [
            'key' => 'insights',
            'pos' => 'eco-pos-mr',
            'arrow' => 'purple',
            'float' => 'float-a',
            'title' => 'AI Insights',
            'subtitle' => 'Analyze • Grow • Win',
            'href' => route('frontend.ai-integration') . '#mod-plan',
        ],
        [
            'key' => 'form',
            'pos' => 'eco-pos-bl',
            'arrow' => 'blue',
            'float' => 'float-a',
            'title' => 'AI Form Filler',
            'subtitle' => 'Auto • Fill • Submit',
            'href' => route('frontend.ai-integration') . '#mod-form',
        ],
        [
            'key' => 'push',
            'pos' => 'eco-pos-br',
            'arrow' => 'purple',
            'float' => 'float-b',
            'title' => 'Smart Notifications',
            'subtitle' => 'Stay • Notified • Ahead',
            'href' => route('frontend.ai-integration') . '#mod-push',
        ],
        [
            'key' => 'robot',
            'pos' => 'eco-pos-bottom',
            'arrow' => 'purple',
            'float' => 'float-b',
            'title' => 'AI Robotic Active',
            'subtitle' => 'Always On • Always Here',
            'href' => route('frontend.ai-integration') . '#aiModulesSection',
        ],
    ];
@endphp

<!-- SECTION 02 — AI ECOSYSTEM SECTION (Pixel-Matched Circular Orbital Composition) -->
<section id="ai-ecosystem" class="eco-ref-section" data-mouse-zone aria-label="AI Ecosystem">
    @if (!empty($includeAnchor))
        <span id="ai-integration" class="eco-anchor-offset" aria-hidden="true"></span>
    @endif

    <!-- Light Silky Wave & Atmospheric Background -->
    <div class="eco-ref-bg" aria-hidden="true">
        <div class="eco-ref-wave-img">
            <picture>
                <source srcset="{{ asset('frontendassets/images/hero/hero-waves-bg.webp') }}" type="image/webp">
                <img src="{{ asset('frontendassets/images/hero/hero-waves-bg.jpg') }}" alt="" width="1440" height="810" loading="lazy" decoding="async">
            </picture>
        </div>
        <svg class="eco-ref-waves-svg" viewBox="0 0 1440 760" preserveAspectRatio="none">
            <defs>
                <linearGradient id="ecoWaveBottomL" x1="0%" y1="100%" x2="80%" y2="0%">
                    <stop offset="0%" stop-color="#087BFF" stop-opacity="0.72" />
                    <stop offset="55%" stop-color="#7900E8" stop-opacity="0.22" />
                    <stop offset="100%" stop-color="#EAF5FF" stop-opacity="0" />
                </linearGradient>
                <linearGradient id="ecoWaveTopR" x1="100%" y1="0%" x2="20%" y2="100%">
                    <stop offset="0%" stop-color="#7900E8" stop-opacity="0.46" />
                    <stop offset="55%" stop-color="#168BFF" stop-opacity="0.18" />
                    <stop offset="100%" stop-color="#E9E7FF" stop-opacity="0" />
                </linearGradient>
            </defs>
            <path d="M0,760 L0,565 C220,520 430,660 720,760 Z" fill="url(#ecoWaveBottomL)" />
            <path d="M0,640 C260,595 450,700 690,760" stroke="rgba(255,255,255,0.65)" stroke-width="2" fill="none" />
            <path d="M1440,0 L1440,560 C1180,450 960,180 680,0 Z" fill="url(#ecoWaveTopR)" />
            <path d="M840,0 C1080,145 1230,360 1440,460" stroke="rgba(255,255,255,0.5)" stroke-width="2" fill="none" />
        </svg>

        <!-- Floating Translucent Glass Bokeh Spheres -->
        <span class="eco-sphere eco-sphere-tr" data-mouse-ball="-30" data-ball-float="0.4"></span>
        <span class="eco-sphere eco-sphere-ml" data-mouse-ball="36" data-ball-float="1.2"></span>
        <span class="eco-sphere eco-sphere-bl" data-mouse-ball="-34" data-ball-float="2.0"></span>
        <span class="eco-sphere eco-sphere-br" data-mouse-ball="28" data-ball-float="2.9"></span>
        <span class="footer-ball home-sec-ball home-sec-ball--1" data-mouse-ball="42" data-ball-float="0.7"></span>
        <span class="footer-ball home-sec-ball home-sec-ball--2" data-mouse-ball="-26" data-ball-float="1.6"></span>
        <span class="footer-ball home-sec-ball home-sec-ball--3" data-mouse-ball="38" data-ball-float="2.4"></span>
        <span class="footer-ball home-sec-ball home-sec-ball--4" data-mouse-ball="-40" data-ball-float="3.3"></span>
        <span class="footer-ball home-sec-ball home-sec-ball--5" data-mouse-ball="24" data-ball-float="4.1"></span>
        <span class="footer-ball home-sec-ball home-sec-ball--6" data-mouse-ball="-32" data-ball-float="4.8"></span>
    </div>

    <div class="container">
        <div class="eco-ref-stage reveal" data-ai-ecosystem>
            <!-- Central Connected Elliptical Ring, Crosshair Light Beams & Glowing Connection Nodes -->
            <svg class="eco-ref-ring-svg" viewBox="0 0 1200 680" fill="none" aria-hidden="true">
                <defs>
                    <linearGradient id="ecoRingStroke" x1="180" y1="90" x2="1020" y2="590" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#087BFF" stop-opacity="0.72" />
                        <stop offset="50%" stop-color="#174DEB" stop-opacity="0.65" />
                        <stop offset="100%" stop-color="#7900E8" stop-opacity="0.72" />
                    </linearGradient>
                    <linearGradient id="ecoAxisV" x1="600" y1="80" x2="600" y2="600" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#168BFF" stop-opacity="0" />
                        <stop offset="30%" stop-color="#168BFF" stop-opacity="0.35" />
                        <stop offset="50%" stop-color="#FFFFFF" stop-opacity="0.95" />
                        <stop offset="70%" stop-color="#7900E8" stop-opacity="0.35" />
                        <stop offset="100%" stop-color="#7900E8" stop-opacity="0" />
                    </linearGradient>
                    <radialGradient id="ecoBeadBlue" cx="35%" cy="32%" r="65%">
                        <stop offset="0%" stop-color="#E0F2FE" />
                        <stop offset="45%" stop-color="#168BFF" />
                        <stop offset="100%" stop-color="#174DEB" />
                    </radialGradient>
                    <radialGradient id="ecoBeadHalo">
                        <stop offset="0%" stop-color="#087BFF" stop-opacity="0.52" />
                        <stop offset="100%" stop-color="#087BFF" stop-opacity="0" />
                    </radialGradient>
                </defs>

                <!-- Subtle vertical crosshair light ray through centerpiece -->
                <line x1="600" y1="80" x2="600" y2="600" stroke="url(#ecoAxisV)" stroke-width="2" />
                <line x1="250" y1="340" x2="950" y2="340" stroke="rgba(22, 139, 255, 0.20)" stroke-width="1.5" />

                <!-- Secondary inner dashed orbit circle around central AI -->
                <circle cx="600" cy="340" r="196" stroke="rgba(23, 77, 235, 0.16)" stroke-width="1.2" stroke-dasharray="3 6" class="eco-inner-dash" />

                <!-- Main connected oval path linking all 8 cards -->
                <ellipse cx="600" cy="340" rx="372" ry="266" stroke="url(#ecoRingStroke)" stroke-width="1.6" />
                <ellipse cx="600" cy="340" rx="372" ry="266" stroke="#FFFFFF" stroke-width="1.5" stroke-dasharray="5 9" class="eco-outer-dash" opacity="0.72" />

                <!-- Illuminated Blue Beads at exact open orbital junctions -->
                <g class="eco-beads">
                    <circle cx="408" cy="112" r="13" fill="url(#ecoBeadHalo)" /><circle cx="408" cy="112" r="5.5" fill="url(#ecoBeadBlue)" />
                    <circle cx="792" cy="112" r="13" fill="url(#ecoBeadHalo)" /><circle cx="792" cy="112" r="5.5" fill="url(#ecoBeadBlue)" />
                    <circle cx="255" cy="240" r="13" fill="url(#ecoBeadHalo)" /><circle cx="255" cy="240" r="5.5" fill="url(#ecoBeadBlue)" />
                    <circle cx="945" cy="240" r="13" fill="url(#ecoBeadHalo)" /><circle cx="945" cy="240" r="5.5" fill="url(#ecoBeadBlue)" />
                    <circle cx="255" cy="440" r="13" fill="url(#ecoBeadHalo)" /><circle cx="255" cy="440" r="5.5" fill="url(#ecoBeadBlue)" />
                    <circle cx="945" cy="440" r="13" fill="url(#ecoBeadHalo)" /><circle cx="945" cy="440" r="5.5" fill="url(#ecoBeadBlue)" />
                    <circle cx="408" cy="568" r="13" fill="url(#ecoBeadHalo)" /><circle cx="408" cy="568" r="5.5" fill="url(#ecoBeadBlue)" />
                    <circle cx="792" cy="568" r="13" fill="url(#ecoBeadHalo)" /><circle cx="792" cy="568" r="5.5" fill="url(#ecoBeadBlue)" />
                </g>
            </svg>

            <!-- Central Floating 3D Glass AI Centerpiece + Orbital Rings + Layered Platform -->
            <div class="eco-ref-center">
                <div class="eco-ref-glow-core" aria-hidden="true"></div>
                <div class="eco-ref-pedestal" aria-hidden="true">
                    <picture>
                        <source srcset="{{ asset('frontendassets/images/hero/ai-pedestal.webp') }}" type="image/webp">
                        <img src="{{ asset('frontendassets/images/hero/ai-pedestal.png') }}" alt="" width="920" height="288" loading="lazy" decoding="async">
                    </picture>
                    <span class="eco-pedestal-flare"></span>
                </div>

                <!-- Orbital Rings Behind -->
                <svg class="eco-core-orbit back" viewBox="0 0 560 320" fill="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="ecoCoreOrbitBack" x1="30" y1="160" x2="530" y2="160" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#38BDF8" stop-opacity="0.7" />
                            <stop offset="50%" stop-color="#E9E7FF" stop-opacity="0.45" />
                            <stop offset="100%" stop-color="#A855F7" stop-opacity="0.75" />
                        </linearGradient>
                    </defs>
                    <g transform="rotate(-10 280 160)">
                        <path d="M 36 160 A 244 68 0 0 1 524 160" stroke="url(#ecoCoreOrbitBack)" stroke-width="5" stroke-linecap="round" />
                    </g>
                    <g transform="rotate(14 280 160)">
                        <path d="M 52 160 A 228 56 0 0 1 508 160" stroke="rgba(255,255,255,0.65)" stroke-width="2.5" stroke-linecap="round" />
                    </g>
                </svg>

                <!-- Large Floating 3D Glass AI Cube -->
                <div class="eco-ref-cube">
                    <picture>
                        <source srcset="{{ asset('frontendassets/images/hero/ai-core.webp') }}" type="image/webp">
                        <img src="{{ asset('frontendassets/images/hero/ai-core.png') }}" alt="Central 3D AI Engine" width="760" height="757" loading="lazy" decoding="async">
                    </picture>
                </div>

                <!-- Orbital Rings Front -->
                <svg class="eco-core-orbit front" viewBox="0 0 560 320" fill="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="ecoCoreOrbitFront" x1="30" y1="190" x2="530" y2="190" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#168BFF" stop-opacity="0.92" />
                            <stop offset="38%" stop-color="#FFFFFF" stop-opacity="0.96" />
                            <stop offset="72%" stop-color="#C084FC" stop-opacity="0.9" />
                            <stop offset="100%" stop-color="#7900E8" stop-opacity="0.9" />
                        </linearGradient>
                    </defs>
                    <g transform="rotate(-10 280 160)">
                        <path d="M 36 160 A 244 68 0 0 0 524 160" stroke="url(#ecoCoreOrbitFront)" stroke-width="5.5" stroke-linecap="round" />
                        <path d="M 36 160 A 244 68 0 0 0 524 160" stroke="#FFFFFF" stroke-width="1.8" stroke-opacity="0.85" stroke-linecap="round" />
                    </g>
                    <g transform="rotate(14 280 160)">
                        <path d="M 52 160 A 228 56 0 0 0 508 160" stroke="rgba(168, 85, 247, 0.72)" stroke-width="3" stroke-linecap="round" />
                        <path d="M 52 160 A 228 56 0 0 0 508 160" stroke="#FFFFFF" stroke-width="1.2" stroke-opacity="0.7" stroke-linecap="round" />
                    </g>
                </svg>
            </div>

            <!-- 8 Exact Floating Frosted Glass Pill Feature Cards -->
            <div class="eco-cards-layer">
                @foreach ($ecosystemCards as $card)
                    <a href="{{ $card['href'] }}" class="eco-pill-card {{ $card['pos'] }} {{ $card['float'] }}" data-eco-node="{{ $card['key'] }}">
                        <span class="eco-pill-icon" aria-hidden="true">
                            @if ($card['key'] === 'voice')
                                <svg viewBox="0 0 40 40" fill="none">
                                    <defs><linearGradient id="icoVoice" x1="8" y1="4" x2="32" y2="36" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#168BFF"/><stop offset="100%" stop-color="#174DEB"/></linearGradient></defs>
                                    <rect x="14" y="6" width="12" height="19" rx="6" fill="url(#icoVoice)" />
                                    <rect x="16.5" y="9" width="3.5" height="9" rx="1.75" fill="rgba(255,255,255,0.45)" />
                                    <path d="M10 19C10 24.5 14.5 29 20 29C25.5 29 30 24.5 30 19" stroke="url(#icoVoice)" stroke-width="2.8" stroke-linecap="round" />
                                    <path d="M20 29V34M14.5 34H25.5" stroke="url(#icoVoice)" stroke-width="2.8" stroke-linecap="round" />
                                </svg>
                            @elseif ($card['key'] === 'chat')
                                <svg viewBox="0 0 40 40" fill="none">
                                    <defs><linearGradient id="icoChat" x1="4" y1="6" x2="34" y2="34" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#168BFF"/><stop offset="100%" stop-color="#174DEB"/></linearGradient></defs>
                                    <path d="M15 11H31C33.8 11 36 13.2 36 16V25C36 27.8 33.8 30 31 30H24L18 34V30H15" fill="#93C5FD" opacity="0.55" />
                                    <rect x="5" y="7" width="23" height="17" rx="6.5" fill="url(#icoChat)" />
                                    <path d="M9 22L8 29L15 24" fill="url(#icoChat)" />
                                    <circle cx="11.5" cy="15.5" r="1.6" fill="#FFFFFF" /><circle cx="16.5" cy="15.5" r="1.6" fill="#FFFFFF" /><circle cx="21.5" cy="15.5" r="1.6" fill="#FFFFFF" />
                                </svg>
                            @elseif ($card['key'] === 'expander')
                                <svg viewBox="0 0 40 40" fill="none">
                                    <defs><linearGradient id="icoExp1" x1="6" y1="6" x2="26" y2="26" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#168BFF"/><stop offset="100%" stop-color="#174DEB"/></linearGradient><linearGradient id="icoExp2" x1="16" y1="14" x2="34" y2="34" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#4F46E5"/><stop offset="100%" stop-color="#7900E8"/></linearGradient></defs>
                                    <rect x="6" y="7" width="16" height="16" rx="4.5" fill="url(#icoExp1)" />
                                    <rect x="18" y="16" width="16" height="16" rx="4.5" fill="url(#icoExp2)" />
                                    <path d="M11 19L14 11L17 19M12 16.5H16" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M22.5 21H29.5M26 19.5V21M23.5 22.5C24.4 25.4 26.8 27.6 29.2 28.6M28.5 22.5C27.6 25.4 25.2 27.6 22.8 28.6" stroke="#FFFFFF" stroke-width="1.7" stroke-linecap="round" />
                                </svg>
                            @elseif ($card['key'] === 'nav')
                                <svg viewBox="0 0 40 40" fill="none">
                                    <defs><linearGradient id="icoNav" x1="6" y1="8" x2="34" y2="34" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#38BDF8"/><stop offset="45%" stop-color="#087BFF"/><stop offset="100%" stop-color="#174DEB"/></linearGradient></defs>
                                    <path d="M33 7L6 18.5L17.5 22.5L22 34L33 7Z" fill="url(#icoNav)" />
                                    <path d="M33 7L17.5 22.5L22 34L33 7Z" fill="#0F3EC7" opacity="0.28" />
                                </svg>
                            @elseif ($card['key'] === 'insights')
                                <svg viewBox="0 0 40 40" fill="none">
                                    <defs><linearGradient id="icoIns" x1="8" y1="8" x2="34" y2="34" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#4F46E5"/><stop offset="100%" stop-color="#7900E8"/></linearGradient></defs>
                                    <rect x="7" y="23" width="6.5" height="10" rx="2.5" fill="#168BFF" />
                                    <rect x="16.5" y="16" width="6.5" height="17" rx="2.5" fill="#4F46E5" />
                                    <rect x="26" y="8" width="6.5" height="25" rx="2.5" fill="url(#icoIns)" />
                                </svg>
                            @elseif ($card['key'] === 'form')
                                <svg viewBox="0 0 40 40" fill="none">
                                    <defs><linearGradient id="icoForm" x1="7" y1="8" x2="32" y2="34" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#38BDF8"/><stop offset="50%" stop-color="#087BFF"/><stop offset="100%" stop-color="#174DEB"/></linearGradient></defs>
                                    <path d="M7 9.5C7 8.4 7.9 7.5 9 7.5H31C32.1 7.5 33 8.4 33 9.5C33 10.6 32.1 11.5 31 11.5H9C7.9 11.5 7 10.6 7 9.5Z" fill="#60A5FA" />
                                    <path d="M8.5 11.5H31.5L22.8 22.5V31.5L17.2 34V22.5L8.5 11.5Z" fill="url(#icoForm)" />
                                </svg>
                            @elseif ($card['key'] === 'push')
                                <svg viewBox="0 0 40 40" fill="none">
                                    <defs><linearGradient id="icoBell" x1="10" y1="6" x2="30" y2="34" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#168BFF"/><stop offset="100%" stop-color="#174DEB"/></linearGradient></defs>
                                    <path d="M20 7V9.5M12 19C12 14.3 15.6 10.5 20 10.5C24.4 10.5 28 14.3 28 19V25L31.5 28.5H8.5L12 25V19Z" fill="url(#icoBell)" />
                                    <path d="M16.5 29C16.9 31 18.3 32.3 20 32.3C21.7 32.3 23.1 31 23.5 29H16.5Z" fill="#174DEB" />
                                </svg>
                            @else
                                <svg viewBox="0 0 40 40" fill="none">
                                    <defs><linearGradient id="icoBot" x1="8" y1="8" x2="32" y2="34" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#168BFF"/><stop offset="100%" stop-color="#174DEB"/></linearGradient></defs>
                                    <path d="M20 6V10" stroke="#168BFF" stroke-width="2.4" stroke-linecap="round" />
                                    <circle cx="20" cy="5.5" r="2.2" fill="#38BDF8" />
                                    <rect x="6" y="17" width="3" height="8" rx="1.5" fill="#174DEB" />
                                    <rect x="31" y="17" width="3" height="8" rx="1.5" fill="#174DEB" />
                                    <rect x="9" y="10" width="22" height="19" rx="7" fill="url(#icoBot)" />
                                    <rect x="12.5" y="15" width="15" height="8" rx="4" fill="#0F172A" />
                                    <circle cx="16.8" cy="19" r="2" fill="#38BDF8" />
                                    <circle cx="23.2" cy="19" r="2" fill="#38BDF8" />
                                    <path d="M14 31.5C15.8 30.2 24.2 30.2 26 31.5V34H14V31.5Z" fill="#174DEB" />
                                </svg>
                            @endif
                        </span>
                        <span class="eco-pill-copy">
                            <strong>{{ $card['title'] }}</strong>
                            <small>{{ $card['subtitle'] }}</small>
                        </span>
                        <span class="eco-pill-arrow {{ $card['arrow'] }}" aria-hidden="true">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M13 6l6 6-6 6" />
                            </svg>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>
