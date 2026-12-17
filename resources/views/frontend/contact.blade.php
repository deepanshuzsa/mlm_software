@extends('frontend.layouts.app')

@section('title', 'Contact MLM Software Experts')
@section('description', 'Book a free MLM software consultation, request a custom demo, and discuss AI integration for your MLM platform with our software experts.')

@php
    $contactCards = [
        [
            'icon' => 'phone',
            'tone' => 'blue',
            'badge' => 'Instant Call',
            'live' => true,
            'title' => 'Direct Phone Line',
            'value' => '+91 9058521613',
            'text' => 'Speak directly with our senior MLM software architects for scoping.',
            'cta' => 'Call Engineering Desk',
            'href' => 'tel:+919058521613',
        ],
        [
            'icon' => 'mail',
            'tone' => 'purple',
            'badge' => '< 2h Reply',
            'live' => false,
            'title' => 'Priority Email Desk',
            'value' => 'support@mlmsoftwares.org',
            'text' => 'Share your compensation PDF, plan rules, or technical RFP brief.',
            'cta' => 'Compose Project Email',
            'href' => 'mailto:adarshsahny1167@gmail.com',
        ],
        [
            'icon' => 'map',
            'tone' => 'blue',
            'badge' => 'Global Delivery',
            'live' => false,
            'title' => 'Delhi HQ & Remote',
            'value' => 'Delhi, India · Worldwide',
            'text' => 'In-person workshops in NCR and dedicated remote delivery globally.',
            'cta' => 'Request Remote Sync',
            'href' => '#consultation',
        ],
        [
            'icon' => 'calendar',
            'tone' => 'purple',
            'badge' => '6 Days Live',
            'live' => true,
            'title' => 'Support & Strategy Hours',
            'value' => 'Mon – Sat · 9AM – 7PM IST',
            'text' => 'Book live sandbox walkthroughs, payout audits & AI module reviews.',
            'cta' => 'Reserve Consultation',
            'href' => '#consultation',
        ],
    ];
@endphp

@section('content')
    @include('frontend.partials.inner-hero', [
        'heroId' => 'contactHeroTitle',
        'visual' => 'collab',
        'breadcrumbs' => [
            ['label' => 'Home', 'url' => route('frontend.home')],
            ['label' => 'Contact Us'],
        ],
        'badgeIcon' => 'calendar',
        'badge' => 'Book a Free Consultation',
        'titleHtml' => 'Consult Our <span class="hero-gradient-text">AI MLM Architects.</span>',
        'lead' => 'Discuss your compensation plan rules, ledger wallet workflows, mobile app scope, admin console, and AI integration modules with a software specialist.',
        'primaryBtn' => ['label' => 'Request Live Demo', 'href' => '#consultation'],
        'secondaryBtn' => ['label' => 'Chat on WhatsApp', 'href' => 'https://wa.me/+919058521613', 'target' => '_blank', 'icon' => 'whatsapp'],
        'chips' => [
            ['icon' => 'sitemap', 'label' => 'Binary · Matrix · Unilevel'],
            ['icon' => 'ai', 'label' => 'AI Module Scoping'],
            ['icon' => 'mobile', 'label' => 'Mobile App Timeline'],
        ],
    ])

    <!-- SECTION 01: 4 Premium Direct Channel Bento Cards -->
    <section class="inner-wave-section" aria-label="Contact methods">
        @include('frontend.partials.section-bg', ['tone' => 'blue'])
        <div class="container">
            <div class="sol-ref-heading text-center reveal">
                <span class="sol-ref-eyebrow">@include('frontend.partials.icon', ['name' => 'headset']) Direct Channels</span>
                <h2>Reach Our Engineering <span class="hero-gradient-text">Support Desk.</span></h2>
                <p>Connect directly with the team architecting your compensation engine, e-wallet ledger, mobile apps, and AI modules.</p>
            </div>

            <div class="premium-4-grid">
                @foreach ($contactCards as $card)
                    <article class="sol-glass-card premium-widget-card tone-{{ $card['tone'] }} reveal">
                        <div class="mlm-type-top">
                            <span class="icon-squircle-3d tone-{{ $card['tone'] }}">
                                @include('frontend.partials.icon', ['name' => $card['icon']])
                            </span>
                            <span class="sol-pill-badge sm">
                                @if ($card['live'])
                                    <span class="status-dot"></span>
                                @endif
                                <span>{{ $card['badge'] }}</span>
                            </span>
                        </div>

                        <div class="mlm-type-body">
                            <h3>{{ $card['title'] }}</h3>
                            @if (str_starts_with($card['href'], 'tel:') || str_starts_with($card['href'], 'mailto:'))
                                <a href="{{ $card['href'] }}" class="pw-value-link" style="margin-top:4px;">{{ $card['value'] }}</a>
                            @else
                                <span class="pw-value-text" style="margin-top:4px;">{{ $card['value'] }}</span>
                            @endif
                            <p style="margin-top:6px;">{{ $card['text'] }}</p>
                        </div>

                        <div class="pw-foot">
                            <span class="mlm-type-rule">{{ $card['cta'] }}</span>
                            <a href="{{ $card['href'] }}" class="sol-circle-arrow sm" aria-label="{{ $card['cta'] }}">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- SECTION 02: Interactive Consultation Form + Home-Matched Bento Sidebar -->
    <section id="consultation" class="inner-wave-section" aria-labelledby="consultationTitle">
        @include('frontend.partials.section-bg', ['tone' => 'purple'])
        <div class="container contact-grid" style="align-items:start;">
            <div class="form-card reveal">
                <div class="form-card-head">
                    <span class="sol-ref-eyebrow" style="margin-bottom:0;">@include('frontend.partials.icon', ['name' => 'spark']) Project Scope Form</span>
                    <span class="sol-pill-badge sm">
                        <span class="status-dot"></span>
                        <span>NDA &amp; Free Review</span>
                    </span>
                </div>

                <h2 id="consultationTitle" style="margin-top:10px;">Request Demo or <span class="hero-gradient-text">Discuss AI Integration.</span></h2>
                <p>
                    Share your project details. We review your plan logic, payout ledger, AI modules, and mobile app scope before the call.
                </p>

                <form class="contact-form-modern" action="{{ route('frontend.contact-details') }}" method="POST" style="padding:0;background:transparent;border:none;box-shadow:none;backdrop-filter:none;margin-top:18px;">
                    @csrf

                    @if (session()->has('successMsg'))
                        <div class="alert alert-success" role="alert">
                            {{ session()->get('successMsg') }}
                        </div>
                    @endif

                    <div class="form-row">
                        <label class="form-field">
                            <span class="field-label">Full Name</span>
                            <input class="field-input" type="text" name="name" id="name" placeholder="Your full name" required>
                            @error('name')
                                <small class="error-text">{{ $message }}</small>
                            @enderror
                        </label>

                        <label class="form-field">
                            <span class="field-label">Email Address</span>
                            <input class="field-input" type="email" name="email" id="email" placeholder="you@company.com" required>
                            @error('email')
                                <small class="error-text">{{ $message }}</small>
                            @enderror
                        </label>
                    </div>

                    <div class="form-row">
                        <label class="form-field">
                            <span class="field-label">Phone / WhatsApp Number</span>
                            <input class="field-input" type="tel" name="mobile" id="mobile" placeholder="+91 98XXXXXXXX" required>
                            @error('mobile')
                                <small class="error-text">{{ $message }}</small>
                            @enderror
                        </label>

                        <label class="form-field">
                            <span class="field-label">Country</span>
                            <select class="field-input" name="country" id="country" required>
                                <option value="">Select Country</option>
                                @foreach ($cdata as $country)
                                    <option value="{{ $country->name }}">{{ $country->name }}</option>
                                @endforeach
                            </select>
                            @error('country')
                                <small class="error-text">{{ $message }}</small>
                            @enderror
                        </label>
                    </div>

                    <label class="form-field full-width">
                        <span class="field-label">MLM Compensation Plan Type</span>
                        <select class="field-input" name="plan" required>
                            <option value="">Select MLM Plan</option>
                            <option value="Binary Plan">Binary Plan</option>
                            <option value="Matrix Plan">Matrix Plan</option>
                            <option value="Unilevel Plan">Unilevel Plan</option>
                            <option value="Board Plan">Board Plan</option>
                            <option value="Generation Plan">Generation Plan</option>
                            <option value="Single Leg Plan">Single Leg Plan</option>
                            <option value="Investment Plan">Investment Plan</option>
                            <option value="Crypto Plan">Crypto MLM</option>
                            <option value="Custom Plan">Custom Plan</option>
                        </select>
                        @error('plan')
                            <small class="error-text">{{ $message }}</small>
                        @enderror
                    </label>

                    <label class="form-field full-width">
                        <span class="field-label">Project Details &amp; Goals</span>
                        <textarea class="field-input" name="notes" id="notes" rows="4"
                            placeholder="Tell us about your MLM software, wallet rules, Android/iOS mobile app, or 6 AI assistant requirements." required></textarea>
                        @error('notes')
                            <small class="error-text">{{ $message }}</small>
                        @enderror
                    </label>

                    <button class="btn-hero-primary" type="submit" style="width:100%;justify-content:center;border:none;cursor:pointer;margin-top:4px;">
                        <span>Send Project Inquiry</span>
                        <span class="btn-hero-circle" aria-hidden="true">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                        </span>
                    </button>
                </form>
            </div>

            <aside class="contact-aside reveal">
                <!-- Card 1: 3D Architecture Desk + Fixed Horizontal .sol-match-widget -->
                <article class="sol-glass-card sol-card-right">
                    <div class="inner-bento-media-card" style="gap:16px;">
                        <div class="sol-card-copy">
                            <span class="sol-pill-badge">
                                <span class="status-dot"></span>
                                <span>Fast Architecture Desk</span>
                            </span>
                            <h3>1:1 Plan &amp; AI Scoping</h3>
                            <p>Receive mathematical plan validation, mobile app timeline, and guided admin sandbox walkthrough.</p>
                            <div class="ui-cap-pills">
                                <span class="ui-cap-pill"><span class="dot"></span>Exact Quote</span>
                                <span class="ui-cap-pill purple"><span class="dot"></span>Live Sandbox</span>
                            </div>
                        </div>
                        <div class="bento-art-soft-card">
                            <picture>
                                <source srcset="{{ asset('frontendassets/images/sections/bento-ai-prism.webp') }}" type="image/webp">
                                <img src="{{ asset('frontendassets/images/sections/bento-ai-prism.jpg') }}" alt="3D Frosted AI Consultation Cube" width="1024" height="1024" loading="lazy" decoding="async">
                            </picture>
                        </div>
                    </div>

                    <div class="sol-match-widget">
                        <div class="sol-match-col">
                            <span>Response SLA</span>
                            <strong>Under 24h</strong>
                        </div>
                        <div class="sol-match-pill">Free Scope</div>
                        <div class="sol-match-col right">
                            <span>Confidentiality</span>
                            <strong>NDA Safe</strong>
                        </div>
                    </div>
                </article>

                <!-- Card 2: Interactive Discovery Call Scope Pills -->
                <article class="sol-glass-card" style="padding:24px;">
                    <div class="sol-card-copy">
                        <span class="sol-pill-badge">
                            <span class="sol-badge-icon purple">@include('frontend.partials.icon', ['name' => 'ai'])</span>
                            <span>What We Scope on Your Call</span>
                        </span>
                        <h3 style="margin-top:8px;">Structured 3-Part Discovery</h3>
                        <div class="inner-flow-widget-list">
                            <div class="inner-flow-pill">
                                <div class="inner-flow-pill-left">
                                    <span class="icon-squircle-3d tone-blue">@include('frontend.partials.icon', ['name' => 'sitemap'])</span>
                                    <div><strong>Compensation &amp; Ledger Flow</strong><small>Binary, Matrix, Unilevel, TDS &amp; payout rules</small></div>
                                </div>
                                <span class="inner-tag-pill">Plan</span>
                            </div>
                            <div class="inner-flow-pill">
                                <div class="inner-flow-pill-left">
                                    <span class="icon-squircle-3d tone-purple">@include('frontend.partials.icon', ['name' => 'bot'])</span>
                                    <div><strong>AI Modules &amp; Mobile Apps</strong><small>6 AI assistants + iOS &amp; Android apps</small></div>
                                </div>
                                <span class="inner-tag-pill">AI + App</span>
                            </div>
                            <div class="inner-flow-pill">
                                <div class="inner-flow-pill-left">
                                    <span class="icon-squircle-3d tone-blue">@include('frontend.partials.icon', ['name' => 'shield'])</span>
                                    <div><strong>Zero Credentials Needed</strong><small>Start purely from your rules &amp; launch goals</small></div>
                                </div>
                                <span class="inner-tag-pill">Safe</span>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- Card 3: Instant WhatsApp Fast-Track Widget -->
                <article class="sol-glass-card sol-card-left" style="min-height:auto;padding:20px 22px;">
                    <div class="sol-card-copy">
                        <span class="sol-pill-badge">
                            <span class="status-dot"></span>
                            <span>Instant Chat Support</span>
                        </span>
                        <h3>Need Faster Pricing on WhatsApp?</h3>
                        <p>Send your MLM plan name or existing system details and get a direct specialist reply.</p>
                        <a href="https://wa.me/+919058521613" target="_blank" rel="noopener noreferrer" class="sol-cta-pill">
                            <span>Open WhatsApp Desk</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                    <div class="sol-card-art" style="max-width:116px;">
                        <img src="{{ asset('frontendassets/images/hero/tile-handshake.webp') }}" alt="" width="110" height="112" loading="lazy">
                    </div>
                </article>
            </aside>
        </div>
    </section>

    @include('frontend.partials.cta')
@endsection
