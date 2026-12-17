@php
    $heroId = $heroId ?? 'pageHeroTitle';
    $visual = $visual ?? 'ai-core';
    $breadcrumbs = $breadcrumbs ?? [];
    $chips = $chips ?? [];
@endphp

<section class="hero-saas inner-hero-saas" aria-labelledby="{{ $heroId }}" data-mouse-zone>
    <!-- Seamless Home-Matched Background Layer -->
    <div class="hero-bg-stage" aria-hidden="true">
        <div class="hero-bg-wash"></div>
        <div class="hero-ambient-glow glow-a"></div>
        <div class="hero-ambient-glow glow-b"></div>
        <div class="hero-ambient-glow glow-c"></div>
        <div class="hero-wave-photo-wrap">
            <picture>
                <source srcset="{{ asset('frontendassets/images/hero/hero-waves-bg.webp') }}" type="image/webp">
                <img src="{{ asset('frontendassets/images/hero/hero-waves-bg.jpg') }}" alt="" width="1920" height="1080" decoding="async" fetchpriority="high">
            </picture>
        </div>
        <svg class="hero-waves-svg" viewBox="0 0 1440 760" preserveAspectRatio="none" fill="none">
            <defs>
                <linearGradient id="inWaveTL" x1="0%" y1="0%" x2="85%" y2="80%">
                    <stop offset="0%" stop-color="#087BFF" stop-opacity="0.24" />
                    <stop offset="55%" stop-color="#1649E8" stop-opacity="0.09" />
                    <stop offset="100%" stop-color="#7200E8" stop-opacity="0" />
                </linearGradient>
                <linearGradient id="inWaveBR" x1="100%" y1="100%" x2="15%" y2="10%">
                    <stop offset="0%" stop-color="#7200E8" stop-opacity="0.28" />
                    <stop offset="48%" stop-color="#087BFF" stop-opacity="0.11" />
                    <stop offset="100%" stop-color="#EAF5FF" stop-opacity="0" />
                </linearGradient>
                <linearGradient id="inSilkTop" x1="1080" y1="20" x2="1440" y2="410" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0" />
                    <stop offset="45%" stop-color="#BAE6FD" stop-opacity="0.72" />
                    <stop offset="78%" stop-color="#F3E8FF" stop-opacity="0.78" />
                    <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0" />
                </linearGradient>
                <linearGradient id="inSilkBot" x1="0" y1="480" x2="620" y2="750" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#F3E8FF" stop-opacity="0.78" />
                    <stop offset="50%" stop-color="#60A5FA" stop-opacity="0.62" />
                    <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0" />
                </linearGradient>
            </defs>
            <path d="M0,0 L720,0 C510,150 240,240 0,315 Z" fill="url(#inWaveTL)" />
            <path d="M1440,760 L1440,245 C1150,340 950,580 610,760 Z" fill="url(#inWaveBR)" />
            <path class="hero-silk-line" d="M1445,18 C1325,135 1235,280 1060,415" stroke="url(#inSilkTop)" stroke-width="2.4" stroke-linecap="round" />
            <path class="hero-silk-line delay" d="M1455,115 C1350,220 1275,340 1135,455" stroke="url(#inSilkTop)" stroke-width="1.8" stroke-linecap="round" />
            <path class="hero-silk-line" d="M-10,460 C105,565 160,685 365,730 C495,755 585,745 660,732" stroke="url(#inSilkBot)" stroke-width="2.4" stroke-linecap="round" />
        </svg>

        <canvas class="hero-particles-canvas" data-hero-particles></canvas>

        <!-- Interactive Mouse-Reactive 3D Spheres -->
        <span class="inner-hero-ball inner-hero-ball--1" data-mouse-ball="-32" data-ball-float="0.3"></span>
        <span class="inner-hero-ball inner-hero-ball--2" data-mouse-ball="36" data-ball-float="1.4"></span>
        <span class="inner-hero-ball inner-hero-ball--3" data-mouse-ball="-24" data-ball-float="2.5"></span>
        <span class="inner-hero-ball inner-hero-ball--4" data-mouse-ball="42" data-ball-float="3.6"></span>
        <span class="inner-hero-ball inner-hero-ball--5" data-mouse-ball="-28" data-ball-float="4.8"></span>
        <span class="hero-dots dots-left"></span>
        <span class="hero-dots dots-right"></span>
        <div class="hero-bottom-fade"></div>
    </div>

    <div class="container hero-saas-inner">
        <div class="inner-hero-grid">
            <div class="inner-hero-copy reveal">
                @if (!empty($breadcrumbs))
                    <nav class="inner-breadcrumb-pill" aria-label="Breadcrumb">
                        @foreach ($breadcrumbs as $bc)
                            @if (!empty($bc['url']))
                                <a href="{{ $bc['url'] }}">{{ $bc['label'] }}</a>
                                <span class="sep" aria-hidden="true">/</span>
                            @else
                                <span aria-current="page">{{ $bc['label'] }}</span>
                            @endif
                        @endforeach
                    </nav>
                @endif

                <span class="sol-ref-eyebrow">
                    @include('frontend.partials.icon', ['name' => $badgeIcon ?? 'spark'])
                    <span>{{ $badge }}</span>
                </span>

                <h1 id="{{ $heroId }}" class="inner-hero-title">{!! $titleHtml !!}</h1>

                @if (!empty($lead))
                    <p class="inner-hero-lead">{{ $lead }}</p>
                @endif

                @if (!empty($primaryBtn) || !empty($secondaryBtn))
                    <div class="hero-saas-actions">
                        @if (!empty($primaryBtn))
                            <a
                                href="{{ $primaryBtn['href'] }}"
                                class="btn-hero-primary"
                                @if (!empty($primaryBtn['modal'])) data-demo-open @endif
                                @if (!empty($primaryBtn['target'])) target="{{ $primaryBtn['target'] }}" rel="noopener noreferrer" @endif
                            >
                                <span>{{ $primaryBtn['label'] }}</span>
                                <span class="btn-hero-circle" aria-hidden="true">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M5 12h14M13 6l6 6-6 6" />
                                    </svg>
                                </span>
                            </a>
                        @endif

                        @if (!empty($secondaryBtn))
                            <a
                                href="{{ $secondaryBtn['href'] }}"
                                class="btn-hero-watch"
                                @if (!empty($secondaryBtn['watch'])) data-watch-demo-open @endif
                                @if (!empty($secondaryBtn['target'])) target="{{ $secondaryBtn['target'] }}" rel="noopener noreferrer" @endif
                            >
                                <span class="btn-watch-icon" aria-hidden="true">
                                    @include('frontend.partials.icon', ['name' => $secondaryBtn['icon'] ?? 'spark'])
                                </span>
                                <span>{{ $secondaryBtn['label'] }}</span>
                            </a>
                        @endif
                    </div>
                @endif

                @if (!empty($chips))
                    <div class="inner-hero-chips">
                        @foreach ($chips as $chip)
                            <span class="inner-hero-chip">
                                @include('frontend.partials.icon', ['name' => $chip['icon'] ?? 'check'])
                                <span>{{ $chip['label'] }}</span>
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Right Side Home-Matched 3D Stage -->
            <div class="inner-hero-stage reveal" data-tilt-stage>
                <div class="inner-stage-halo" aria-hidden="true"></div>
                <div class="inner-stage-outer-ring" aria-hidden="true"></div>

                @if ($visual === 'building')
                    <div class="inner-stage-orb-ring" aria-hidden="true"></div>
                    <div class="inner-stage-media is-building" data-tilt-layer="16">
                        <picture>
                            <source srcset="{{ asset('frontendassets/images/sections/about-building.webp') }}" type="image/webp">
                            <img src="{{ asset('frontendassets/images/sections/about-building.jpg') }}" alt="AI MLM Company futuristic headquarters" width="1152" height="864" decoding="async">
                        </picture>
                    </div>
                    <div class="inner-stage-float f-tl" data-tilt-layer="22">
                        <img src="{{ asset('frontendassets/images/hero/tile-shield.webp') }}" alt="" width="92" height="92">
                    </div>
                    <div class="inner-stage-float f-br" data-tilt-layer="25">
                        <img src="{{ asset('frontendassets/images/hero/tile-growth.webp') }}" alt="" width="92" height="94">
                    </div>
                @elseif ($visual === 'mobile')
                    <div class="inner-stage-orb-ring" aria-hidden="true"></div>
                    <div class="inner-stage-media is-soft-cutout" data-tilt-layer="16">
                        <picture>
                            <source srcset="{{ asset('frontendassets/images/sections/mobile-dual-phones.webp') }}" type="image/webp">
                            <img src="{{ asset('frontendassets/images/sections/mobile-dual-phones.jpg') }}" alt="Dual iOS and Android MLM mobile application 3D preview" width="1152" height="864" decoding="async">
                        </picture>
                    </div>
                    <div class="inner-stage-float f-tl" data-tilt-layer="22">
                        <img src="{{ asset('frontendassets/images/hero/tile-team.webp') }}" alt="" width="90" height="92">
                    </div>
                    <div class="inner-stage-float f-tr" data-tilt-layer="25">
                        <img src="{{ asset('frontendassets/images/hero/tile-shield.webp') }}" alt="" width="90" height="90">
                    </div>
                    <div class="inner-stage-float f-bl" data-tilt-layer="24">
                        <img src="{{ asset('frontendassets/images/hero/tile-growth.webp') }}" alt="" width="86" height="88">
                    </div>
                    <div class="inner-stage-toast" data-tilt-layer="20">
                        <span class="status-dot"></span>
                        <div>
                            <strong>Android &amp; iOS Ready</strong>
                            <span>Wallet · Genealogy · Push Alerts</span>
                        </div>
                    </div>
                @elseif ($visual === 'prism')
                    <div class="inner-stage-orb-ring" aria-hidden="true"></div>
                    <div class="inner-stage-media is-soft-cutout is-prism" data-tilt-layer="16">
                        <picture>
                            <source srcset="{{ asset('frontendassets/images/sections/bento-ai-prism.webp') }}" type="image/webp">
                            <img src="{{ asset('frontendassets/images/sections/bento-ai-prism.jpg') }}" alt="3D Frosted Glass AI Consultation Core" width="1024" height="1024" decoding="async">
                        </picture>
                    </div>
                    <div class="inner-stage-float f-tl" data-tilt-layer="22">
                        <img src="{{ asset('frontendassets/images/hero/tile-handshake.webp') }}" alt="" width="92" height="94">
                    </div>
                    <div class="inner-stage-float f-tr" data-tilt-layer="25">
                        <img src="{{ asset('frontendassets/images/hero/tile-growth.webp') }}" alt="" width="88" height="90">
                    </div>
                    <div class="inner-stage-float f-bl" data-tilt-layer="24">
                        <img src="{{ asset('frontendassets/images/hero/tile-shield.webp') }}" alt="" width="88" height="88">
                    </div>
                    <div class="inner-stage-toast" data-tilt-layer="20">
                        <span class="status-dot"></span>
                        <div>
                            <strong>Architecture Desk Online</strong>
                            <span>Mon–Sat · Fast Consultation</span>
                        </div>
                    </div>
                @elseif ($visual === 'ecosystem')
                    <div class="inner-stage-orb-ring" aria-hidden="true"></div>
                    <div class="inner-stage-pedestal-wrap" data-tilt-layer="10">
                        <picture>
                            <source srcset="{{ asset('frontendassets/images/hero/ai-pedestal.webp') }}" type="image/webp">
                            <img src="{{ asset('frontendassets/images/hero/ai-pedestal.png') }}" alt="" width="760" height="277" decoding="async">
                        </picture>
                    </div>
                    <div class="inner-stage-ai-core" data-tilt-layer="16">
                        <picture>
                            <source srcset="{{ asset('frontendassets/images/hero/ai-core.webp') }}" type="image/webp">
                            <img src="{{ asset('frontendassets/images/hero/ai-core.png') }}" alt="3D Glass AI Integration Core" width="760" height="757" decoding="async">
                        </picture>
                    </div>
                    <div class="inner-stage-float f-tl" data-tilt-layer="22">
                        <img src="{{ asset('frontendassets/images/hero/tile-team.webp') }}" alt="" width="90" height="92">
                    </div>
                    <div class="inner-stage-float f-tr" data-tilt-layer="24">
                        <img src="{{ asset('frontendassets/images/hero/tile-growth.webp') }}" alt="" width="90" height="92">
                    </div>
                    <div class="inner-stage-float f-bl" data-tilt-layer="26">
                        <img src="{{ asset('frontendassets/images/hero/tile-handshake.webp') }}" alt="" width="88" height="90">
                    </div>
                    <div class="inner-stage-float f-br" data-tilt-layer="24">
                        <img src="{{ asset('frontendassets/images/hero/tile-shield.webp') }}" alt="" width="90" height="90">
                    </div>
                @elseif ($visual === 'projects-showcase')
                    <div class="inner-stage-orb-ring" aria-hidden="true"></div>
                    <div class="proj-hero-collage" data-tilt-layer="14">
                        <div class="proj-hero-main-frame">
                            <picture>
                                <source srcset="{{ asset('frontendassets/images/sections/mlm-command-dashboard.webp') }}" type="image/webp">
                                <img src="{{ asset('frontendassets/images/sections/mlm-command-dashboard.jpg') }}" alt="AI MLM Enterprise Command Center Demo" width="1152" height="864" decoding="async">
                            </picture>
                        </div>
                        <div class="proj-hero-float-card is-top-left" data-tilt-layer="22">
                            <picture>
                                <source srcset="{{ asset('frontendassets/images/sections/mlm-mobile-screens-3d.webp') }}" type="image/webp">
                                <img src="{{ asset('frontendassets/images/sections/mlm-mobile-screens-3d.jpg') }}" alt="Distributor Mobile App Screens" width="1152" height="864" decoding="async">
                            </picture>
                            <span>iOS &amp; Android Apps</span>
                        </div>
                        <div class="proj-hero-float-card is-top-right" data-tilt-layer="24">
                            <picture>
                                <source srcset="{{ asset('frontendassets/images/sections/mlm-genealogy-3d.webp') }}" type="image/webp">
                                <img src="{{ asset('frontendassets/images/sections/mlm-genealogy-3d.jpg') }}" alt="Interactive Genealogy &amp; Matrix Engine" width="1152" height="864" decoding="async">
                            </picture>
                            <span>Genealogy &amp; Matrix</span>
                        </div>
                        <div class="proj-hero-float-card is-bottom-left" data-tilt-layer="26">
                            <picture>
                                <source srcset="{{ asset('frontendassets/images/sections/mlm-wallet-payouts-3d.webp') }}" type="image/webp">
                                <img src="{{ asset('frontendassets/images/sections/mlm-wallet-payouts-3d.jpg') }}" alt="Ledger Wallet &amp; Automated Payouts" width="1152" height="864" decoding="async">
                            </picture>
                            <span>E-Wallet &amp; Payouts</span>
                        </div>
                    </div>
                    <div class="inner-stage-toast" data-tilt-layer="20">
                        <span class="status-dot"></span>
                        <div>
                            <strong>{{ $stageToastTitle ?? 'Interactive Live Sandboxes' }}</strong>
                            <span>{{ $stageToastSub ?? 'Binary · Matrix · E-Commerce · Mobile' }}</span>
                        </div>
                    </div>
                @elseif ($visual === 'dashboard')
                    <div class="inner-stage-orb-ring" aria-hidden="true"></div>
                    <div class="inner-stage-media is-soft-cutout" data-tilt-layer="16">
                        <picture>
                            <source srcset="{{ asset('frontendassets/images/sections/mlm-command-dashboard.webp') }}" type="image/webp">
                            <img src="{{ asset('frontendassets/images/sections/mlm-command-dashboard.jpg') }}" alt="3D MLM Enterprise Command Dashboard" width="1152" height="864" decoding="async">
                        </picture>
                    </div>
                    <div class="inner-stage-float f-tl" data-tilt-layer="22">
                        <img src="{{ asset('frontendassets/images/hero/tile-team.webp') }}" alt="" width="90" height="92">
                    </div>
                    <div class="inner-stage-float f-tr" data-tilt-layer="25">
                        <img src="{{ asset('frontendassets/images/hero/tile-growth.webp') }}" alt="" width="90" height="92">
                    </div>
                    <div class="inner-stage-float f-bl" data-tilt-layer="24">
                        <img src="{{ asset('frontendassets/images/hero/tile-shield.webp') }}" alt="" width="88" height="88">
                    </div>
                    <div class="inner-stage-toast" data-tilt-layer="20">
                        <span class="status-dot"></span>
                        <div>
                            <strong>24 Enterprise Modules</strong>
                            <span>Compensation · Ledger · AI Suite</span>
                        </div>
                    </div>
                @elseif ($visual === 'collab')
                    <div class="inner-stage-orb-ring" aria-hidden="true"></div>
                    <div class="inner-stage-media is-soft-cutout" data-tilt-layer="16">
                        <picture>
                            <source srcset="{{ asset('frontendassets/images/sections/mlm-contact-collab-3d.webp') }}" type="image/webp">
                            <img src="{{ asset('frontendassets/images/sections/mlm-contact-collab-3d.jpg') }}" alt="3D MLM Architecture Consultation Desk" width="1152" height="864" decoding="async">
                        </picture>
                    </div>
                    <div class="inner-stage-float f-tl" data-tilt-layer="22">
                        <img src="{{ asset('frontendassets/images/hero/tile-handshake.webp') }}" alt="" width="92" height="94">
                    </div>
                    <div class="inner-stage-float f-tr" data-tilt-layer="25">
                        <img src="{{ asset('frontendassets/images/hero/tile-growth.webp') }}" alt="" width="88" height="90">
                    </div>
                    <div class="inner-stage-float f-bl" data-tilt-layer="24">
                        <img src="{{ asset('frontendassets/images/hero/tile-shield.webp') }}" alt="" width="88" height="88">
                    </div>
                    <div class="inner-stage-toast" data-tilt-layer="20">
                        <span class="status-dot"></span>
                        <div>
                            <strong>Architecture Desk Online</strong>
                            <span>Mon–Sat · Fast Consultation</span>
                        </div>
                    </div>
                @elseif ($visual === 'ai-editorial')
                    <div class="inner-stage-orb-ring" aria-hidden="true"></div>
                    <div class="inner-stage-media is-soft-cutout" data-tilt-layer="16">
                        <picture>
                            <source srcset="{{ asset('frontendassets/images/sections/mlm-ai-automation-hero.webp') }}" type="image/webp">
                            <img src="{{ asset('frontendassets/images/sections/mlm-ai-automation-hero.jpg') }}" alt="3D AI MLM Automation Architecture" width="1344" height="756" decoding="async">
                        </picture>
                    </div>
                    <div class="inner-stage-float f-tl" data-tilt-layer="22">
                        <img src="{{ asset('frontendassets/images/hero/tile-growth.webp') }}" alt="" width="90" height="92">
                    </div>
                    <div class="inner-stage-float f-tr" data-tilt-layer="25">
                        <img src="{{ asset('frontendassets/images/hero/tile-shield.webp') }}" alt="" width="88" height="88">
                    </div>
                    <div class="inner-stage-toast" data-tilt-layer="20">
                        <span class="status-dot"></span>
                        <div>
                            <strong>MLM Architecture Guides</strong>
                            <span>Plans · Ledgers · Mobile · AI</span>
                        </div>
                    </div>
                @elseif ($visual === 'globe')
                    <div class="inner-stage-orb-ring" aria-hidden="true"></div>
                    <div class="inner-stage-media is-globe" data-tilt-layer="16">
                        <picture>
                            <source srcset="{{ asset('frontendassets/images/sections/about-globe.webp') }}" type="image/webp">
                            <img src="{{ asset('frontendassets/images/sections/about-globe.jpg') }}" alt="Global AI MLM Technology Network" width="1024" height="1024" decoding="async">
                        </picture>
                    </div>
                    <div class="inner-stage-float f-tl" data-tilt-layer="24">
                        <img src="{{ asset('frontendassets/images/hero/tile-growth.webp') }}" alt="" width="92" height="94">
                    </div>
                    <div class="inner-stage-float f-tr" data-tilt-layer="22">
                        <img src="{{ asset('frontendassets/images/hero/tile-shield.webp') }}" alt="" width="88" height="88">
                    </div>
                    <div class="inner-stage-float f-bl" data-tilt-layer="24">
                        <img src="{{ asset('frontendassets/images/hero/tile-handshake.webp') }}" alt="" width="88" height="90">
                    </div>
                    <div class="inner-stage-toast" data-tilt-layer="20">
                        <span class="status-dot"></span>
                        <div>
                            <strong>{{ $stageToastTitle ?? '500+ Global Launches' }}</strong>
                            <span>{{ $stageToastSub ?? '10+ Years · Ledger-Verified Engineering' }}</span>
                        </div>
                    </div>
                @elseif ($visual === 'blog-featured' && !empty($featuredImage))
                    <div class="inner-stage-media is-article-card" data-tilt-layer="12">
                        <img src="{{ $featuredImage }}" alt="{{ $featuredAlt ?? 'Article visual' }}" decoding="async">
                    </div>
                @else
                    <div class="inner-stage-orb-ring" aria-hidden="true"></div>
                    <div class="inner-stage-pedestal-wrap" data-tilt-layer="10">
                        <picture>
                            <source srcset="{{ asset('frontendassets/images/hero/ai-pedestal.webp') }}" type="image/webp">
                            <img src="{{ asset('frontendassets/images/hero/ai-pedestal.png') }}" alt="" width="760" height="277" decoding="async">
                        </picture>
                    </div>
                    <div class="inner-stage-ai-core" data-tilt-layer="16">
                        <picture>
                            <source srcset="{{ asset('frontendassets/images/hero/ai-core.webp') }}" type="image/webp">
                            <img src="{{ asset('frontendassets/images/hero/ai-core.png') }}" alt="3D Glass AI Engine" width="760" height="757" decoding="async">
                        </picture>
                    </div>
                    <div class="inner-stage-float f-tl" data-tilt-layer="22">
                        <img src="{{ asset('frontendassets/images/hero/tile-team.webp') }}" alt="" width="90" height="92">
                    </div>
                    <div class="inner-stage-float f-tr" data-tilt-layer="24">
                        <img src="{{ asset('frontendassets/images/hero/tile-growth.webp') }}" alt="" width="90" height="92">
                    </div>
                    <div class="inner-stage-float f-bl" data-tilt-layer="24">
                        <img src="{{ asset('frontendassets/images/hero/tile-handshake.webp') }}" alt="" width="88" height="90">
                    </div>
                    <div class="inner-stage-float f-br" data-tilt-layer="25">
                        <img src="{{ asset('frontendassets/images/hero/tile-shield.webp') }}" alt="" width="90" height="90">
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

