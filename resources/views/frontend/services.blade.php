@extends('frontend.layouts.app')

@section('title', 'MLM Software Services | Binary, Matrix, Unilevel, AI & Mobile Apps')
@section('description', 'Premium MLM software services for compensation plans, e-commerce MLM, wallets, payouts, crypto, recharge/DMT, mobile apps, and custom AI integration modules.')

@php
    $serviceCards = [
        ['id' => 'binary-mlm-software', 'category' => 'compensation', 'icon' => 'sitemap', 'image' => 'uploads/2.png', 'title' => 'Binary MLM Software', 'text' => 'Left-right team placement, matching bonuses, spillover, capping, flushing, and payout controls.', 'tags' => ['Binary', 'Secure', 'Custom Built']],
        ['id' => 'matrix-mlm-software', 'category' => 'compensation', 'icon' => 'grid', 'image' => 'uploads/3.png', 'title' => 'Matrix MLM Software', 'text' => 'Forced matrix, stage upgrades, level income, auto spillover, and admin-defined matrix rules.', 'tags' => ['Matrix', 'Scalable', 'Automated']],
        ['id' => 'unilevel-mlm-software', 'category' => 'compensation', 'icon' => 'layer', 'image' => 'uploads/1.png', 'title' => 'Unilevel MLM Software', 'text' => 'Simple sponsor tree, depth commissions, rank rewards, leadership bonuses, and team reports.', 'tags' => ['Unilevel', 'Easy to Use', 'Reports']],
        ['id' => 'board-mlm-software', 'category' => 'compensation', 'icon' => 'puzzle', 'image' => 'uploads/7.png', 'title' => 'Board MLM Software', 'text' => 'Board cycling, splits, stages, matrix movement, reward tracking, and payout visibility.', 'tags' => ['Board', 'Cycles', 'Custom']],
        ['id' => 'generation-mlm-software', 'category' => 'compensation', 'icon' => 'users', 'image' => 'uploads/8.png', 'title' => 'Generation MLM Software', 'text' => 'Generation income, depth tracking, rank advancement, qualifying sales, and leadership logic.', 'tags' => ['Generation', 'Ranks', 'Depth']],
        ['id' => 'single-leg-mlm-software', 'category' => 'compensation', 'icon' => 'seedling', 'image' => 'uploads/10.png', 'title' => 'Single Leg MLM Software', 'text' => 'Single-line growth models with fixed payout rules, team visibility, and simplified admin controls.', 'tags' => ['Single Leg', 'Fast Setup', 'Simple']],

        ['id' => 'ecommerce-mlm-software', 'category' => 'commerce', 'icon' => 'store', 'image' => 'uploads/4.png', 'title' => 'E-commerce MLM Software', 'text' => 'Product catalog, orders, invoices, coupons, repurchase, tax, shipping, and commission triggers.', 'tags' => ['Commerce', 'Repurchase', 'Orders']],
        ['id' => 'wallet-payout-system', 'category' => 'commerce', 'icon' => 'wallet', 'image' => 'uploads/P1778757746.jpg', 'title' => 'Wallet and Payout System', 'text' => 'Secure ledgers, withdrawal approvals, payout previews, finance exports, and audit trails.', 'tags' => ['Wallet', 'Secure', 'Audit']],
        ['id' => 'recharge-dmt-modules', 'category' => 'commerce', 'icon' => 'receipt', 'image' => 'uploads/11.png', 'title' => 'Recharge/DMT Modules', 'text' => 'Recharge, domestic money transfer, agent commissions, transaction history, and settlement reports.', 'tags' => ['Recharge', 'DMT', 'Agents']],
        ['id' => 'crypto-mlm-software', 'category' => 'commerce', 'icon' => 'coin', 'image' => 'uploads/12.jpg', 'title' => 'Crypto MLM Software', 'text' => 'Crypto-ready payment flows, token balance views, wallet records, and multi-currency reporting.', 'tags' => ['Crypto', 'Wallets', 'Multi Currency']],
        ['id' => 'subscription-modules', 'category' => 'commerce', 'icon' => 'calendar', 'image' => 'uploads/5.png', 'title' => 'Subscription Modules', 'text' => 'Renewals, package validity, recurring member access, and subscription-driven commission rules.', 'tags' => ['Subscription', 'Renewals', 'Plans']],
        ['id' => 'repurchase-modules', 'category' => 'commerce', 'icon' => 'cart', 'image' => 'uploads/9.png', 'title' => 'Repurchase Modules', 'text' => 'Consumption volume, repeat orders, product points, repurchase qualifications, and loyalty rules.', 'tags' => ['Repurchase', 'Products', 'Volume']],

        ['id' => 'ai-chatbot-support', 'category' => 'ai automation', 'icon' => 'bot', 'image' => 'uploads/P1778757788.jpg', 'title' => 'AI Chatbot for Support', 'text' => 'AI-powered support can be integrated to answer plan, wallet, onboarding, and policy questions.', 'tags' => ['AI Ready', 'Support', 'Custom Module']],
        ['id' => 'ai-lead-qualification', 'category' => 'ai automation', 'icon' => 'spark', 'image' => 'uploads/P1778757679.jpg', 'title' => 'AI Lead Qualification', 'text' => 'Help sales teams classify inquiries, identify serious prospects, and prioritize follow-ups.', 'tags' => ['AI Ready', 'Leads', 'Sales']],
        ['id' => 'ai-onboarding-assistant', 'category' => 'ai automation', 'icon' => 'support', 'image' => 'uploads/6.png', 'title' => 'AI Distributor Onboarding Assistant', 'text' => 'Guide distributors through setup, referral sharing, wallet basics, product learning, and first steps.', 'tags' => ['AI Ready', 'Onboarding', 'Mobile']],
        ['id' => 'ai-admin-insights', 'category' => 'ai automation', 'icon' => 'chart', 'image' => 'uploads/P1778757841.jpg', 'title' => 'AI-Powered Admin Insights', 'text' => 'Surface smart insights for sales volume, inactive teams, payout load, and growth opportunities.', 'tags' => ['Insights', 'Admin', 'Analytics']],
        ['id' => 'ai-payout-alerts', 'category' => 'ai automation', 'icon' => 'alert', 'image' => 'uploads/P1778757746.jpg', 'title' => 'AI Payout Anomaly Alerts', 'text' => 'Flag unusual payout or wallet patterns for admin review before finance approval.', 'tags' => ['AI Ready', 'Payouts', 'Risk']],
        ['id' => 'ai-knowledge-base', 'category' => 'ai automation', 'icon' => 'file', 'image' => 'uploads/P1778754121.jpg', 'title' => 'AI Knowledge Base Search', 'text' => 'Let users search training, plan, product, policy, and support content with guided answers.', 'tags' => ['Knowledge Base', 'Support', 'Search']],
        ['id' => 'ai-workflow-automation', 'category' => 'ai automation', 'icon' => 'automation', 'image' => 'uploads/P1779103619_img1_6a0af7837f262.jfif', 'title' => 'AI Workflow Automation', 'text' => 'Automate repetitive onboarding, reminders, support routing, admin prompts, and reporting workflows.', 'tags' => ['Automation', 'AI Ready', 'Ops']],

        ['id' => 'android-mlm-app', 'category' => 'mobile', 'icon' => 'mobile', 'image' => 'uploads/mobile.png', 'title' => 'Android MLM App', 'text' => 'Android app with dashboard, wallet, income, referral sharing, team tracking, and push alerts.', 'tags' => ['Android', 'Mobile', 'Distributor']],
        ['id' => 'ios-mlm-app', 'category' => 'mobile', 'icon' => 'shield', 'image' => 'uploads/P1778754169.jpg', 'title' => 'iOS MLM App', 'text' => 'iPhone app experience with secure login, clean navigation, wallet views, and real-time updates.', 'tags' => ['iOS', 'Secure', 'Premium']],
        ['id' => 'mobile-dashboard', 'category' => 'mobile', 'icon' => 'admin', 'image' => 'uploads/P1778754121.jpg', 'title' => 'Distributor Dashboard', 'text' => 'Mobile dashboard for balance, income tracking, referrals, downline, announcements, and rank progress.', 'tags' => ['Dashboard', 'Income', 'Team']],
        ['id' => 'mobile-push-notifications', 'category' => 'mobile', 'icon' => 'bell', 'image' => 'uploads/P1778754169.jpg', 'title' => 'Push Notifications', 'text' => 'Notify users about payouts, referrals, rank upgrades, product offers, and support updates.', 'tags' => ['Alerts', 'Engagement', 'Mobile']],
        ['id' => 'website-push-notifications', 'category' => 'automation mobile', 'icon' => 'broadcast', 'image' => 'uploads/P1778754169.jpg', 'title' => 'Website Notification Message', 'text' => 'Extend your MLM platform\'s communication capabilities with push notifications for supported Android devices. Send website announcements to all eligible members or selected audiences according to your configured notification rules.', 'tags' => ['Website Notification Message', 'Android Grouping', 'Announcements']],
    ];

    $categories = [
        ['filter' => 'all', 'label' => 'All Services'],
        ['filter' => 'compensation', 'label' => 'Compensation'],
        ['filter' => 'commerce', 'label' => 'Business Modules'],
        ['filter' => 'ai', 'label' => 'AI Integration'],
        ['filter' => 'mobile', 'label' => 'Mobile Apps'],
        ['filter' => 'automation', 'label' => 'Automation'],
    ];

    $process = [
        ['icon' => 'sliders', 'title' => 'Map your MLM rules', 'text' => 'We document plan logic, ranks, wallets, payout caps, product rules, and compliance needs.'],
        ['icon' => 'code', 'title' => 'Build the platform layer', 'text' => 'Admin console, distributor dashboard, genealogy, wallet, reports, and integrations are built around your scope.'],
        ['icon' => 'ai', 'title' => 'Add AI where useful', 'text' => 'AI support, onboarding, lead qualification, alerts, and insights are added as realistic custom modules.'],
        ['icon' => 'rocket', 'title' => 'Test and launch confidently', 'text' => 'We review payout accuracy, mobile responsiveness, security, reports, and launch readiness.'],
    ];
@endphp

@section('content')
    @include('frontend.partials.inner-hero', [
        'heroId' => 'servicesHeroTitle',
        'visual' => 'dashboard',
        'breadcrumbs' => [
            ['label' => 'Home', 'url' => route('frontend.home')],
            ['label' => 'Services'],
        ],
        'badgeIcon' => 'grid',
        'badge' => 'Premium MLM Software Services',
        'titleHtml' => 'Custom MLM Modules.<br><span class="hero-gradient-text">Engineered for Scale.</span>',
        'lead' => 'Choose the modules your business needs: Binary, Matrix, Unilevel, Board, Generation, Single Leg, e-commerce, wallets, payouts, crypto, recharge/DMT, mobile apps, and AI integration.',
        'primaryBtn' => ['label' => 'Configure Your MLM Plan', 'href' => route('frontend.contact') . '#consultation'],
        'secondaryBtn' => ['label' => 'Explore AI Modules', 'href' => '#ai-integration', 'icon' => 'ai'],
        'chips' => [
            ['icon' => 'sitemap', 'label' => 'Binary · Matrix · Unilevel'],
            ['icon' => 'wallet', 'label' => 'Ledger Wallets'],
            ['icon' => 'mobile', 'label' => 'Android & iOS'],
            ['icon' => 'ai', 'label' => '6 AI Modules'],
        ],
    ])

    <section id="compensation" class="inner-wave-section" aria-labelledby="servicesTitle">
        @include('frontend.partials.section-bg', ['tone' => 'blue'])
        <div class="container">
            <div class="sol-ref-heading text-center reveal">
                <span class="sol-ref-eyebrow">
                    @include('frontend.partials.icon', ['name' => 'filter'])
                    <span>24 Enterprise Modules</span>
                </span>
                <h2 id="servicesTitle">Every Module You Need. <span class="hero-gradient-text">Built in One Stack.</span></h2>
                <p>Combine any compensation plan, e-wallet ledger, e-commerce flow, mobile app, or AI module into one platform.</p>
            </div>

            <div class="mlm-types-filter reveal" data-filter-group="services" role="group" aria-label="Filter services">
                @foreach ($categories as $index => $category)
                    <button class="filter-pill {{ $index === 0 ? 'is-active' : '' }}" type="button"
                        data-filter="{{ $category['filter'] }}" aria-pressed="{{ $index === 0 ? 'true' : 'false' }}">
                        {{ $category['label'] }}
                    </button>
                @endforeach
            </div>

            <div class="mlm-types-grid">
                @foreach ($serviceCards as $service)
                    <article id="{{ $service['id'] }}" class="sol-glass-card mlm-type-card tone-{{ $loop->odd ? 'blue' : 'purple' }} reveal"
                        data-filter-target="services" data-category="{{ $service['category'] }}">
                        <div class="mlm-type-top">
                            <span class="icon-squircle-3d tone-{{ $loop->odd ? 'blue' : 'purple' }}">
                                @include('frontend.partials.icon', ['name' => $service['icon']])
                            </span>
                            <span class="sol-pill-badge sm">{{ $service['tags'][0] ?? 'Custom Built' }}</span>
                        </div>
                        <div class="mlm-type-body">
                            <h3>{{ $service['title'] }}</h3>
                            <p>{{ \Illuminate\Support\Str::limit($service['text'], 110) }}</p>
                        </div>
                        <div class="mlm-type-foot">
                            <span class="mlm-type-rule">{{ implode(' · ', array_slice($service['tags'], 1)) ?: 'Enterprise Ready' }}</span>
                            <a href="#demoModal" class="sol-circle-arrow sm" data-demo-open data-module-target="{{ $service['title'] }}" aria-label="Request demo for {{ $service['title'] }}">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14M13 6l6 6-6 6" />
                                </svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="business-modules" class="inner-wave-section">
        @include('frontend.partials.section-bg', ['tone' => 'purple'])
        <div class="container">
            <div class="sol-ref-heading text-center reveal">
                <span class="sol-ref-eyebrow">@include('frontend.partials.icon', ['name' => 'store']) Business &amp; Commerce Engine</span>
                <h2>Connect Products, Wallets &amp; <span class="hero-gradient-text">Automated Payouts.</span></h2>
                <p>E-commerce checkouts, double-entry wallets, subscriptions, and repurchase rules synced directly to payouts.</p>
            </div>

            <div class="inner-home-bento-2">
                <article class="sol-glass-card reveal" style="justify-content:space-between;">
                    <div class="sol-card-copy">
                        <span class="sol-pill-badge">
                            <span class="status-dot"></span>
                            <span>Integrated Commerce</span>
                        </span>
                        <h3>Unified Storefront &amp; Payout Ledger</h3>
                        <p>Connect online product sales, BV/PV points, tax invoices, recharge/DMT settlements, and crypto-ready reporting live.</p>

                        <div class="bento-art-soft-card" style="margin:10px 0 6px;">
                            <picture>
                                <source srcset="{{ asset('frontendassets/images/sections/mlm-wallet-payouts-3d.webp') }}" type="image/webp">
                                <img src="{{ asset('frontendassets/images/sections/mlm-wallet-payouts-3d.jpg') }}" alt="3D Digital E-Wallet and Automated MLM Payouts" width="1152" height="864" loading="lazy" decoding="async" style="max-height:220px;width:100%;object-fit:contain;">
                            </picture>
                        </div>

                        <div class="ui-wallet-preview" aria-label="Sample product BV sync widget">
                            <div class="ui-wallet-top">
                                <span>Order BV &rarr; E-Wallet Sync (Preview)</span>
                                <span class="ui-wallet-badge">Auto Ledger</span>
                            </div>
                            <div class="ui-wallet-bal">+2,450 BV Settled</div>
                            <div class="ui-wallet-actions">
                                <span class="ui-wallet-chip">Instant BV Credit</span>
                                <span class="ui-wallet-chip">TDS Auto-Deducted</span>
                            </div>
                        </div>

                        <div class="inner-flow-widget-list" style="margin-top:8px;">
                            <div class="inner-flow-pill">
                                <div class="inner-flow-pill-left">
                                    <span class="icon-squircle-3d tone-blue">@include('frontend.partials.icon', ['name' => 'cart'])</span>
                                    <div><strong>Product Checkout &amp; Repurchase</strong><small>Instant BV/PV &amp; qualification points</small></div>
                                </div>
                                <span class="inner-tag-pill">Auto BV</span>
                            </div>
                            <div class="inner-flow-pill">
                                <div class="inner-flow-pill-left">
                                    <span class="icon-squircle-3d tone-purple">@include('frontend.partials.icon', ['name' => 'wallet'])</span>
                                    <div><strong>Segregated Wallet &amp; TDS</strong><small>Holding, payout &amp; purchase wallets</small></div>
                                </div>
                                <span class="inner-tag-pill">Ledger</span>
                            </div>
                        </div>
                    </div>
                </article>

                <article class="sol-glass-card sol-card-right reveal">
                    <div class="sol-card-copy">
                        <span class="sol-pill-badge">
                            <span class="sol-badge-icon purple">@include('frontend.partials.icon', ['name' => 'bolt'])</span>
                            <span>Order to Payout Pipeline</span>
                        </span>
                        <h3>Deterministic Commission Flow</h3>
                        <p>Every order flows through rule validation, capping limits, and audit trails without manual spreadsheets.</p>

                        <div class="bento-art-soft-card" style="margin:10px 0 6px;">
                            <picture>
                                <source srcset="{{ asset('frontendassets/images/sections/mlm-genealogy-3d.webp') }}" type="image/webp">
                                <img src="{{ asset('frontendassets/images/sections/mlm-genealogy-3d.jpg') }}" alt="3D MLM Distributor Network Pyramid &amp; Lineage" width="1152" height="864" loading="lazy" decoding="async" style="max-height:220px;width:100%;object-fit:contain;">
                            </picture>
                        </div>

                        <div class="inner-flow-widget-list">
                            <div class="inner-flow-pill">
                                <div class="inner-flow-pill-left">
                                    <span class="icon-squircle-3d tone-blue">@include('frontend.partials.icon', ['name' => 'receipt'])</span>
                                    <div><strong>01. Order Captured</strong><small>Taxes, coupons &amp; invoice stored</small></div>
                                </div>
                                <span class="inner-tag-pill">Step 01</span>
                            </div>
                            <div class="inner-flow-pill">
                                <div class="inner-flow-pill-left">
                                    <span class="icon-squircle-3d tone-indigo">@include('frontend.partials.icon', ['name' => 'sitemap'])</span>
                                    <div><strong>02. Rules Evaluated</strong><small>Binary match, level depth &amp; rank gates</small></div>
                                </div>
                                <span class="inner-tag-pill">Step 02</span>
                            </div>
                            <div class="inner-flow-pill">
                                <div class="inner-flow-pill-left">
                                    <span class="icon-squircle-3d tone-purple">@include('frontend.partials.icon', ['name' => 'shield'])</span>
                                    <div><strong>03. Audited Payout Credit</strong><small>Ledger updated &amp; withdrawal queued</small></div>
                                </div>
                                <span class="inner-tag-pill">Step 03</span>
                            </div>
                        </div>
                    </div>

                    <div class="sol-match-widget" style="margin-top:8px;">
                        <div class="sol-match-col">
                            <span>Validation</span>
                            <strong>Rule Checked</strong>
                        </div>
                        <div class="sol-match-pill">Zero Leakage</div>
                        <div class="sol-match-col right">
                            <span>Audit Trail</span>
                            <strong>Immutable</strong>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section id="ai-integration" class="inner-wave-section" aria-labelledby="servicesAiTitle">
        @include('frontend.partials.section-bg', ['tone' => 'blue'])
        <div class="container">
            <div class="sol-ref-heading text-center reveal">
                <span class="sol-ref-eyebrow">@include('frontend.partials.icon', ['name' => 'ai']) 6 Built-In AI Assistants</span>
                <h2 id="servicesAiTitle">Practical <span class="hero-gradient-text">AI Automation</span> for Operations.</h2>
                <p>Support, onboarding, navigation, form filling, plan explanations, and push notifications working inside your platform.</p>
            </div>

            <div class="inner-home-bento-2">
                <article class="sol-glass-card sol-card-left reveal">
                    <div class="sol-card-copy">
                        <span class="sol-pill-badge">
                            <span class="status-dot"></span>
                            <span>AI Assistants Active</span>
                        </span>
                        <h3>AI Business Assistant &amp; Automation</h3>
                        <p>Natural language routing, KYC auto-fill, voice talk, and smart payout anomaly monitoring.</p>
                        <a href="{{ route('frontend.ai-integration') }}" class="sol-cta-pill">
                            <span>Explore AI Suite</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                    <div class="sol-card-art">
                        @include('frontend.partials.sol-ref-artwork', ['name' => 'robot'])
                    </div>
                </article>

                <div class="inner-flow-widget-list reveal" style="margin-top:0;">
                    <div class="inner-flow-pill">
                        <div class="inner-flow-pill-left">
                            <span class="icon-squircle-3d tone-blue">@include('frontend.partials.icon', ['name' => 'bot'])</span>
                            <div><strong>AI Support &amp; Chat Assistant</strong><small>24/7 role-scoped wallet &amp; onboarding Q&amp;A</small></div>
                        </div>
                        <span class="inner-tag-pill">Support</span>
                    </div>
                    <div class="inner-flow-pill">
                        <div class="inner-flow-pill-left">
                            <span class="icon-squircle-3d tone-purple">@include('frontend.partials.icon', ['name' => 'spark'])</span>
                            <div><strong>AI Lead Qualification</strong><small>Prioritize hot distributor &amp; client inquiries</small></div>
                        </div>
                        <span class="inner-tag-pill">Sales</span>
                    </div>
                    <div class="inner-flow-pill">
                        <div class="inner-flow-pill-left">
                            <span class="icon-squircle-3d tone-blue">@include('frontend.partials.icon', ['name' => 'alert'])</span>
                            <div><strong>AI Payout Anomaly Alerts</strong><small>Flag irregular volume before approval</small></div>
                        </div>
                        <span class="inner-tag-pill">Finance</span>
                    </div>
                    <div class="inner-flow-pill">
                        <div class="inner-flow-pill-left">
                            <span class="icon-squircle-3d tone-purple">@include('frontend.partials.icon', ['name' => 'chart'])</span>
                            <div><strong>AI Admin Insights</strong><small>Executive trends &amp; inactive leg visibility</small></div>
                        </div>
                        <span class="inner-tag-pill">Analytics</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="mobile-services" class="inner-wave-section">
        @include('frontend.partials.section-bg', ['tone' => 'purple'])
        <div class="container">
            <div class="inner-home-bento-2">
                <article class="sol-glass-card sol-card-right reveal">
                    <div class="inner-bento-media-card" style="gap:16px;">
                        <div class="sol-card-copy">
                            <span class="sol-pill-badge">
                                <span class="sol-badge-icon blue">@include('frontend.partials.icon', ['name' => 'mobile'])</span>
                                <span>Android &amp; iOS Apps</span>
                            </span>
                            <h3>Mobile Experience Connected Live</h3>
                            <p>Give field leaders pocket access to earnings, wallets, referral links, genealogy trees, push alerts, and AI help.</p>
                            <div class="ui-cap-pills">
                                <span class="ui-cap-pill"><span class="dot"></span>Wallet Sync</span>
                                <span class="ui-cap-pill purple"><span class="dot"></span>Push Alerts</span>
                                <span class="ui-cap-pill"><span class="dot"></span>Touch Tree</span>
                            </div>
                        </div>
                        <div class="bento-art-soft-card">
                            <picture>
                                <source srcset="{{ asset('frontendassets/images/sections/mobile-dual-phones.webp') }}" type="image/webp">
                                <img src="{{ asset('frontendassets/images/sections/mobile-dual-phones.jpg') }}" alt="Android and iOS MLM Mobile App Preview" width="1152" height="864" loading="lazy" decoding="async">
                            </picture>
                        </div>
                    </div>

                    <div class="sol-match-widget">
                        <div class="sol-match-col">
                            <span>Sync Speed</span>
                            <strong>Real-Time</strong>
                        </div>
                        <div class="sol-match-pill">iOS + Android</div>
                        <div class="sol-match-col right">
                            <span>Live Uptime</span>
                            <strong>99.98%</strong>
                        </div>
                    </div>

                    <div>
                        <a href="{{ route('frontend.mobile-app') }}" class="btn-hero-primary">
                            <span>View Mobile App</span>
                            <span class="btn-hero-circle" aria-hidden="true">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                            </span>
                        </a>
                    </div>
                </article>

                <article class="sol-glass-card reveal">
                    <div class="sol-card-copy">
                        <span class="sol-pill-badge">
                            <span class="sol-badge-icon purple">@include('frontend.partials.icon', ['name' => 'rocket'])</span>
                            <span>4-Step Delivery Lifecycle</span>
                        </span>
                        <h3>How We Launch Your Platform</h3>
                        <div class="inner-flow-widget-list">
                            @php $stepTags = ['Plan', 'Build', 'AI', 'Launch']; @endphp
                            @foreach ($process as $item)
                                <div class="inner-flow-pill">
                                    <div class="inner-flow-pill-left">
                                        <span class="icon-squircle-3d tone-{{ $loop->odd ? 'blue' : 'purple' }}">@include('frontend.partials.icon', ['name' => $item['icon']])</span>
                                        <div><strong>0{{ $loop->iteration }}. {{ $item['title'] }}</strong><small>{{ $item['text'] }}</small></div>
                                    </div>
                                    <span class="inner-tag-pill">{{ $stepTags[$loop->index] ?? 'Step' }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="inner-wave-section" id="servicesPushFlow" aria-labelledby="howPushWorks">
        @include('frontend.partials.section-bg', ['tone' => 'blue'])
        <div class="container">
            @include('frontend.partials.push-notifications-flow')
        </div>
    </section>

    @include('frontend.partials.cta')
@endsection