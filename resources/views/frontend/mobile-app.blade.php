@extends('frontend.layouts.app')

@section('title', 'MLM Mobile App Development | Android, iOS & AI Support')
@section('description', 'Launch Android and iOS MLM mobile apps with distributor wallet, income tracking, referral sharing, team tracking, push notifications, secure login, and AI support assistant.')
@section('image', asset('frontendassets/images/sections/mobile-dual-phones.jpg'))

@php
    $appFeatures = [
        ['icon' => 'wallet', 'badge' => 'Instant Payouts', 'title' => 'Distributor Wallet', 'text' => 'View balance, transactions, withdrawals, bonus credits, and payout history from mobile.', 'rule' => 'Double-Entry Ledger', 'tags' => ['UPI / IMPS Ready', 'TDS History']],
        ['icon' => 'chart', 'badge' => 'Live Analytics', 'title' => 'Income Tracking', 'text' => 'Track binary matching, level income, referral income, rank rewards, and team volume live.', 'rule' => 'Real-Time Sync', 'tags' => ['Binary + Level', 'Rank Progress']],
        ['icon' => 'seedling', 'badge' => '1-Tap Invite', 'title' => 'Referral Sharing', 'text' => 'Share referral links via WhatsApp & QR codes and monitor new sponsor conversions.', 'rule' => 'Trackable Links', 'tags' => ['QR + WhatsApp', 'Auto Sponsor']],
        ['icon' => 'users', 'badge' => 'Hierarchy View', 'title' => 'Team Tracking', 'text' => 'Explore sponsor trees, genealogy placement legs, rank progress, and downline volume.', 'rule' => 'Visual Tree', 'tags' => ['Pinch Zoom', 'Leg Volume']],
        ['icon' => 'bell', 'badge' => 'Push Alerts', 'title' => 'Push Notifications', 'text' => 'Instant alerts for payouts, new joinings, rank upgrades, offers, and announcements.', 'rule' => 'Grouped Native Tray', 'tags' => ['FCM + APNs', 'Zero Delay']],
        ['icon' => 'bot', 'badge' => '24/7 AI Coach', 'title' => 'AI Support Assistant', 'text' => 'Built-in assistant for common distributor questions, plan clarity, and guidance.', 'rule' => 'Session Scoped', 'tags' => ['Voice & Chat', 'Plan Q&A']],
        ['icon' => 'support', 'badge' => 'Guided Setup', 'title' => 'AI Onboarding Help', 'text' => 'Walk new members through KYC profile steps, wallet basics, and first referrals.', 'rule' => 'Step-by-Step', 'tags' => ['KYC Stepper', 'Smart Guide']],
        ['icon' => 'lock', 'badge' => 'Zero-Trust Auth', 'title' => 'Secure Login', 'text' => 'Biometric & PIN sign-in, device session lock, OTP resets, and audit trails.', 'rule' => '2FA Protected', 'tags' => ['Face ID / PIN', 'Device Lock']],
        ['icon' => 'admin', 'badge' => 'Pocket Command', 'title' => 'Real-Time Dashboard', 'text' => 'Unified overview for wallet earnings, team stats, orders, and rank milestones.', 'rule' => 'iOS & Android', 'tags' => ['60fps Native', 'Dark/Light Safe']],
    ];
@endphp

@section('content')
    @include('frontend.partials.inner-hero', [
        'heroId' => 'mobileAppTitle',
        'visual' => 'mobile',
        'breadcrumbs' => [
            ['label' => 'Home', 'url' => route('frontend.home')],
            ['label' => 'Mobile App'],
        ],
        'badgeIcon' => 'mobile',
        'badge' => 'Mobile MLM App Development',
        'titleHtml' => 'Android &amp; iOS Apps<br>for a <span class="hero-gradient-text">Mobile-First Network.</span>',
        'lead' => 'Launch native Android and iOS distributor apps with double-entry wallets, real-time income analytics, interactive genealogy, push alerts, and AI support inside.',
        'primaryBtn' => ['label' => 'Request App Demo', 'href' => '#demoModal', 'modal' => true],
        'secondaryBtn' => ['label' => 'Explore App UI Widgets', 'href' => '#app-screenshots', 'icon' => 'eye'],
        'chips' => [
            ['icon' => 'mobile', 'label' => 'Android & iOS'],
            ['icon' => 'wallet', 'label' => 'Mobile E-Wallet'],
            ['icon' => 'bell', 'label' => 'Push Notifications'],
            ['icon' => 'bot', 'label' => 'AI Support Inside'],
        ],
    ])

    <!-- SECTION 01: Home-Matched Platform Bento Showcase -->
    <section class="inner-wave-section" aria-labelledby="platformTitle">
        @include('frontend.partials.section-bg', ['tone' => 'blue'])
        <div class="container">
            <div class="sol-ref-heading text-center reveal">
                <span class="sol-ref-eyebrow">@include('frontend.partials.icon', ['name' => 'grid']) Native App Solutions</span>
                <h2 id="platformTitle">Launch Android &amp; iOS <span class="hero-gradient-text">Distributor Apps.</span></h2>
                <p>Fast, secure, branded mobile experiences synced live to your compensation ledger and genealogy tree.</p>
            </div>

            <div class="inner-home-bento-2">
                <!-- Left Home-Style Card: Live E-Wallet UI Preview + Dual 3D Smartphones -->
                <article class="sol-glass-card inner-bento-media-card reveal" style="padding:24px;">
                    <div class="sol-card-copy">
                        <span class="sol-pill-badge">
                            <span class="status-dot"></span>
                            <span>Android MLM App</span>
                        </span>
                        <h3>High-Speed Native Android Suite</h3>
                        <p>Live wallet transfers, offline-tolerant tree browsing, and one-tap WhatsApp invite sharing.</p>

                        <div class="ui-wallet-preview" aria-label="Sample mobile wallet balance widget">
                            <div class="ui-wallet-top">
                                <span>Distributor E-Wallet (Preview)</span>
                                <span class="ui-wallet-badge">+18.4% Weekly</span>
                            </div>
                            <div class="ui-wallet-bal">$24,850.00</div>
                            <div class="ui-wallet-actions">
                                <span class="ui-wallet-chip">Instant Withdraw</span>
                                <span class="ui-wallet-chip">P2P Transfer</span>
                            </div>
                        </div>

                        <a href="#demoModal" class="sol-cta-pill" data-demo-open data-module-target="Android MLM App">
                            <span>Request Android Demo</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                    <div class="bento-art-soft-card">
                        <picture>
                            <source srcset="{{ asset('frontendassets/images/sections/mlm-mobile-screens-3d.webp') }}" type="image/webp">
                            <img src="{{ asset('frontendassets/images/sections/mlm-mobile-screens-3d.jpg') }}" alt="3D Multi-Screen MLM Mobile App Wallet, Analytics and Network Showcase" width="1152" height="864" loading="lazy" decoding="async">
                        </picture>
                    </div>
                </article>

                <!-- Right Home-Style Card: iOS + Fixed 3-Col Sync Match Widget -->
                <article class="sol-glass-card sol-card-right reveal">
                    <div class="sol-right-top">
                        <div class="sol-card-copy">
                            <span class="sol-pill-badge">
                                <span class="sol-badge-icon purple">@include('frontend.partials.icon', ['name' => 'shield'])</span>
                                <span>iOS MLM App</span>
                            </span>
                            <h3>Premium iPhone Experience</h3>
                            <p>Biometric Face ID sign-in, crystal-clear glass UI, real-time income widgets, and zero-lag admin sync.</p>
                            <div class="ui-cap-pills">
                                <span class="ui-cap-pill"><span class="dot"></span>Face ID Auth</span>
                                <span class="ui-cap-pill purple"><span class="dot"></span>APNs Native</span>
                                <span class="ui-cap-pill"><span class="dot"></span>60fps UI</span>
                            </div>
                        </div>
                        <div class="sol-card-right-art">
                            @include('frontend.partials.sol-ref-artwork', ['name' => 'phone'])
                            <a href="#demoModal" class="sol-circle-arrow" data-demo-open data-module-target="iOS MLM App" aria-label="Request iOS app demo">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                            </a>
                        </div>
                    </div>

                    <div class="sol-match-widget">
                        <div class="sol-match-col">
                            <span>Sync Latency</span>
                            <strong>Real-Time</strong>
                        </div>
                        <div class="sol-match-pill">iOS + Android</div>
                        <div class="sol-match-col right">
                            <span>Platform Uptime</span>
                            <strong>99.98%</strong>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- SECTION 02: 9 Pocket App Feature Bento Widgets -->
    <section class="inner-wave-section" aria-labelledby="featuresTitle">
        @include('frontend.partials.section-bg', ['tone' => 'purple'])
        <div class="container">
            <div class="sol-ref-heading text-center reveal">
                <span class="sol-ref-eyebrow">@include('frontend.partials.icon', ['name' => 'bolt']) 9 Core Mobile Modules</span>
                <h2 id="featuresTitle">Everything Distributors Need <span class="hero-gradient-text">In One Pocket App.</span></h2>
                <p>Daily income checks, live team tracking, instant wallet actions, push alerts, and AI support built in.</p>
            </div>

            <div class="mlm-types-grid cols-3">
                @foreach ($appFeatures as $feature)
                    <article class="sol-glass-card mlm-type-card tone-{{ $loop->odd ? 'blue' : 'purple' }} reveal">
                        <div class="mlm-type-top">
                            <span class="icon-squircle-3d tone-{{ $loop->odd ? 'blue' : 'purple' }}">
                                @include('frontend.partials.icon', ['name' => $feature['icon']])
                            </span>
                            <span class="sol-pill-badge sm">{{ $feature['badge'] }}</span>
                        </div>
                        <div class="mlm-type-body">
                            <h3>{{ $feature['title'] }}</h3>
                            <p>{{ $feature['text'] }}</p>
                            <div class="ui-cap-pills">
                                @foreach ($feature['tags'] as $tag)
                                    <span class="ui-cap-pill {{ $loop->even ? 'purple' : '' }}"><span class="dot"></span>{{ $tag }}</span>
                                @endforeach
                            </div>
                        </div>
                        <div class="mlm-type-foot">
                            <span class="mlm-type-rule">{{ $feature['rule'] }}</span>
                            <a href="#demoModal" class="sol-circle-arrow sm" data-demo-open data-module-target="{{ $feature['title'] }}" aria-label="Inquire about {{ $feature['title'] }}">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- SECTION 03: Live Distributor Screens & Home-Matched 4-Card Bento Suite -->
    <section id="app-screenshots" class="inner-wave-section" aria-labelledby="screenshotsTitle">
        @include('frontend.partials.section-bg', ['tone' => 'blue'])
        <div class="container">
            <div class="sol-ref-heading text-center reveal">
                <span class="sol-ref-eyebrow">@include('frontend.partials.icon', ['name' => 'eye']) Mobile Interface Suite</span>
                <h2 id="screenshotsTitle">Live Distributor <span class="hero-gradient-text">Screens &amp; Apps.</span></h2>
                <p>Unified pocket modules connecting AI assistance, wallets, earnings analytics, and downline trees.</p>
            </div>

            <!-- Upper Flagship Bento Pair (Exact Home .sol-card-left / .sol-card-right Match) -->
            <div class="inner-home-bento-2" style="margin-bottom:22px;">
                <article class="sol-glass-card sol-card-left reveal" style="height:100%;">
                    <div class="sol-card-copy">
                        <span class="sol-pill-badge">
                            <span class="status-dot"></span>
                            <span>AI Coach Inside App</span>
                        </span>
                        <h3>Instant Wallet &amp; Plan Help</h3>
                        <p>Distributors ask voice or text questions about payout rules, ranks, and KYC right in-app.</p>
                        <div class="ui-cap-pills" style="margin-top:4px;">
                            <span class="ui-cap-pill"><span class="dot"></span>Voice Queries</span>
                            <span class="ui-cap-pill purple"><span class="dot"></span>Plan Q&amp;A</span>
                        </div>
                        <a href="{{ route('frontend.ai-integration') }}" class="sol-cta-pill" style="margin-top:8px;">
                            <span>Explore AI Suite</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                    <div class="sol-card-left-art">
                        @include('frontend.partials.sol-ref-artwork', ['name' => 'robot'])
                    </div>
                </article>

                <article class="sol-glass-card sol-card-right reveal" style="height:100%;">
                    <div class="sol-card-copy">
                        <span class="sol-pill-badge">
                            <span class="sol-badge-icon purple">@include('frontend.partials.icon', ['name' => 'broadcast'])</span>
                            <span>Native Notification Tray</span>
                        </span>
                        <h3>Automated Rank &amp; Payout Alerts</h3>
                        <div class="ui-push-stack" style="margin-top:6px;">
                            <div class="ui-push-item">
                                <div>
                                    <strong>Commission Credited</strong>
                                    <small>+$420.00 settled to distributor e-wallet ledger</small>
                                </div>
                                <span class="ui-push-time">Now</span>
                            </div>
                            <div class="ui-push-item">
                                <div>
                                    <strong>Rank Milestone Reached</strong>
                                    <small>Gold Director unlocked via 1:1 leg qualification</small>
                                </div>
                                <span class="ui-push-time">2m ago</span>
                            </div>
                        </div>
                    </div>

                    <div class="sol-match-widget" style="margin-top:4px;">
                        <div class="sol-match-col">
                            <span>Push Engine</span>
                            <strong>FCM + APNs</strong>
                        </div>
                        <div class="sol-match-pill">Grouped Tray</div>
                        <div class="sol-match-col right">
                            <span>Delivery</span>
                            <strong>Instant Lock</strong>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Bottom 4 Home-Matched Bento Screen Cards -->
            <div class="sol-ref-bento">
                <article class="sol-glass-card sol-bento-card reveal">
                    <div class="sol-bento-head">
                        <span class="sol-pill-badge sm">
                            <span class="sol-badge-icon blue">@include('frontend.partials.icon', ['name' => 'wallet'])</span>
                            <span>Mobile Wallet</span>
                        </span>
                        <a href="#demoModal" class="sol-circle-arrow" data-demo-open data-module-target="Mobile Wallet UI" aria-label="Preview Mobile Wallet">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                        </a>
                    </div>
                    <div class="sol-bento-art sol-bento-art--stage">
                        @include('frontend.partials.sol-ref-artwork', ['name' => 'wallet'])
                    </div>
                    <div class="sol-bento-copy">
                        <h3>Smart E-Wallet &amp; Payouts</h3>
                        <p>Holding, TDS &amp; instant mobile withdrawals.</p>
                    </div>
                </article>

                <article class="sol-glass-card sol-bento-card reveal">
                    <div class="sol-bento-head">
                        <span class="sol-pill-badge sm">
                            <span class="sol-badge-icon purple">@include('frontend.partials.icon', ['name' => 'chart'])</span>
                            <span>Earnings Hub</span>
                        </span>
                        <a href="#demoModal" class="sol-circle-arrow" data-demo-open data-module-target="Earnings Analytics UI" aria-label="Preview Earnings Hub">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                        </a>
                    </div>
                    <div class="sol-bento-art sol-bento-art--stage">
                        @include('frontend.partials.sol-ref-artwork', ['name' => 'chart'])
                    </div>
                    <div class="sol-bento-copy">
                        <h3>Income &amp; Rank Analytics</h3>
                        <p>Binary pairs, level income &amp; volume trends.</p>
                    </div>
                </article>

                <article class="sol-glass-card sol-bento-card reveal">
                    <div class="sol-bento-head">
                        <span class="sol-pill-badge sm">
                            <span class="sol-badge-icon indigo">@include('frontend.partials.icon', ['name' => 'sitemap'])</span>
                            <span>Pocket Tree</span>
                        </span>
                        <a href="#demoModal" class="sol-circle-arrow" data-demo-open data-module-target="Mobile Genealogy Tree" aria-label="Preview Genealogy Tree">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                        </a>
                    </div>
                    <div class="sol-bento-art sol-bento-art--stage">
                        @include('frontend.partials.sol-ref-artwork', ['name' => 'tree'])
                    </div>
                    <div class="sol-bento-copy">
                        <h3>Touch Tree Explorer</h3>
                        <p>Pinch, inspect &amp; place prospects cleanly.</p>
                    </div>
                </article>

                <article class="sol-glass-card sol-bento-card reveal">
                    <div class="sol-bento-head">
                        <span class="sol-pill-badge sm">
                            <span class="sol-badge-icon blue">@include('frontend.partials.icon', ['name' => 'mobile'])</span>
                            <span>Multi-Platform</span>
                        </span>
                        <a href="#demoModal" class="sol-circle-arrow" data-demo-open data-module-target="Android & iOS App UI" aria-label="Preview Mobile App">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                        </a>
                    </div>
                    <div class="sol-bento-art sol-bento-art--stage">
                        @include('frontend.partials.sol-ref-artwork', ['name' => 'phone'])
                    </div>
                    <div class="sol-bento-copy">
                        <h3>Distributor Mobile Apps</h3>
                        <p>iOS &amp; Android pocket access live.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    @include('frontend.partials.cta')
@endsection
