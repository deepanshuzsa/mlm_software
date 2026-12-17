@extends('frontend.layouts.app')

@section('title', 'AI-Powered MLM Software Development Company')
@section('description', 'Intelligent MLM software powered by AI. Enterprise Binary, Matrix, Unilevel, Hybrid, and Blockchain MLM platforms with automated payouts, e-wallets, mobile apps, and 6 native AI modules.')
@section('image', asset('uploads/P1778754121.jpg'))

@php
    $whatsAppUrl = 'https://api.whatsapp.com/send?phone=919058521613';

    /* SECTION 01 — Bottom 4 Bento Cards Data */
    $solBentoCards = [
        [
            'id' => 'wallet-payout-system',
            'badgeIcon' => 'wallet',
            'badge' => 'Leader-First',
            'tone' => 'blue',
            'title' => 'Smart E-Wallet & Payouts',
            'text' => 'Segregated wallets with TDS deductions. Instant payouts.',
            'art' => 'wallet',
            'href' => route('frontend.services') . '#wallet-payout-system',
        ],
        [
            'id' => 'commission-analytics',
            'badgeIcon' => 'chart',
            'badge' => 'AI Analytics',
            'tone' => 'indigo',
            'title' => 'Audited Commission AI',
            'text' => 'Deterministic capping and anomaly flagging.',
            'art' => 'chart',
            'href' => route('frontend.services') . '#wallet-payout-system',
        ],
        [
            'id' => 'genealogy-explorer',
            'badgeIcon' => 'sitemap',
            'badge' => 'Tree Explorer',
            'tone' => 'blue',
            'title' => 'Interactive Tree Explorer',
            'text' => 'Lag-free sponsors and placement hierarchy.',
            'art' => 'tree',
            'href' => route('frontend.services') . '#binary-mlm-software',
        ],
        [
            'id' => 'mobile-mlm-apps',
            'badgeIcon' => 'mobile',
            'badge' => 'Multi-Platform',
            'tone' => 'indigo',
            'title' => 'Distributor & Mobile Apps',
            'text' => 'iOS & Android apps for real-time business.',
            'art' => 'phone',
            'href' => route('frontend.mobile-app'),
        ],
    ];

    /* SECTION 02 — Exact 8 Orbital AI Ecosystem Feature Cards */
    $ecosystemCards = [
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
            'href' => route('frontend.ai-integration') . '#mod-navigation',
        ],
        [
            'key' => 'insights',
            'pos' => 'eco-pos-mr',
            'arrow' => 'purple',
            'float' => 'float-a',
            'title' => 'AI Insights',
            'subtitle' => 'Analyze • Grow • Win',
            'href' => route('frontend.ai-integration') . '#mod-insights',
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
            'href' => route('frontend.ai-integration'),
        ],
    ];

    /* SECTION 04 uses shared partials/about-company-section.blade.php */

    /* SECTION 03 — All 12 MLM Software Types We Build (Synced to Platform Catalog) */
    $mlmSoftwareTypes = [
        [
            'category' => 'compensation',
            'tone' => 'blue',
            'icon' => 'sitemap',
            'badge' => 'Dual-Leg Engine',
            'title' => 'Binary MLM Software',
            'text' => 'Left-right team placement, pair matching, spillover, capping & flushing.',
            'rule' => '1:1 / 2:1 Pair Rules',
            'href' => route('frontend.services') . '#binary-mlm-software',
        ],
        [
            'category' => 'compensation',
            'tone' => 'purple',
            'icon' => 'grid',
            'badge' => '2x2 · 3x9 · 5x7',
            'title' => 'Matrix MLM Software',
            'text' => 'Fixed-width forced matrices with auto spillover and stage cycling bonuses.',
            'rule' => 'Forced Matrix Depth',
            'href' => route('frontend.services') . '#matrix-mlm-software',
        ],
        [
            'category' => 'compensation',
            'tone' => 'indigo',
            'icon' => 'layer',
            'badge' => 'Unlimited Width',
            'title' => 'Unilevel MLM Software',
            'text' => 'Clean sponsor trees with deep level commissions and leadership overrides.',
            'rule' => 'Level Overrides',
            'href' => route('frontend.services') . '#unilevel-mlm-software',
        ],
        [
            'category' => 'compensation',
            'tone' => 'blue',
            'icon' => 'users',
            'badge' => 'Rank Differential',
            'title' => 'Generation MLM Software',
            'text' => 'Gap commissions, rank qualification gates, and multi-generation volume tracking.',
            'rule' => 'Generation Pools',
            'href' => route('frontend.services') . '#generation-mlm-software',
        ],
        [
            'category' => 'compensation',
            'tone' => 'purple',
            'icon' => 'puzzle',
            'badge' => 'Auto-Split Boards',
            'title' => 'Board Cycling MLM',
            'text' => 'Stage progression matrices, automated board splits, and reward tracking.',
            'rule' => 'Stage Re-Entry',
            'href' => route('frontend.services') . '#board-mlm-software',
        ],
        [
            'category' => 'compensation',
            'tone' => 'indigo',
            'icon' => 'sliders',
            'badge' => 'Monoline + Hybrid',
            'title' => 'Single Leg & Hybrid MLM',
            'text' => 'Single-line models or bespoke combinations of Binary, Matrix & Unilevel.',
            'rule' => 'Custom Formula Engine',
            'href' => route('frontend.services') . '#single-leg-mlm-software',
        ],
        [
            'category' => 'commerce',
            'tone' => 'blue',
            'icon' => 'store',
            'badge' => 'BV / PV Storefront',
            'title' => 'E-Commerce MLM Software',
            'text' => 'Catalog checkout, tax & invoices, coupons, shipping, and instant BV triggers.',
            'rule' => 'Order-to-Payout Sync',
            'href' => route('frontend.services') . '#ecommerce-mlm-software',
        ],
        [
            'category' => 'commerce',
            'tone' => 'purple',
            'icon' => 'cart',
            'badge' => 'Repeat Volume',
            'title' => 'Repurchase & Loyalty MLM',
            'text' => 'Monthly product PV qualifications, self-purchase cashback & retention bonuses.',
            'rule' => 'Recurring PV Flow',
            'href' => route('frontend.services') . '#repurchase-modules',
        ],
        [
            'category' => 'commerce',
            'tone' => 'indigo',
            'icon' => 'calendar',
            'badge' => 'Package Renewals',
            'title' => 'Subscription MLM Software',
            'text' => 'Scheduled plan renewals, gated member tiers, and recurring residual income.',
            'rule' => 'Auto-Renewal Billing',
            'href' => route('frontend.services') . '#subscription-modules',
        ],
        [
            'category' => 'nextgen',
            'tone' => 'blue',
            'icon' => 'coin',
            'badge' => 'BSC / Polygon Web3',
            'title' => 'Crypto & Blockchain MLM',
            'text' => 'Smart-contract payout rails, token balances, and verifiable Web3 wallet ledgers.',
            'rule' => 'Smart Contract Ready',
            'href' => route('frontend.services') . '#crypto-mlm-software',
        ],
        [
            'category' => 'nextgen',
            'tone' => 'purple',
            'icon' => 'receipt',
            'badge' => 'Utility & Agents',
            'title' => 'Recharge, BBPS & DMT MLM',
            'text' => 'Mobile recharge, domestic money transfer, agent commissions & settlement logs.',
            'rule' => 'API Settlement',
            'href' => route('frontend.services') . '#recharge-dmt-modules',
        ],
        [
            'category' => 'nextgen',
            'tone' => 'indigo',
            'icon' => 'ai',
            'badge' => 'Wallets + Apps + AI',
            'title' => 'Full AI & Mobile MLM Suite',
            'text' => 'Double-entry e-wallets, native iOS/Android apps, and 6 built-in AI assistants.',
            'rule' => 'Complete SaaS Stack',
            'href' => route('frontend.ai-integration'),
        ],
    ];
@endphp

@section('content')
    <div class="home-page enterprise-saas">
        <!-- 4. HERO SECTION (Exact Reference Match) -->
        <section class="hero-saas" data-hero-mouse-zone aria-labelledby="homeHeroTitle">
            <!-- Animated Layered Silky 3D Wave Background, Flowing Lines, Glows & Particles -->
            <div class="hero-bg-stage" aria-hidden="true">
                <div class="hero-bg-wash"></div>

                <!-- Exact Reference Silky 3D Satin Wave Backdrop -->
                <div class="hero-wave-photo-wrap">
                    <picture>
                        <source srcset="{{ asset('frontendassets/images/hero/hero-waves-bg.webp') }}" type="image/webp">
                        <img src="{{ asset('frontendassets/images/hero/hero-waves-bg.jpg') }}" alt="" width="1920" height="1080" decoding="async" fetchpriority="high">
                    </picture>
                </div>

                <!-- Animated Flowing Silk Light Lines Along Side Waves -->
                <svg class="hero-waves-svg" viewBox="0 0 1440 820" preserveAspectRatio="none" fill="none">
                    <defs>
                        <linearGradient id="silkLineTop" x1="1080" y1="20" x2="1440" y2="410" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0" />
                            <stop offset="45%" stop-color="#BAE6FD" stop-opacity="0.72" />
                            <stop offset="78%" stop-color="#F3E8FF" stop-opacity="0.78" />
                            <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0" />
                        </linearGradient>
                        <linearGradient id="silkLineBot" x1="0" y1="510" x2="620" y2="800" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#F3E8FF" stop-opacity="0.78" />
                            <stop offset="50%" stop-color="#60A5FA" stop-opacity="0.62" />
                            <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0" />
                        </linearGradient>
                        <filter id="silkGlow" x="-20%" y="-20%" width="140%" height="140%">
                            <feGaussianBlur stdDeviation="2.5" result="blur" />
                            <feMerge>
                                <feMergeNode in="blur" />
                                <feMergeNode in="SourceGraphic" />
                            </feMerge>
                        </filter>
                    </defs>
                    <!-- Flowing silk light streaks hugging the top-right & bottom-left satin waves -->
                    <path class="hero-silk-line" filter="url(#silkGlow)" d="M1445,18 C1325,135 1235,280 1060,415" stroke="url(#silkLineTop)" stroke-width="2.4" stroke-linecap="round" />
                    <path class="hero-silk-line delay" filter="url(#silkGlow)" d="M1455,115 C1350,220 1275,340 1135,455" stroke="url(#silkLineTop)" stroke-width="1.8" stroke-linecap="round" />
                    <path class="hero-silk-line" filter="url(#silkGlow)" d="M-10,490 C105,595 160,725 365,775 C495,805 585,795 660,782" stroke="url(#silkLineBot)" stroke-width="2.4" stroke-linecap="round" />
                </svg>

                <div class="hero-ambient-glow glow-a"></div>
                <div class="hero-ambient-glow glow-b"></div>
                <div class="hero-ambient-glow glow-c"></div>

                <!-- Subtle Dot Grids (Bottom Left & Bottom Right) -->
                <div class="hero-dots hero-dots-left"></div>
                <div class="hero-dots hero-dots-right"></div>

                <!-- Smooth bottom fade into next section -->
                <div class="hero-bottom-fade"></div>

                <!-- Lightweight Ambient Particles -->
                <canvas class="hero-particles-canvas" data-hero-particles></canvas>

                <!-- Floating Ambient 3D Balls (Mouse-Interactive) -->
                <span class="hero-mouse-ball hero-ball-lavender" data-mouse-ball="-24" data-ball-float="0"></span>
                <span class="hero-mouse-ball hero-ball-pearl" data-mouse-ball="20" data-ball-float="2.1"></span>
                <span class="footer-ball home-hero-ball home-hero-ball--1" data-mouse-ball="34" data-ball-float="0.8"></span>
                <span class="footer-ball home-hero-ball home-hero-ball--2" data-mouse-ball="-30" data-ball-float="1.7"></span>
                <span class="footer-ball home-hero-ball home-hero-ball--3" data-mouse-ball="42" data-ball-float="2.5"></span>
                <span class="footer-ball home-hero-ball home-hero-ball--4" data-mouse-ball="-36" data-ball-float="3.2"></span>
                <span class="footer-ball home-hero-ball home-hero-ball--5" data-mouse-ball="28" data-ball-float="4.1"></span>
                <span class="footer-ball home-hero-ball home-hero-ball--6" data-mouse-ball="-22" data-ball-float="4.9"></span>
            </div>

            <div class="container hero-saas-inner">
                <div class="hero-saas-grid">
                    <!-- Left Hero Content -->
                    <div class="hero-saas-copy">
                        <span class="hero-pill-badge">
                            <span class="hero-pill-bolt" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="11" fill="#FEF3C7" />
                                    <path d="M13.2 4.5L6.8 13.1H11.7L10.7 19.5L17.2 10.9H12.3L13.2 4.5Z" fill="#F59E0B" />
                                </svg>
                            </span>
                            <span>AI-Powered MLM Platform</span>
                            <span class="hero-pill-arrow" aria-hidden="true">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14M13 6l6 6-6 6" />
                                </svg>
                            </span>
                        </span>

                        <h1 id="homeHeroTitle" class="hero-saas-title">
                            <span class="hero-title-line">Intelligent MLM</span>
                            <span class="hero-title-line">Software.</span>
                            <span class="hero-title-line">
                                <span class="hero-gradient-text">Powered <span class="hero-ai-swoosh-wrap">by AI.<svg class="hero-ai-swoosh" viewBox="0 0 185 16" fill="none" aria-hidden="true"><defs><linearGradient id="heroSwooshGrad" x1="0" y1="0" x2="185" y2="0" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#1649E8" /><stop offset="58%" stop-color="#7200E8" /><stop offset="100%" stop-color="#9333EA" stop-opacity="0.45" /></linearGradient></defs><path d="M3 10.5C48 4.2 126 2.8 181 7.2" stroke="url(#heroSwooshGrad)" stroke-width="4.2" stroke-linecap="round" /><path d="M26 13.4C72 9.4 134 8.6 172 10.8" stroke="url(#heroSwooshGrad)" stroke-width="2" stroke-linecap="round" opacity="0.6" /></svg></span></span>
                            </span>
                        </h1>

                        <p class="hero-saas-lead">
                            Enterprise compensation engines, ledger-verified e-wallets, mobile apps, and 6 native AI modules unified in one scalable platform.
                        </p>

                        <div class="hero-saas-actions">
                            <a href="#solutions" class="btn-hero-primary">
                                <span>Explore Our Solutions</span>
                                <span class="btn-hero-circle" aria-hidden="true">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M5 12h14M13 6l6 6-6 6" />
                                    </svg>
                                </span>
                            </a>
                            <button type="button" class="btn-hero-watch" data-watch-demo-open>
                                <span class="btn-play-ring" aria-hidden="true">
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M8 5.5v13l10.5-6.5L8 5.5z" />
                                    </svg>
                                </span>
                                <span>Watch Demo</span>
                            </button>
                        </div>
                    </div>

                    <!-- Right-Side 3D AI Centerpiece Visual -->
                    <div class="hero-stage-3d" data-tilt-stage aria-label="3D AI MLM platform centerpiece">
                        <!-- Ambient Glows & Ground Shadow -->
                        <div class="hero-3d-aura" aria-hidden="true"></div>
                        <div class="hero-pedestal-glow" aria-hidden="true"></div>
                        <div class="hero-3d-outer-halo" aria-hidden="true"></div>

                        <!-- Blurred Purple Floating Orb (upper-left, mouse-reactive) -->
                        <span class="hero-orb-purple" data-mouse-ball="-32" data-ball-float="1.2" aria-hidden="true"></span>

                        <!-- Layered Futuristic Circular Platform Underneath -->
                        <div class="hero-pedestal-wrap" data-tilt-layer="6">
                            <picture>
                                <source srcset="{{ asset('frontendassets/images/hero/ai-pedestal.webp') }}" type="image/webp">
                                <img src="{{ asset('frontendassets/images/hero/ai-pedestal.png') }}" alt="" width="920" height="288" decoding="async" fetchpriority="high">
                            </picture>
                        </div>

                        <!-- Glossy 3D Metallic Blue Sphere (bottom-left of platform, mouse-reactive) -->
                        <span class="hero-sphere-blue" data-mouse-ball="36" data-ball-float="0.6" aria-hidden="true"></span>

                        <!-- Secondary Glossy Cyan-Violet Micro Spheres (mouse-reactive) -->
                        <span class="hero-ball-cyan-sm" data-mouse-ball="-28" data-ball-float="2.4" aria-hidden="true"></span>
                        <span class="hero-ball-violet-sm" data-mouse-ball="26" data-ball-float="3.6" aria-hidden="true"></span>

                        <!-- Back Half of Circular Orbital Ring (behind AI core) -->
                        <svg class="hero-orbit-svg hero-orbit-back" viewBox="0 0 600 320" fill="none" aria-hidden="true">
                            <defs>
                                <linearGradient id="orbitBackGrad" x1="40" y1="120" x2="560" y2="120" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#93C5FD" stop-opacity="0.7" />
                                    <stop offset="48%" stop-color="#E9E9FF" stop-opacity="0.45" />
                                    <stop offset="100%" stop-color="#A855F7" stop-opacity="0.75" />
                                </linearGradient>
                            </defs>
                            <g transform="rotate(-11 300 160)">
                                <path d="M 38 160 A 262 74 0 0 1 562 160" stroke="url(#orbitBackGrad)" stroke-width="5.5" stroke-linecap="round" />
                                <path d="M 38 160 A 262 74 0 0 1 562 160" stroke="#FFFFFF" stroke-width="1.6" stroke-opacity="0.65" stroke-linecap="round" />
                            </g>
                        </svg>

                        <!-- Large Central Floating 3D Glass AI Icon -->
                        <div class="hero-ai-core-wrap" data-tilt-layer="14">
                            <picture>
                                <source srcset="{{ asset('frontendassets/images/hero/ai-core.webp') }}" type="image/webp">
                                <img src="{{ asset('frontendassets/images/hero/ai-core.png') }}" alt="3D Glass AI Engine Icon" width="760" height="757" decoding="async" fetchpriority="high">
                            </picture>
                        </div>

                        <!-- Front Half of Circular Orbital Ring (in front of AI core) + Orbiting Glow -->
                        <svg class="hero-orbit-svg hero-orbit-front" viewBox="0 0 600 320" fill="none" aria-hidden="true">
                            <defs>
                                <linearGradient id="orbitFrontGrad" x1="38" y1="190" x2="562" y2="190" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#38BDF8" stop-opacity="0.92" />
                                    <stop offset="35%" stop-color="#FFFFFF" stop-opacity="0.95" />
                                    <stop offset="72%" stop-color="#C084FC" stop-opacity="0.9" />
                                    <stop offset="100%" stop-color="#7200E8" stop-opacity="0.85" />
                                </linearGradient>
                                <radialGradient id="orbitNodeGlow">
                                    <stop offset="0%" stop-color="#FFFFFF" stop-opacity="1" />
                                    <stop offset="45%" stop-color="#38BDF8" stop-opacity="0.85" />
                                    <stop offset="100%" stop-color="#087BFF" stop-opacity="0" />
                                </radialGradient>
                            </defs>
                            <g transform="rotate(-11 300 160)">
                                <path d="M 38 160 A 262 74 0 0 0 562 160" stroke="url(#orbitFrontGrad)" stroke-width="6.5" stroke-linecap="round" />
                                <path d="M 38 160 A 262 74 0 0 0 562 160" stroke="#FFFFFF" stroke-width="2" stroke-opacity="0.82" stroke-linecap="round" />
                                <!-- Subtle glowing light bead on front arc -->
                                <circle cx="485" cy="202" r="10" fill="url(#orbitNodeGlow)" class="orbit-pulse-node" />
                                <circle cx="110" cy="200" r="8" fill="url(#orbitNodeGlow)" class="orbit-pulse-node delay" />
                            </g>
                        </svg>

                        <!-- 4 Floating Glass Feature Cards Around Centerpiece -->
                        <div class="hero-float-tile tile-team" data-tilt-layer="22" title="Distributor Network">
                            <picture>
                                <source srcset="{{ asset('frontendassets/images/hero/tile-team.webp') }}" type="image/webp">
                                <img src="{{ asset('frontendassets/images/hero/tile-team.png') }}" alt="Distributor and Team Network" width="420" height="435" decoding="async">
                            </picture>
                        </div>

                        <div class="hero-float-tile tile-growth" data-tilt-layer="25" title="Growth Analytics">
                            <picture>
                                <source srcset="{{ asset('frontendassets/images/hero/tile-growth.webp') }}" type="image/webp">
                                <img src="{{ asset('frontendassets/images/hero/tile-growth.png') }}" alt="Growth Analytics Chart" width="420" height="432" decoding="async">
                            </picture>
                        </div>

                        <div class="hero-float-tile tile-handshake" data-tilt-layer="26" title="Partner & Commission Trust">
                            <picture>
                                <source srcset="{{ asset('frontendassets/images/hero/tile-handshake.webp') }}" type="image/webp">
                                <img src="{{ asset('frontendassets/images/hero/tile-handshake.png') }}" alt="Business Partnership Handshake" width="420" height="442" decoding="async">
                            </picture>
                        </div>

                        <div class="hero-float-tile tile-shield" data-tilt-layer="22" title="Enterprise Security">
                            <picture>
                                <source srcset="{{ asset('frontendassets/images/hero/tile-shield.webp') }}" type="image/webp">
                                <img src="{{ asset('frontendassets/images/hero/tile-shield.png') }}" alt="Security Shield Verified" width="420" height="420" decoding="async">
                            </picture>
                        </div>
                    </div>
                </div>

                <!-- 6. BOTTOM FEATURE STRIP -->
                <div class="hero-feature-strip" aria-label="Platform architecture highlights">
                    <div class="hero-strip-item">
                        <span class="hero-strip-icon" aria-hidden="true">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                                <defs>
                                    <linearGradient id="stripIcon1" x1="4" y1="2" x2="20" y2="22" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#087BFF" />
                                        <stop offset="100%" stop-color="#1649E8" />
                                    </linearGradient>
                                </defs>
                                <path d="M12 2.5L4.5 5.8V11.3C4.5 16.3 7.7 20.6 12 22C16.3 20.6 19.5 16.3 19.5 11.3V5.8L12 2.5Z" fill="url(#stripIcon1)" />
                                <path d="M9 12.1L11.1 14.2L15.4 9.7" stroke="#FFFFFF" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span class="hero-strip-label">Ledger Verified<br>Payouts</span>
                    </div>

                    <span class="hero-strip-sep" aria-hidden="true"></span>

                    <div class="hero-strip-item">
                        <span class="hero-strip-icon" aria-hidden="true">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                                <defs>
                                    <linearGradient id="stripIcon2" x1="5" y1="2" x2="19" y2="22" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#087BFF" />
                                        <stop offset="100%" stop-color="#1649E8" />
                                    </linearGradient>
                                </defs>
                                <path d="M13.5 2L5 13.5H11.5L10.3 22L19 10.3H12.5L13.5 2Z" fill="url(#stripIcon2)" />
                            </svg>
                        </span>
                        <span class="hero-strip-label">99.98%<br>Uptime</span>
                    </div>

                    <span class="hero-strip-sep" aria-hidden="true"></span>

                    <div class="hero-strip-item">
                        <span class="hero-strip-icon" aria-hidden="true">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                                <defs>
                                    <linearGradient id="stripIcon3a" x1="3" y1="3" x2="21" y2="12" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#38BDF8" />
                                        <stop offset="100%" stop-color="#087BFF" />
                                    </linearGradient>
                                    <linearGradient id="stripIcon3b" x1="3" y1="8" x2="12" y2="21" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#087BFF" />
                                        <stop offset="100%" stop-color="#1649E8" />
                                    </linearGradient>
                                    <linearGradient id="stripIcon3c" x1="12" y1="8" x2="21" y2="21" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#4F46E5" />
                                        <stop offset="100%" stop-color="#7200E8" />
                                    </linearGradient>
                                </defs>
                                <path d="M12 2.6L20.2 7.2L12 11.8L3.8 7.2L12 2.6Z" fill="url(#stripIcon3a)" />
                                <path d="M3.8 7.2L12 11.8V21.4L3.8 16.8V7.2Z" fill="url(#stripIcon3b)" />
                                <path d="M20.2 7.2L12 11.8V21.4L20.2 16.8V7.2Z" fill="url(#stripIcon3c)" />
                            </svg>
                        </span>
                        <span class="hero-strip-label">Scalable<br>Architecture</span>
                    </div>

                    <span class="hero-strip-sep" aria-hidden="true"></span>

                    <div class="hero-strip-item">
                        <span class="hero-strip-icon" aria-hidden="true">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                                <defs>
                                    <linearGradient id="stripIcon4" x1="4" y1="3" x2="20" y2="21" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#5B21E8" />
                                        <stop offset="100%" stop-color="#7200E8" />
                                    </linearGradient>
                                </defs>
                                <path d="M7 4H17V10C17 12.8 14.8 15 12 15C9.2 15 7 12.8 7 10V4Z" fill="url(#stripIcon4)" />
                                <path d="M7 5.5H4.2C3.6 5.5 3.2 6 3.3 6.6C3.7 9 5.1 10.7 7.1 11.1" stroke="url(#stripIcon4)" stroke-width="1.9" stroke-linecap="round" />
                                <path d="M17 5.5H19.8C20.4 5.5 20.8 6 20.7 6.6C20.3 9 18.9 10.7 16.9 11.1" stroke="url(#stripIcon4)" stroke-width="1.9" stroke-linecap="round" />
                                <path d="M12 15V18.5M8.5 20.5H15.5M9.5 18.5H14.5" stroke="url(#stripIcon4)" stroke-width="2.1" stroke-linecap="round" />
                            </svg>
                        </span>
                        <span class="hero-strip-label hero-strip-label--wide">6 Built-In AI Assistants</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 01 — ONE UNIFIED AI MLM PLATFORM (Exact Reference Layout) -->
        <section id="solutions" class="sol-ref-section" data-mouse-zone aria-labelledby="solutionsTitle">
            <!-- Soft Ice-Blue & Lavender Background Waves + Floating 3D Spheres -->
            <div class="sol-ref-bg" aria-hidden="true">
                <div class="sol-ref-wave-img">
                    <picture>
                        <source srcset="{{ asset('frontendassets/images/hero/hero-waves-bg.webp') }}" type="image/webp">
                        <img src="{{ asset('frontendassets/images/hero/hero-waves-bg.jpg') }}" alt="" width="1440" height="810" loading="lazy" decoding="async">
                    </picture>
                </div>
                <svg class="sol-ref-waves-svg" viewBox="0 0 1440 820" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="solWaveBL" x1="0%" y1="100%" x2="80%" y2="0%">
                            <stop offset="0%" stop-color="#087BFF" stop-opacity="0.72" />
                            <stop offset="55%" stop-color="#168BFF" stop-opacity="0.22" />
                            <stop offset="100%" stop-color="#EAF5FF" stop-opacity="0" />
                        </linearGradient>
                        <linearGradient id="solWaveTR" x1="100%" y1="10%" x2="20%" y2="90%">
                            <stop offset="0%" stop-color="#7900E8" stop-opacity="0.44" />
                            <stop offset="60%" stop-color="#087BFF" stop-opacity="0.14" />
                            <stop offset="100%" stop-color="#E9E7FF" stop-opacity="0" />
                        </linearGradient>
                    </defs>
                    <path d="M0,820 L0,645 C220,610 420,740 720,820 Z" fill="url(#solWaveBL)" />
                    <path d="M1440,140 C1190,260 1120,480 1440,650 Z" fill="url(#solWaveTR)" />
                    <path d="M0,715 C260,675 490,775 760,820" stroke="rgba(255,255,255,0.72)" stroke-width="2" fill="none" />
                </svg>

                <span class="sol-sphere sol-sphere-tr" data-mouse-ball="-28" data-ball-float="0.4"></span>
                <span class="sol-sphere sol-sphere-mr" data-mouse-ball="34" data-ball-float="1.3"></span>
                <span class="sol-sphere sol-sphere-bl" data-mouse-ball="-36" data-ball-float="2.1"></span>
                <span class="sol-sphere sol-sphere-br" data-mouse-ball="26" data-ball-float="3.0"></span>
                <span class="footer-ball home-sec-ball home-sec-ball--1" data-mouse-ball="38" data-ball-float="0.9"></span>
                <span class="footer-ball home-sec-ball home-sec-ball--2" data-mouse-ball="-32" data-ball-float="1.8"></span>
                <span class="footer-ball home-sec-ball home-sec-ball--3" data-mouse-ball="44" data-ball-float="2.7"></span>
                <span class="footer-ball home-sec-ball home-sec-ball--4" data-mouse-ball="-24" data-ball-float="3.5"></span>
                <span class="footer-ball home-sec-ball home-sec-ball--5" data-mouse-ball="30" data-ball-float="4.2"></span>
                <span class="footer-ball home-sec-ball home-sec-ball--6" data-mouse-ball="-40" data-ball-float="4.9"></span>
            </div>

            <div class="container sol-ref-container">
                <!-- 1. Centered Top Heading -->
                <div class="sol-ref-heading text-center reveal">
                    <span class="sol-ref-eyebrow">
                        @include('frontend.partials.icon', ['name' => 'layer'])
                        <span>AI Platform &amp; Smart Solutions</span>
                    </span>
                    <h2 id="solutionsTitle">One Unified <span class="hero-gradient-text">AI MLM Platform.</span></h2>
                    <p>
                        Compensation engines, double-entry wallets, native mobile apps, and 6 AI assistants engineered in one stack.
                    </p>
                </div>

                <!-- 2. Upper Stage: Left AI Assistant Card + Center 3D AI Chip + Right Compensation Card -->
                <div class="sol-ref-upper reveal">
                    <!-- Left Card -->
                    <article class="sol-glass-card sol-card-left">
                        <div class="sol-card-copy">
                            <span class="sol-pill-badge">
                                <span class="status-dot"></span>
                                <span>AI Assistants Active</span>
                            </span>
                            <h3>AI Business Assistant &amp; Automation</h3>
                            <p>Natural language, KYC auto-fill, voice talk and smart monitoring.</p>
                            <a href="{{ route('frontend.ai-integration') }}" class="sol-cta-pill">
                                <span>Explore AI Suite</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                        <div class="sol-card-left-art">
                            @include('frontend.partials.sol-ref-artwork', ['name' => 'robot'])
                        </div>
                    </article>

                    <!-- Centerpiece: Floating 3D AI Chip + Orbital Rings + Circular Pedestal -->
                    <div class="sol-ref-centerpiece" aria-label="Central 3D AI engine">
                        <div class="sol-center-aura" aria-hidden="true"></div>
                        <div class="sol-center-pedestal" aria-hidden="true">
                            <picture>
                                <source srcset="{{ asset('frontendassets/images/hero/ai-pedestal.webp') }}" type="image/webp">
                                <img src="{{ asset('frontendassets/images/hero/ai-pedestal.png') }}" alt="" width="920" height="288" loading="lazy" decoding="async">
                            </picture>
                            <span class="sol-pedestal-flare"></span>
                        </div>

                        <svg class="sol-orbit-svg back" viewBox="0 0 500 280" fill="none" aria-hidden="true">
                            <defs>
                                <linearGradient id="solOrbitB" x1="25" y1="140" x2="475" y2="140" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#38BDF8" stop-opacity="0.72" />
                                    <stop offset="50%" stop-color="#E9E7FF" stop-opacity="0.45" />
                                    <stop offset="100%" stop-color="#7900E8" stop-opacity="0.72" />
                                </linearGradient>
                            </defs>
                            <g transform="rotate(-11 250 140)">
                                <path d="M 30 140 A 220 60 0 0 1 470 140" stroke="url(#solOrbitB)" stroke-width="4.5" stroke-linecap="round" />
                            </g>
                            <g transform="rotate(14 250 140)">
                                <path d="M 48 140 A 202 52 0 0 1 452 140" stroke="rgba(255,255,255,0.68)" stroke-width="2.5" stroke-linecap="round" />
                            </g>
                        </svg>

                        <div class="sol-center-cube">
                            <picture>
                                <source srcset="{{ asset('frontendassets/images/hero/ai-core.webp') }}" type="image/webp">
                                <img src="{{ asset('frontendassets/images/hero/ai-core.png') }}" alt="3D Glass AI Chip" width="760" height="757" loading="lazy" decoding="async">
                            </picture>
                        </div>

                        <svg class="sol-orbit-svg front" viewBox="0 0 500 280" fill="none" aria-hidden="true">
                            <defs>
                                <linearGradient id="solOrbitF" x1="25" y1="165" x2="475" y2="165" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#168BFF" stop-opacity="0.95" />
                                    <stop offset="40%" stop-color="#FFFFFF" stop-opacity="0.96" />
                                    <stop offset="75%" stop-color="#A855F7" stop-opacity="0.92" />
                                    <stop offset="100%" stop-color="#7900E8" stop-opacity="0.92" />
                                </linearGradient>
                            </defs>
                            <g transform="rotate(-11 250 140)">
                                <path d="M 30 140 A 220 60 0 0 0 470 140" stroke="url(#solOrbitF)" stroke-width="5" stroke-linecap="round" />
                                <path d="M 30 140 A 220 60 0 0 0 470 140" stroke="#FFFFFF" stroke-width="1.6" stroke-opacity="0.85" stroke-linecap="round" />
                            </g>
                            <g transform="rotate(14 250 140)">
                                <path d="M 48 140 A 202 52 0 0 0 452 140" stroke="rgba(121,0,232,0.72)" stroke-width="2.8" stroke-linecap="round" />
                            </g>
                        </svg>
                    </div>

                    <!-- Right Card: Intelligent Plan & Bonus Rules -->
                    <article id="binary-mlm-software" class="sol-glass-card sol-card-right">
                        <div class="sol-right-top">
                            <div class="sol-card-copy">
                                <span class="sol-pill-badge">
                                    <span class="sol-badge-icon purple">@include('frontend.partials.icon', ['name' => 'sliders'])</span>
                                    <span>Compensation Engine</span>
                                </span>
                                <h3>Intelligent Plan &amp; Bonus Rules</h3>
                                <p>Configure binary pair matching, forced matrices and hybrid rules.</p>
                            </div>
                            <div class="sol-card-right-art">
                                @include('frontend.partials.sol-ref-artwork', ['name' => 'gift'])
                                <a href="{{ route('frontend.services') }}#compensation" class="sol-circle-arrow" aria-label="Explore Compensation Rules">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                                </a>
                            </div>
                        </div>

                        <div class="sol-match-widget" title="Illustrative sample preview">
                            <div class="sol-match-col">
                                <span>Left Leg BV</span>
                                <strong>64,280</strong>
                            </div>
                            <div class="sol-match-pill">1:1 Match</div>
                            <div class="sol-match-col right">
                                <span>Right Leg BV</span>
                                <strong>61,800</strong>
                            </div>
                        </div>
                    </article>
                </div>

                <!-- 3. Bottom Four Premium Bento Cards -->
                <div class="sol-ref-bento">
                    @foreach ($solBentoCards as $card)
                        <article id="{{ $card['id'] }}" class="sol-glass-card sol-bento-card reveal">
                            <div class="sol-bento-head">
                                <span class="sol-pill-badge sm">
                                    <span class="sol-badge-icon {{ $card['tone'] }}">@include('frontend.partials.icon', ['name' => $card['badgeIcon']])</span>
                                    <span>{{ $card['badge'] }}</span>
                                </span>
                                <a href="{{ $card['href'] }}" class="sol-circle-arrow" aria-label="Open {{ $card['title'] }}">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                                </a>
                            </div>
                            <a href="{{ $card['href'] }}" class="sol-bento-art sol-bento-art--stage" aria-label="Explore {{ $card['title'] }}">
                                @include('frontend.partials.sol-ref-artwork', ['name' => $card['art']])
                            </a>
                            <div class="sol-bento-copy">
                                <h3>{{ $card['title'] }}</h3>
                                <p>{{ $card['text'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        @include('frontend.partials.home-ai-ecosystem', ['includeAnchor' => true])

        <!-- SECTION 03 — ALL MLM SOFTWARE TYPES WE BUILD (With Atmospheric Wave Backdrop) -->
        <section id="mlm-types" class="section mlm-types-section" data-mouse-zone aria-labelledby="mlmTypesTitle">
            <div class="mlm-types-bg" aria-hidden="true">
                <div class="mlm-types-wave-img">
                    <picture>
                        <source srcset="{{ asset('frontendassets/images/hero/hero-waves-bg.webp') }}" type="image/webp">
                        <img src="{{ asset('frontendassets/images/hero/hero-waves-bg.jpg') }}" alt="" width="1440" height="810" loading="lazy" decoding="async">
                    </picture>
                </div>
                <svg class="mlm-types-waves-svg" viewBox="0 0 1440 820" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="mlmWaveTL" x1="0%" y1="0%" x2="80%" y2="80%">
                            <stop offset="0%" stop-color="#087BFF" stop-opacity="0.34" />
                            <stop offset="60%" stop-color="#7900E8" stop-opacity="0.14" />
                            <stop offset="100%" stop-color="#EAF5FF" stop-opacity="0" />
                        </linearGradient>
                        <linearGradient id="mlmWaveBR" x1="100%" y1="100%" x2="20%" y2="0%">
                            <stop offset="0%" stop-color="#7900E8" stop-opacity="0.36" />
                            <stop offset="55%" stop-color="#168BFF" stop-opacity="0.14" />
                            <stop offset="100%" stop-color="#E9E7FF" stop-opacity="0" />
                        </linearGradient>
                    </defs>
                    <path d="M0,0 L560,0 C340,140 160,260 0,340 Z" fill="url(#mlmWaveTL)" />
                    <path d="M1440,820 L1440,460 C1190,560 980,710 740,820 Z" fill="url(#mlmWaveBR)" />
                </svg>
                <span class="sol-sphere sol-sphere-tr" data-mouse-ball="-30" data-ball-float="0.5"></span>
                <span class="sol-sphere sol-sphere-bl" data-mouse-ball="36" data-ball-float="1.4"></span>
                <span class="footer-ball home-sec-ball home-sec-ball--1" data-mouse-ball="40" data-ball-float="2.0"></span>
                <span class="footer-ball home-sec-ball home-sec-ball--2" data-mouse-ball="-34" data-ball-float="2.8"></span>
                <span class="footer-ball home-sec-ball home-sec-ball--3" data-mouse-ball="28" data-ball-float="3.6"></span>
                <span class="footer-ball home-sec-ball home-sec-ball--4" data-mouse-ball="-42" data-ball-float="1.1"></span>
                <span class="footer-ball home-sec-ball home-sec-ball--5" data-mouse-ball="32" data-ball-float="4.3"></span>
                <span class="footer-ball home-sec-ball home-sec-ball--6" data-mouse-ball="-26" data-ball-float="4.8"></span>
            </div>
            <div class="container mlm-types-container">
                <div class="sol-ref-heading text-center reveal">
                    <span class="sol-ref-eyebrow">
                        @include('frontend.partials.icon', ['name' => 'layer'])
                        <span>12+ MLM Software Architectures</span>
                    </span>
                    <h2 id="mlmTypesTitle">Every Type of <span class="hero-gradient-text">MLM Software We Build.</span></h2>
                    <p>
                        From classic Binary, Matrix, and Unilevel engines to E-Commerce, Blockchain, Utility, and AI-powered direct selling platforms—built custom around your plan rules.
                    </p>
                </div>

                <!-- Interactive Category Filter Bar -->
                <div class="mlm-types-filter reveal" data-filter-group="home-mlm-types" role="group" aria-label="Filter MLM software types">
                    <button type="button" class="filter-pill is-active" data-filter="all" aria-pressed="true">All Software Types (12)</button>
                    <button type="button" class="filter-pill" data-filter="compensation" aria-pressed="false">Compensation Plans (6)</button>
                    <button type="button" class="filter-pill" data-filter="commerce" aria-pressed="false">E-Commerce &amp; Renewals (3)</button>
                    <button type="button" class="filter-pill" data-filter="nextgen" aria-pressed="false">Web3, Utility &amp; AI (3)</button>
                </div>

                <!-- 12 MLM Software Types Grid -->
                <div class="mlm-types-grid">
                    @foreach ($mlmSoftwareTypes as $type)
                        <a
                            href="{{ $type['href'] }}"
                            class="sol-glass-card mlm-type-card tone-{{ $type['tone'] }} reveal"
                            data-filter-target="home-mlm-types"
                            data-category="{{ $type['category'] }}"
                        >
                            <div class="mlm-type-top">
                                <span class="icon-squircle-3d tone-{{ $type['tone'] }}">
                                    @include('frontend.partials.icon', ['name' => $type['icon']])
                                </span>
                                <span class="sol-pill-badge sm">{{ $type['badge'] }}</span>
                            </div>
                            <div class="mlm-type-body">
                                <h3>{{ $type['title'] }}</h3>
                                <p>{{ $type['text'] }}</p>
                            </div>
                            <div class="mlm-type-foot">
                                <span class="mlm-type-rule">{{ $type['rule'] }}</span>
                                <span class="sol-circle-arrow sm" aria-hidden="true">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M5 12h14M13 6l6 6-6 6" />
                                    </svg>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>

                <!-- Hybrid / Custom Plan Action Strip -->
                <div class="mlm-types-banner reveal">
                    <div class="mlm-types-banner-copy">
                        <span class="status-dot"></span>
                        <span>Need a custom <strong>Hybrid Compensation Plan</strong> combining Binary, Unilevel, Repurchase &amp; AI?</span>
                    </div>
                    <div class="mlm-types-banner-actions">
                        <a href="{{ route('frontend.services') }}" class="bento5-chip-link">Compare All Services</a>
                        <a href="#demoModal" class="sol-cta-pill sm" data-demo-open data-module-target="Custom MLM Software">Configure Your Plan &rarr;</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 04 — ABOUT OUR COMPANY (Exact Reference Visual Recreation) -->
        @include('frontend.partials.about-company-section')

        <!-- SECTION 05 — FINAL CTA & CONTACT -->
        @include('frontend.partials.cta')

        <a href="{{ $whatsAppUrl }}" class="floating-whatsapp" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp">
            <span class="floating-whatsapp__icon">@include('frontend.partials.icon', ['name' => 'whatsapp'])</span>
            <span class="floating-whatsapp__text">WhatsApp</span>
        </a>

        @include('frontend.partials.welcome-questionnaire-modal')
        @include('frontend.partials.watch-demo-modal')
    </div>
@endsection

@push('scripts')
    <script type="application/ld+json">
        {!! json_encode([
            (chr(64) . 'context') => 'https://schema.org',
            '@type' => 'ProfessionalService',
            'name' => 'AI-Powered MLM Software Development Company',
            'url' => url('/'),
            'description' => 'AI-ready MLM software development for compensation plans, wallets, payouts, genealogy, dashboards, mobile apps, and automation.',
            'areaServed' => 'Worldwide',
            'serviceType' => [
                'Binary MLM Software Development',
                'Matrix MLM Software Development',
                'Unilevel MLM Software Development',
                'Mobile MLM App Development',
                'AI Integration for MLM Software',
            ],
            'telephone' => '+91 9058521613',
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush
