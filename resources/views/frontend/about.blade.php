@extends('frontend.layouts.app')

@section('title', 'About Our MLM Software Development Company')
@section('description', 'Learn about our MLM software development team building secure wallets, genealogy, payouts, mobile apps, admin dashboards, and custom AI-ready software modules.')
@section('image', asset('frontendassets/images/sections/about-building.jpg'))

@php
    $capabilities = [
        [
            'icon' => 'sitemap',
            'badge' => 'Capability 01',
            'title' => 'Custom MLM Development',
            'text' => 'Binary, matrix, unilevel, board, generation, single leg, investment, crypto, and custom compensation logic.',
            'rule' => 'Plan Accuracy',
            'tags' => ['Binary & Matrix', 'Unilevel', 'Hybrid'],
        ],
        [
            'icon' => 'shield',
            'badge' => 'Capability 02',
            'title' => 'Secure Architecture',
            'text' => 'Role-based access, wallet ledgers, payout locks, audit trails, and strict controls for sensitive operations.',
            'rule' => 'Enterprise Lock',
            'tags' => ['Double-Entry', 'RBAC & Audit'],
        ],
        [
            'icon' => 'ai',
            'badge' => 'Capability 03',
            'title' => 'AI Integration Partner',
            'text' => 'Custom AI modules for distributor support, onboarding, lead qualification, admin insights, and workflow automation.',
            'rule' => '6 AI Modules',
            'tags' => ['Voice & Chat AI', 'Anomaly Alerts'],
        ],
        [
            'icon' => 'wallet',
            'badge' => 'Capability 04',
            'title' => 'Wallet & Payout Systems',
            'text' => 'Segregated wallet balances, TDS deductions, withdrawal approvals, finance previews, and complete ledger logs.',
            'rule' => 'Ledger First',
            'tags' => ['TDS & Fees', 'Instant Payouts'],
        ],
        [
            'icon' => 'mobile',
            'badge' => 'Capability 05',
            'title' => 'Mobile-First Development',
            'text' => 'Responsive web dashboards plus native Android and iOS app experiences synced live to your admin console.',
            'rule' => '99.98% Sync',
            'tags' => ['Native iOS', 'Native Android'],
        ],
        [
            'icon' => 'spark',
            'badge' => 'Capability 06',
            'title' => 'Modern SaaS UI / UX',
            'text' => 'Clean enterprise interfaces making admin workflows, distributor actions, and analytical reports clear.',
            'rule' => 'Glassmorphism UI',
            'tags' => ['Fast Navigation', 'Mobile Ready'],
        ],
    ];

    $values = [
        [
            'title' => 'Tailored Plan Logic',
            'tag' => 'Custom Fit',
            'text' => 'We shape every platform around client-specific compensation rules instead of forcing a rigid template.',
        ],
        [
            'title' => 'Grounded AI Integration',
            'tag' => 'Practical AI',
            'text' => 'We keep AI messaging realistic and integrate assistants only where they tangibly speed up operations.',
        ],
        [
            'title' => 'Maintainable Scale',
            'tag' => 'Long-Term',
            'text' => 'Clean Laravel codebase, indexed genealogy queries, and modular upgrades built for multi-year growth.',
        ],
        [
            'title' => 'Audit-First Reliability',
            'tag' => 'Ledger Safe',
            'text' => 'Prioritizing payout accuracy, double-entry financial checks, mobile ergonomics, and zero-tamper security.',
        ],
    ];
@endphp

@section('content')
    @include('frontend.partials.inner-hero', [
        'heroId' => 'aboutHeroTitle',
        'visual' => 'globe',
        'stageToastTitle' => '500+ Launches Supported',
        'stageToastSub' => '10+ Years · 40+ Enterprise Modules',
        'breadcrumbs' => [
            ['label' => 'Home', 'url' => route('frontend.home')],
            ['label' => 'About Us'],
        ],
        'badgeIcon' => 'globe',
        'badge' => 'Enterprise MLM Engineers',
        'titleHtml' => 'Engineering Enterprise<br><span class="hero-gradient-text">AI MLM Platforms.</span>',
        'lead' => 'We design and engineer scalable direct-selling ecosystems with double-entry wallets, high-speed genealogy engines, native mobile apps, and 6 practical AI assistants.',
        'primaryBtn' => ['label' => 'Talk to Software Expert', 'href' => route('frontend.contact') . '#consultation'],
        'secondaryBtn' => ['label' => 'Explore AI Services', 'href' => route('frontend.ai-integration'), 'icon' => 'ai'],
        'chips' => [
            ['icon' => 'users', 'label' => '500+ Launches Supported'],
            ['icon' => 'shield', 'label' => '10+ Years Experience'],
            ['icon' => 'globe', 'label' => '40+ Modules & APIs'],
            ['icon' => 'bolt', 'label' => '99.98% Architecture Uptime'],
        ],
    ])

    @include('frontend.partials.about-company-section')

    <!-- SECTION 02: Core Capabilities Asymmetric Bento Widgets -->
    <section id="capabilities" class="inner-wave-section" aria-labelledby="capabilitiesTitle">
        @include('frontend.partials.section-bg', ['tone' => 'blue'])
        <div class="container">
            <div class="sol-ref-heading text-center reveal">
                <span class="sol-ref-eyebrow">@include('frontend.partials.icon', ['name' => 'bolt']) Core Capabilities</span>
                <h2 id="capabilitiesTitle">Engineered for <span class="hero-gradient-text">Accuracy &amp; Clarity.</span></h2>
                <p>Deep MLM domain knowledge, clean backend architecture, mobile UI, and AI-ready tooling built around your plan rules.</p>
            </div>

            <div class="mlm-types-grid cols-3">
                @foreach ($capabilities as $item)
                    <article class="sol-glass-card mlm-type-card tone-{{ $loop->odd ? 'blue' : 'purple' }} reveal">
                        <div class="mlm-type-top">
                            <span class="icon-squircle-3d tone-{{ $loop->odd ? 'blue' : 'purple' }}">
                                @include('frontend.partials.icon', ['name' => $item['icon']])
                            </span>
                            <span class="sol-pill-badge sm">{{ $item['badge'] }}</span>
                        </div>
                        <div class="mlm-type-body">
                            <h3>{{ $item['title'] }}</h3>
                            <p>{{ $item['text'] }}</p>
                            <div class="ui-cap-pills">
                                @foreach ($item['tags'] as $tag)
                                    <span class="ui-cap-pill {{ $loop->even ? 'purple' : '' }}"><span class="dot"></span>{{ $tag }}</span>
                                @endforeach
                            </div>
                        </div>
                        <div class="mlm-type-foot">
                            <span class="mlm-type-rule">{{ $item['rule'] }}</span>
                            <a href="{{ route('frontend.services') }}" class="sol-circle-arrow sm" aria-label="Explore {{ $item['title'] }}">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- SECTION 03: Engineering Culture & AI Stack Bento -->
    <section class="inner-wave-section" aria-labelledby="valuesTitle">
        @include('frontend.partials.section-bg', ['tone' => 'purple'])
        <div class="container">
            <div class="sol-ref-heading text-center reveal">
                <span class="sol-ref-eyebrow">@include('frontend.partials.icon', ['name' => 'shield']) Engineering Culture</span>
                <h2 id="valuesTitle">Secure, Flexible &amp; <span class="hero-gradient-text">Built Around Your Rules.</span></h2>
                <p>Reliable calculation engines, audit trails, and optional AI workflows when your operations are ready.</p>
            </div>

            <div class="inner-home-bento-2">
                <article class="sol-glass-card reveal" style="padding:26px;">
                    <div class="sol-card-copy">
                        <span class="sol-pill-badge">
                            <span class="status-dot"></span>
                            <span>4 Engineering Principles</span>
                        </span>
                        <h3>How We Build Every Platform</h3>
                        <div class="inner-flow-widget-list">
                            @foreach ($values as $value)
                                <div class="inner-flow-pill">
                                    <div class="inner-flow-pill-left">
                                        <span class="icon-squircle-3d tone-{{ $loop->odd ? 'blue' : 'purple' }}">@include('frontend.partials.icon', ['name' => 'check'])</span>
                                        <div>
                                            <strong>0{{ $loop->iteration }}. {{ $value['title'] }}</strong>
                                            <small>{{ $value['text'] }}</small>
                                        </div>
                                    </div>
                                    <span class="inner-tag-pill">{{ $value['tag'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </article>

                <article class="sol-glass-card sol-card-right reveal" style="padding:26px;">
                    <div class="inner-bento-media-card" style="gap:14px;">
                        <div class="sol-card-copy">
                            <span class="sol-pill-badge">
                                <span class="sol-badge-icon purple">@include('frontend.partials.icon', ['name' => 'ai'])</span>
                                <span>AI-Ready Roadmap</span>
                            </span>
                            <h3>Smart Modules Integrated Cleanly</h3>
                            <p>Operational assistants, KYC automation &amp; anomaly alerts unified in one Laravel + mobile architecture.</p>
                        </div>
                        <div class="bento-art-soft-card">
                            <picture>
                                <source srcset="{{ asset('frontendassets/images/sections/mlm-genealogy-3d.webp') }}" type="image/webp">
                                <img src="{{ asset('frontendassets/images/sections/mlm-genealogy-3d.jpg') }}" alt="3D MLM Architecture Network Hierarchy" width="1152" height="864" loading="lazy" decoding="async">
                            </picture>
                        </div>
                    </div>

                    <div class="sol-match-widget">
                        <div class="sol-match-col">
                            <span>Backend Core</span>
                            <strong>Laravel + MySQL</strong>
                        </div>
                        <div class="sol-match-pill">Ledger Safe</div>
                        <div class="sol-match-col right">
                            <span>Client Surfaces</span>
                            <strong>Web + iOS/Android</strong>
                        </div>
                    </div>

                    <div class="inner-flow-widget-list" style="margin-top:4px;">
                        <div class="inner-flow-pill">
                            <div class="inner-flow-pill-left">
                                <span class="icon-squircle-3d tone-blue">@include('frontend.partials.icon', ['name' => 'message'])</span>
                                <div><strong>AI Support Knowledge Base</strong><small>Approved plan &amp; payout Q&amp;A</small></div>
                            </div>
                            <span class="inner-tag-pill">Support</span>
                        </div>
                        <div class="inner-flow-pill">
                            <div class="inner-flow-pill-left">
                                <span class="icon-squircle-3d tone-purple">@include('frontend.partials.icon', ['name' => 'chart'])</span>
                                <div><strong>Admin Insights Layer</strong><small>Volume signals &amp; inactive leg visibility</small></div>
                            </div>
                            <span class="inner-tag-pill">Ops</span>
                        </div>
                    </div>

                    <div style="margin-top:6px;">
                        <a href="{{ route('frontend.ai-integration') }}" class="sol-cta-pill">
                            <span>Explore AI Suite</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    @include('frontend.partials.cta')
    @include('frontend.partials.watch-demo-modal')
@endsection
