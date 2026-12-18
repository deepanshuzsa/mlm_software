@extends('frontend.layouts.app')

@section('title', '404 - User or Page Not Found')
@section('description', 'The requested member profile, campaign link, or page could not be found.')
@section('overlay_hero', '1')

@section('content')
<section class="hero-saas inner-hero-saas" aria-labelledby="err404Title" data-mouse-zone>
    <!-- Main-Frontend Matched Background Layer -->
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
                <linearGradient id="err404WaveTL" x1="0%" y1="0%" x2="85%" y2="80%">
                    <stop offset="0%" stop-color="#087BFF" stop-opacity="0.24" />
                    <stop offset="55%" stop-color="#1649E8" stop-opacity="0.09" />
                    <stop offset="100%" stop-color="#7200E8" stop-opacity="0" />
                </linearGradient>
                <linearGradient id="err404WaveBR" x1="100%" y1="100%" x2="15%" y2="10%">
                    <stop offset="0%" stop-color="#7200E8" stop-opacity="0.28" />
                    <stop offset="48%" stop-color="#087BFF" stop-opacity="0.11" />
                    <stop offset="100%" stop-color="#EAF5FF" stop-opacity="0" />
                </linearGradient>
                <linearGradient id="err404SilkTop" x1="1080" y1="20" x2="1440" y2="410" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0" />
                    <stop offset="45%" stop-color="#BAE6FD" stop-opacity="0.72" />
                    <stop offset="78%" stop-color="#F3E8FF" stop-opacity="0.78" />
                    <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0" />
                </linearGradient>
                <linearGradient id="err404SilkBot" x1="0" y1="480" x2="620" y2="750" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#F3E8FF" stop-opacity="0.78" />
                    <stop offset="50%" stop-color="#60A5FA" stop-opacity="0.62" />
                    <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0" />
                </linearGradient>
            </defs>
            <path d="M0,0 L720,0 C510,150 240,240 0,315 Z" fill="url(#err404WaveTL)" />
            <path d="M1440,760 L1440,245 C1150,340 950,580 610,760 Z" fill="url(#err404WaveBR)" />
            <path class="hero-silk-line" d="M1445,18 C1325,135 1235,280 1060,415" stroke="url(#err404SilkTop)" stroke-width="2.4" stroke-linecap="round" />
            <path class="hero-silk-line delay" d="M1455,115 C1350,220 1275,340 1135,455" stroke="url(#err404SilkTop)" stroke-width="1.8" stroke-linecap="round" />
            <path class="hero-silk-line" d="M-10,460 C105,565 160,685 365,730 C495,755 585,745 660,732" stroke="url(#err404SilkBot)" stroke-width="2.4" stroke-linecap="round" />
        </svg>

        <canvas class="hero-particles-canvas" data-hero-particles></canvas>

        <!-- Interactive Mouse-Reactive 3D Spheres (Balls Animation) -->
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
                <nav class="inner-breadcrumb-pill" aria-label="Breadcrumb">
                    <a href="{{ route('frontend.home') }}">Home</a>
                    <span class="sep" aria-hidden="true">/</span>
                    <span aria-current="page">404 Not Found</span>
                </nav>

                <span class="sol-ref-eyebrow">
                    @include('frontend.partials.icon', ['name' => 'alert'])
                    <span>ERROR 404 · USER OR PAGE NOT FOUND</span>
                </span>

                <h1 id="err404Title" class="inner-hero-title">
                    Registered User or <span class="text-gradient">Page Not Found</span>
                </h1>

                <p class="inner-hero-lead">
                    The member profile, campaign link, or page you opened is not registered in our system, or the route may have moved.
                </p>

                <div class="hero-saas-actions">
                    <a href="{{ route('frontend.home') }}" class="btn-hero-primary">
                        <span>Back to Homepage</span>
                        <span class="btn-hero-circle" aria-hidden="true">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M13 6l6 6-6 6" />
                            </svg>
                        </span>
                    </a>

                    <a href="{{ route('frontend.contact') }}" class="btn-hero-watch">
                        <span class="btn-watch-icon" aria-hidden="true">
                            @include('frontend.partials.icon', ['name' => 'phone'])
                        </span>
                        <span>Contact Support</span>
                    </a>
                </div>

                <div class="inner-hero-chips">
                    <span class="inner-hero-chip">
                        @include('frontend.partials.icon', ['name' => 'shield'])
                        <span>404 Status</span>
                    </span>
                    <span class="inner-hero-chip">
                        @include('frontend.partials.icon', ['name' => 'users'])
                        <span>Verified Member Links</span>
                    </span>
                    <span class="inner-hero-chip">
                        @include('frontend.partials.icon', ['name' => 'support'])
                        <span>24/7 Support Desk</span>
                    </span>
                </div>
            </div>

            <!-- Right Side Home-Matched 3D Stage -->
            <div class="inner-hero-stage reveal" data-tilt-stage>
                <div class="inner-stage-halo" aria-hidden="true"></div>
                <div class="inner-stage-outer-ring" aria-hidden="true"></div>
                <div class="inner-stage-orb-ring" aria-hidden="true"></div>

                <div class="inner-stage-pedestal-wrap" data-tilt-layer="10">
                    <picture>
                        <source srcset="{{ asset('frontendassets/images/hero/ai-pedestal.webp') }}" type="image/webp">
                        <img src="{{ asset('frontendassets/images/hero/ai-pedestal.png') }}" alt="" width="760" height="277" decoding="async">
                    </picture>
                </div>

                <!-- Centered 3D Glass 404 Card (flex-centered, no translate(-50%) conflict) -->
                <div class="err404-stage-card" data-tilt-layer="18">
                    <div class="err404-stage-card-inner">
                        <div class="err404-stage-ring" aria-hidden="true"></div>
                        <span class="err404-stage-tag">HTTP STATUS</span>
                        <strong class="err404-stage-num">404</strong>
                        <span class="err404-stage-sub">User or Page Not Found</span>
                    </div>
                </div>

                <div class="inner-stage-float f-tl" data-tilt-layer="22">
                    <img src="{{ asset('frontendassets/images/hero/tile-team.webp') }}" alt="" width="88" height="90">
                </div>
                <div class="inner-stage-float f-tr" data-tilt-layer="24">
                    <img src="{{ asset('frontendassets/images/hero/tile-growth.webp') }}" alt="" width="88" height="90">
                </div>
                <div class="inner-stage-float f-bl" data-tilt-layer="24">
                    <img src="{{ asset('frontendassets/images/hero/tile-shield.webp') }}" alt="" width="86" height="86">
                </div>

                <div class="inner-stage-toast" data-tilt-layer="20">
                    <span class="status-dot err404-dot"></span>
                    <div>
                        <strong>Route Diagnostic · 404</strong>
                        <span>Profile or endpoint not registered</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="inner-wave-section err404-cards-section" aria-labelledby="err404RoutesHeading">
    @include('frontend.partials.section-bg', ['tone' => 'blue'])

    <div class="container">
        <div class="err404-section-head reveal">
            <span class="sol-ref-eyebrow">
                @include('frontend.partials.icon', ['name' => 'compass'])
                <span>QUICK RECOVERY ROUTES</span>
            </span>
            <h2 id="err404RoutesHeading" class="err404-section-title">
                Continue Exploring <span class="text-gradient">MLM Software</span>
            </h2>
            <p class="err404-section-sub">
                Jump straight to our core AI-powered MLM platforms, live demos, or support team.
            </p>
        </div>

        <div class="err404-cards-grid">
            <div class="reveal">
                <a href="{{ route('frontend.home') }}" class="err404-card">
                    <div class="err404-card-top">
                        <span class="err404-card-icon tone-blue">
                            @include('frontend.partials.icon', ['name' => 'spark'])
                        </span>
                        <span class="err404-card-pill">Main Platform</span>
                    </div>
                    <h3>AI-Powered Home</h3>
                    <p>Return to the main showcase for Binary, Matrix, Unilevel, and Hybrid MLM engines.</p>
                    <span class="err404-card-link">
                        <span>Go to Homepage</span>
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </span>
                </a>
            </div>

            <div class="reveal">
                <a href="{{ route('frontend.services') }}" class="err404-card">
                    <div class="err404-card-top">
                        <span class="err404-card-icon tone-purple">
                            @include('frontend.partials.icon', ['name' => 'sitemap'])
                        </span>
                        <span class="err404-card-pill">12+ Plans</span>
                    </div>
                    <h3>MLM Plans &amp; Services</h3>
                    <p>Explore automated commission ledgers, e-wallets, genealogy trees, and Web3 payouts.</p>
                    <span class="err404-card-link">
                        <span>Browse Services</span>
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </span>
                </a>
            </div>

            <div class="reveal">
                <a href="{{ route('frontend.projects') }}" class="err404-card">
                    <div class="err404-card-top">
                        <span class="err404-card-icon tone-indigo">
                            @include('frontend.partials.icon', ['name' => 'grid'])
                        </span>
                        <span class="err404-card-pill">Live Sandboxes</span>
                    </div>
                    <h3>Projects &amp; Live Demos</h3>
                    <p>Test interactive MLM dashboards, distributor mobile apps, and real-time analytics.</p>
                    <span class="err404-card-link">
                        <span>View Projects</span>
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </span>
                </a>
            </div>

            <div class="reveal">
                <a href="{{ route('frontend.contact') }}" class="err404-card">
                    <div class="err404-card-top">
                        <span class="err404-card-icon tone-blue">
                            @include('frontend.partials.icon', ['name' => 'phone'])
                        </span>
                        <span class="err404-card-pill">Architecture Desk</span>
                    </div>
                    <h3>Contact Support</h3>
                    <p>Looking for a specific member referral link or campaign page? Reach out to our team.</p>
                    <span class="err404-card-link">
                        <span>Get in Touch</span>
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </span>
                </a>
            </div>
        </div>
    </div>
</section>

<style>
    .err404-stage-card {
        position: relative;
        z-index: 4;
        margin: 0 auto 44px;
        will-change: transform;
    }

    .err404-stage-card-inner {
        position: relative;
        width: min(290px, 78vw);
        padding: 34px 26px 30px;
        border-radius: 30px;
        background: linear-gradient(155deg, rgba(255, 255, 255, 0.94) 0%, rgba(240, 246, 255, 0.86) 55%, rgba(237, 233, 254, 0.88) 100%);
        backdrop-filter: blur(22px) saturate(1.2);
        -webkit-backdrop-filter: blur(22px) saturate(1.2);
        border: 1.5px solid rgba(255, 255, 255, 0.98);
        box-shadow:
            0 32px 64px -18px rgba(22, 73, 232, 0.28),
            0 8px 24px rgba(114, 0, 232, 0.10),
            inset 0 2px 6px rgba(255, 255, 255, 1);
        text-align: center;
        animation: heroCubeLevitate 5.8s ease-in-out infinite;
    }

    .err404-stage-ring {
        position: absolute;
        inset: -12px;
        border-radius: 38px;
        border: 1.5px dashed rgba(8, 123, 255, 0.24);
        pointer-events: none;
    }

    .err404-stage-tag {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 999px;
        background: rgba(8, 123, 255, 0.10);
        border: 1px solid rgba(8, 123, 255, 0.18);
        color: #1649E8;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        margin-bottom: 10px;
    }

    .err404-stage-num {
        display: block;
        font-family: var(--font-display);
        font-size: clamp(3.6rem, 6vw, 4.75rem);
        font-weight: 800;
        line-height: 0.95;
        letter-spacing: -0.05em;
        background: linear-gradient(135deg, #087BFF 0%, #1649E8 50%, #7200E8 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .err404-stage-sub {
        display: block;
        margin-top: 10px;
        font-size: 0.86rem;
        font-weight: 700;
        color: #475569;
    }

    .err404-dot {
        background: #F59E0B !important;
        box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.2) !important;
    }

    .err404-cards-section {
        padding-top: 64px;
        padding-bottom: 84px;
    }

    .err404-section-head {
        text-align: center;
        max-width: 640px;
        margin: 0 auto 40px;
    }

    .err404-section-title {
        font-family: var(--font-display);
        font-size: clamp(1.75rem, 3vw, 2.4rem);
        font-weight: 700;
        line-height: 1.15;
        margin: 14px 0 10px;
        color: var(--ink);
    }

    .err404-section-sub {
        color: var(--slate);
        font-size: 0.98rem;
        margin: 0;
    }

    .err404-cards-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
        align-items: stretch;
    }

    .err404-cards-grid > .reveal {
        display: flex;
    }

    .err404-card {
        position: relative;
        display: flex;
        flex-direction: column;
        width: 100%;
        padding: 26px 24px;
        border-radius: 26px;
        background: linear-gradient(145deg, rgba(255, 255, 255, 0.92) 0%, rgba(244, 247, 255, 0.84) 60%, rgba(233, 231, 255, 0.86) 100%);
        backdrop-filter: blur(18px) saturate(1.16);
        -webkit-backdrop-filter: blur(18px) saturate(1.16);
        border: 1.5px solid rgba(255, 255, 255, 0.98);
        box-shadow:
            0 20px 44px -18px rgba(23, 77, 235, 0.16),
            0 6px 18px rgba(121, 0, 232, 0.06),
            inset 0 2px 6px rgba(255, 255, 255, 0.98);
        transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.32s ease, border-color 0.32s ease;
        overflow: hidden;
    }

    .err404-card::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(120deg, transparent 20%, rgba(255, 255, 255, 0.65) 50%, transparent 80%);
        transform: translateX(-120%);
        transition: transform 0.65s ease;
        pointer-events: none;
    }

    .err404-card:hover {
        transform: translateY(-7px);
        border-color: rgba(8, 123, 255, 0.38);
        box-shadow:
            0 28px 56px -18px rgba(23, 77, 235, 0.24),
            0 8px 22px rgba(114, 0, 232, 0.10),
            inset 0 2px 6px rgba(255, 255, 255, 1);
    }

    .err404-card:hover::before {
        transform: translateX(120%);
    }

    .err404-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 18px;
    }

    .err404-card-icon {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #FFFFFF;
        font-size: 1.25rem;
        box-shadow: 0 10px 22px rgba(8, 123, 255, 0.22);
        transition: transform 0.32s ease;
    }

    .err404-card:hover .err404-card-icon {
        transform: scale(1.08) rotate(-4deg);
    }

    .err404-card-icon.tone-blue {
        background: linear-gradient(135deg, #087BFF 0%, #1649E8 100%);
    }

    .err404-card-icon.tone-purple {
        background: linear-gradient(135deg, #7200E8 0%, #4F46E5 100%);
    }

    .err404-card-icon.tone-indigo {
        background: linear-gradient(135deg, #1649E8 0%, #7200E8 100%);
    }

    .err404-card-pill {
        font-size: 0.72rem;
        font-weight: 700;
        color: #1649E8;
        background: rgba(8, 123, 255, 0.09);
        border: 1px solid rgba(8, 123, 255, 0.16);
        padding: 4px 10px;
        border-radius: 999px;
        white-space: nowrap;
    }

    .err404-card h3 {
        font-family: var(--font-display);
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--ink);
        margin: 0 0 8px;
    }

    .err404-card p {
        font-size: 0.9rem;
        line-height: 1.58;
        color: var(--slate);
        margin: 0 0 20px;
        flex: 1;
    }

    .err404-card-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.86rem;
        font-weight: 700;
        color: #1649E8;
    }

    .err404-card-link svg {
        transition: transform 0.25s ease;
    }

    .err404-card:hover .err404-card-link svg {
        transform: translateX(4px);
    }

    @media (max-width: 1080px) {
        .err404-cards-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .err404-cards-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection
