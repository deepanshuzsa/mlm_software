@extends('frontend.campaigns.layout')

@section('title', 'New Year Special Offer — FLAT 20% OFF AI-Powered MLM Software | ' . $profile['name'])
@section('description', 'Get Instant 20% Discount on AI-Powered MLM Software this New Year. Claim your offer now with '
    . $profile['name'] . '.')

    @push('styles')
        <style>
            :root {
                --dr-ink: #090d16;
                --dr-body: #1e293b;
                --dr-red: #dc2626;
                --dr-red-dark: #b91c1c;
                --dr-yellow: #facc15;
                --dr-gold: #f59e0b;
                --dr-green: #16a34a;
                --dr-border: #e2e8f0;
            }

            html {
                scroll-behavior: smooth;
            }

            .dr-page {
                background: #ffffff;
                color: var(--dr-ink);
                padding-bottom: 84px;
                overflow-x: hidden;
            }

            .dr-wrap {
                width: 100%;
                max-width: 1160px;
                margin: 0 auto;
                padding: 0 18px;
            }

            /* 1. Top Giant Alert Strip */
            .dr-top-alert {
                background: #dc2626;
                color: #ffffff;
                text-align: center;
                padding: 11px 16px;
                font-size: clamp(0.86rem, 1.5vw, 1.02rem);
                font-weight: 800;
                letter-spacing: 0.02em;
                text-transform: uppercase;
            }

            .dr-top-alert mark {
                background: #facc15;
                color: #090d16;
                padding: 2px 9px;
                border-radius: 6px;
                margin: 0 4px;
                font-weight: 900;
            }

            /* 2. HERO SECTION (No Header, Centered Giant Direct Typography) */
            .dr-hero {
                background:
                    radial-gradient(circle at 15% 10%, rgba(250, 204, 21, 0.22), transparent 36%),
                    radial-gradient(circle at 85% 12%, rgba(220, 38, 38, 0.08), transparent 34%),
                    #fffef9;
                border-bottom: 2px solid #f1f5f9;
                padding: 36px 0 54px;
                text-align: center;
            }

            .dr-hero-center {
                max-width: 920px;
                margin: 0 auto;
            }

            .dr-hero-brand-row {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                flex-wrap: wrap;
                gap: 12px;
                margin-bottom: 20px;
            }

            .dr-hero-logo {
                height: 96px;
                width: auto;
                object-fit: contain;
            }

            .dr-hero-top-pill {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                background: #090d16;
                color: #facc15;
                border-radius: 10px;
                padding: 8px 18px;
                font-size: clamp(0.82rem, 1.3vw, 0.96rem);
                font-weight: 800;
                letter-spacing: 0.03em;
                text-transform: uppercase;
                margin-bottom: 18px;
            }

            .dr-h1 {
                margin: 0;
                font-size: clamp(1.65rem, 3.1vw, 2.5rem);
                line-height: 1.15;
                font-weight: 900;
                letter-spacing: -0.025em;
                color: var(--dr-ink);
                text-transform: uppercase;
            }

            .dr-highlight-yellow {
                display: inline-block;
                background: #facc15;
                color: #090d16;
                padding: 2px 12px;
                border-radius: 10px;
                margin: 3px 0;
            }

            .dr-highlight-red {
                display: inline-block;
                background: #dc2626;
                color: #ffffff;
                padding: 2px 14px;
                border-radius: 10px;
                margin: 3px 0;
            }

            .dr-hero-lead {
                margin: 18px auto 0;
                max-width: 780px;
                font-size: clamp(1.08rem, 1.9vw, 1.32rem);
                line-height: 1.5;
                font-weight: 700;
                color: var(--dr-body);
            }

            /* Giant Direct Value Checklist */
            .dr-hero-checks {
                margin: 26px auto 0;
                max-width: 820px;
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
                text-align: left;
            }

            .dr-check-pill {
                display: flex;
                align-items: center;
                gap: 10px;
                background: #ffffff;
                border: 2px solid #e2e8f0;
                border-radius: 14px;
                padding: 13px 14px;
                font-size: 0.96rem;
                font-weight: 800;
                color: var(--dr-ink);
                box-shadow: 0 6px 18px rgba(15, 23, 42, 0.04);
            }

            .dr-check-icon {
                flex-shrink: 0;
                width: 28px;
                height: 28px;
                border-radius: 999px;
                background: #dcfce7;
                color: #15803d;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 0.95rem;
                font-weight: 900;
            }

            /* Big Offer Highlight Bar */
            .dr-price-slash-box {
                margin: 24px auto 0;
                max-width: 820px;
                background: linear-gradient(135deg, #fffdf4 0%, #fffbeb 100%);
                border: 2.5px solid #f59e0b;
                border-radius: 20px;
                padding: 18px 22px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 18px;
                text-align: left;
                box-shadow: 0 14px 32px rgba(245, 158, 11, 0.14);
            }

            .dr-price-copy {
                flex: 1;
                min-width: 0;
            }

            .dr-big-20 {
                flex-shrink: 0;
                white-space: nowrap;
                background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
                color: #fef08a;
                border: 2px solid #facc15;
                border-radius: 14px;
                padding: 13px 22px;
                font-size: clamp(1.65rem, 2.8vw, 2.35rem);
                font-weight: 900;
                line-height: 1;
                letter-spacing: -0.02em;
                box-shadow: 0 10px 24px rgba(220, 38, 38, 0.24);
            }

            .dr-hero-cta-row {
                margin-top: 26px;
                display: flex;
                justify-content: center;
                flex-wrap: wrap;
                gap: 12px;
            }

            .dr-cta-main {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
                background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
                color: #ffffff;
                border: none;
                border-radius: 14px;
                padding: 17px 28px;
                font-size: clamp(1rem, 1.5vw, 1.12rem);
                font-weight: 900;
                text-transform: uppercase;
                letter-spacing: 0.02em;
                box-shadow: 0 14px 30px rgba(220, 38, 38, 0.28);
                transition: transform 150ms ease;
            }

            .dr-cta-main:hover {
                transform: translateY(-2px);
            }

            .dr-cta-wa {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                background: #ffffff;
                border: 2px solid #0f172a;
                color: #0f172a;
                border-radius: 14px;
                padding: 16px 22px;
                font-size: 1rem;
                font-weight: 800;
            }

            .dr-contact-card {
                max-width: 820px;
                margin: 26px auto 0;
                background: #ffffff;
                border: 2px solid #e2e8f0;
                border-radius: 22px;
                padding: 26px 24px;
                box-shadow: 0 14px 34px rgba(15, 23, 42, 0.05);
            }

            .dr-contact-top {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                flex-wrap: wrap;
                padding-bottom: 18px;
                border-bottom: 1px solid #e2e8f0;
            }

            .dr-contact-person {
                display: flex;
                align-items: center;
                gap: 14px;
            }

            .dr-contact-avatar {
                width: 54px;
                height: 54px;
                border-radius: 16px;
                background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
                color: #fef08a;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 1.2rem;
                font-weight: 900;
                overflow: hidden;
                flex-shrink: 0;
            }

            .dr-contact-methods {
                margin-top: 18px;
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 12px;
            }

            .dr-contact-tile {
                display: flex;
                align-items: center;
                gap: 11px;
                background: #f8fafc;
                border: 1.5px solid #e2e8f0;
                border-radius: 14px;
                padding: 13px 14px;
                transition: border-color 150ms ease, background 150ms ease;
            }

            .dr-contact-tile:hover {
                border-color: #dc2626;
                background: #fef2f2;
            }

            .dr-contact-icon {
                width: 38px;
                height: 38px;
                border-radius: 10px;
                background: #fef2f2;
                color: #dc2626;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            }

            .dr-bottom-form-wrap {
                max-width: 580px;
                margin: 28px auto 0;
            }

            /* Section Defaults */
            .dr-sec {
                padding: 52px 0;
            }

            .dr-sec--cream {
                background: #fffdf5;
                border-top: 2px solid #fef08a;
                border-bottom: 2px solid #fef08a;
            }

            .dr-sec--soft {
                background: #f8fafc;
                border-top: 1px solid #e2e8f0;
                border-bottom: 1px solid #e2e8f0;
            }

            .dr-sec-title {
                margin: 0;
                text-align: center;
                font-size: clamp(1.75rem, 3.6vw, 2.75rem);
                line-height: 1.12;
                font-weight: 900;
                letter-spacing: -0.025em;
                color: var(--dr-ink);
                text-transform: uppercase;
            }

            .dr-sec-sub {
                margin: 12px auto 0;
                text-align: center;
                max-width: 760px;
                font-size: clamp(1rem, 1.5vw, 1.16rem);
                font-weight: 700;
                color: #334155;
                line-height: 1.55;
            }

            /* 3. Big 3 Impact Numbers */
            .dr-grid-3 {
                margin-top: 30px;
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 18px;
            }

            .dr-stat-card {
                background: #ffffff;
                border: 2px solid #e2e8f0;
                border-radius: 20px;
                padding: 26px 22px;
                text-align: center;
                box-shadow: 0 10px 26px rgba(15, 23, 42, 0.04);
            }

            .dr-stat-big {
                font-size: clamp(2.1rem, 4vw, 3.1rem);
                line-height: 1;
                font-weight: 900;
                color: #dc2626;
            }

            .dr-stat-title {
                margin: 10px 0 6px;
                font-size: 1.18rem;
                font-weight: 900;
                color: var(--dr-ink);
                text-transform: uppercase;
            }

            .dr-stat-desc {
                margin: 0;
                font-size: 0.96rem;
                font-weight: 600;
                color: #475569;
                line-height: 1.5;
            }

            /* 4. Giant Feature Check Grid ("What You Get") */
            .dr-grid-2 {
                margin-top: 30px;
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 16px;
            }

            .dr-big-feature {
                display: flex;
                align-items: flex-start;
                gap: 14px;
                background: #ffffff;
                border: 2px solid #e2e8f0;
                border-radius: 18px;
                padding: 22px 20px;
                box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
            }

            .dr-big-feature:hover {
                border-color: #f59e0b;
            }

            .dr-big-tick {
                flex-shrink: 0;
                width: 38px;
                height: 38px;
                border-radius: 10px;
                background: #facc15;
                color: #090d16;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 1.25rem;
                font-weight: 900;
            }

            .dr-big-feature h3 {
                margin: 0 0 6px;
                font-size: clamp(1.08rem, 1.8vw, 1.26rem);
                font-weight: 900;
                color: var(--dr-ink);
                text-transform: uppercase;
            }

            .dr-big-feature p {
                margin: 0;
                font-size: 0.98rem;
                font-weight: 600;
                color: #334155;
                line-height: 1.5;
            }

            /* 5. Countdown + Free Bonuses Box */
            .dr-bonus-box {
                background: #ffffff;
                border: 3px solid #dc2626;
                border-radius: 24px;
                padding: 32px 26px;
                box-shadow: 0 20px 48px rgba(220, 38, 38, 0.10);
            }

            .dr-countdown {
                display: flex;
                justify-content: center;
                gap: 12px;
                flex-wrap: wrap;
                margin: 22px 0 26px;
            }

            .dr-cd-item {
                min-width: 86px;
                background: #090d16;
                color: #ffffff;
                border-radius: 14px;
                padding: 13px 12px;
                text-align: center;
            }

            .dr-cd-item strong {
                display: block;
                font-size: 1.9rem;
                line-height: 1;
                font-weight: 900;
                color: #facc15;
            }

            .dr-cd-item span {
                display: block;
                margin-top: 4px;
                font-size: 0.72rem;
                font-weight: 800;
                letter-spacing: 0.06em;
                color: #cbd5e1;
                text-transform: uppercase;
            }

            .dr-bonus-card {
                background: #fffbeb;
                border: 2px solid #fcd34d;
                border-radius: 16px;
                padding: 20px 18px;
            }

            .dr-free-tag {
                display: inline-block;
                background: #16a34a;
                color: #ffffff;
                border-radius: 6px;
                padding: 3px 9px;
                font-size: 0.76rem;
                font-weight: 900;
                margin-bottom: 8px;
                text-transform: uppercase;
            }

            .dr-bonus-card h3 {
                margin: 0 0 6px;
                font-size: 1.12rem;
                font-weight: 900;
                color: var(--dr-ink);
            }

            .dr-bonus-card p {
                margin: 0;
                font-size: 0.94rem;
                font-weight: 600;
                color: #334155;
                line-height: 1.5;
            }

            /* 6. Who Is This For (4 Bold Cards) */
            .dr-grid-4 {
                margin-top: 28px;
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 16px;
            }

            .dr-who-card {
                background: #ffffff;
                border: 2px solid #e2e8f0;
                border-radius: 18px;
                padding: 22px 18px;
            }

            .dr-who-num {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 34px;
                height: 34px;
                border-radius: 8px;
                background: #dc2626;
                color: #ffffff;
                font-size: 1rem;
                font-weight: 900;
                margin-bottom: 12px;
            }

            .dr-who-card h3 {
                margin: 0 0 7px;
                font-size: 1.06rem;
                font-weight: 900;
                color: var(--dr-ink);
                text-transform: uppercase;
            }

            .dr-who-card p {
                margin: 0;
                font-size: 0.93rem;
                font-weight: 600;
                color: #475569;
                line-height: 1.5;
            }

            /* 7. Bold Reviews */
            .dr-review-card {
                background: #ffffff;
                border: 2px solid #e2e8f0;
                border-radius: 18px;
                padding: 22px 20px;
            }

            .dr-stars {
                color: #f59e0b;
                font-size: 1.2rem;
                letter-spacing: 2px;
                margin-bottom: 10px;
            }

            .dr-review-card p {
                margin: 0;
                font-size: 1rem;
                font-weight: 700;
                color: var(--dr-ink);
                line-height: 1.55;
            }

            /* 8. FAQ Accordion (Giant Readable Q&A) */
            .dr-faq-list {
                max-width: 860px;
                margin: 28px auto 0;
                display: flex;
                flex-direction: column;
                gap: 12px;
            }

            .dr-faq-item {
                background: #ffffff;
                border: 2px solid #e2e8f0;
                border-radius: 16px;
                overflow: hidden;
            }

            .dr-faq-btn {
                width: 100%;
                background: transparent;
                border: none;
                padding: 18px 20px;
                text-align: left;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                font-size: 1.04rem;
                font-weight: 800;
                color: var(--dr-ink);
            }

            .dr-faq-ans {
                display: none;
                padding: 0 20px 18px;
                font-size: 0.97rem;
                font-weight: 600;
                color: #334155;
                line-height: 1.6;
            }

            .dr-faq-item.is-open .dr-faq-ans {
                display: block;
            }

            .dr-faq-item.is-open {
                border-color: #f59e0b;
            }

            /* Sticky Bottom Bar CTA (Direct-Response Style) */
            .dr-sticky-bar {
                position: fixed;
                left: 0;
                right: 0;
                bottom: 0;
                z-index: 60;
                background: #ffffff;
                border-top: 2px solid #facc15;
                box-shadow: 0 -10px 30px rgba(15, 23, 42, 0.12);
                padding: 10px 18px;
            }

            .dr-sticky-inner {
                max-width: 1160px;
                margin: 0 auto;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 14px;
                flex-wrap: wrap;
            }

            .dr-sticky-btn {
                background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
                color: #ffffff;
                border-radius: 12px;
                padding: 12px 24px;
                font-size: 0.96rem;
                font-weight: 900;
                text-transform: uppercase;
                box-shadow: 0 8px 20px rgba(220, 38, 38, 0.25);
            }

            @media (max-width: 980px) {
                .dr-grid-4 {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }

                .dr-grid-3,
                .dr-contact-methods {
                    grid-template-columns: 1fr;
                }
            }

            @media (max-width: 640px) {
                .dr-price-slash-box {
                    flex-direction: column;
                    text-align: center;
                    padding: 18px;
                }

                .dr-big-20 {
                    width: 100%;
                    text-align: center;
                }

                .dr-hero-checks,
                .dr-grid-2,
                .dr-grid-4 {
                    grid-template-columns: 1fr;
                }

                .dr-sticky-text-sub {
                    display: none;
                }

                .dr-sticky-btn {
                    width: 100%;
                    text-align: center;
                }

                .dr-page {
                    padding-bottom: 118px;
                }
            }
        </style>
    @endpush

@section('content')
    <div class="dr-page">
        {{-- 1. TOP URGENCY ALERT BAR (No Header Below It) --}}
        <div class="dr-top-alert">
            NEW YEAR SPECIAL CAMPAIGN: CLAIM <mark>FLAT 20% INSTANT DISCOUNT</mark> ON MLM SOFTWARE &mdash; OFFER VALID TILL
            15TH JAN 2027
        </div>

        {{-- 2. HERO SECTION: CENTERED GIANT DIRECT HEADLINES (NO HEADER, NO HERO FORM) --}}
        <section class="dr-hero">
            <div class="dr-wrap">
                <div class="dr-hero-center">
                    <div class="dr-hero-brand-row">
                        <img src="{{ asset('logo/logo.png') }}" alt="{{ config('app.name', 'MLM Software') }}"
                            class="dr-hero-logo">
                        {{-- <span style="background: #fef9c3; border: 2px solid #facc15; color: #090d16; border-radius: 999px; padding: 6px 14px; font-size: 0.84rem; font-weight: 800;">
                        &#10003; Verified Partner: {{ $profile['name'] }} ({{ $profile['member_code'] }})
                    </span> --}}
                    </div>

                    <div>
                        <div class="dr-hero-top-pill">
                            <span>&#9733; NEW YEAR SPECIAL OFFER &bull; LIMITED TIME CAMPAIGN</span>
                        </div>
                    </div>

                    <h1 class="dr-h1">
                        START YOUR BUSINESS WITH
                        <span class="dr-highlight-yellow">AI-POWERED MLM SOFTWARE</span>
                        &amp; GET
                        <span class="dr-highlight-red">20% INSTANT DISCOUNT</span>
                    </h1>

                    <p class="dr-hero-lead">
                        Launch a <strong>Fast, Secure &amp; Scalable MLM Platform</strong> with Automated Commissions,
                        Smart Wallets, Mobile Apps &amp; AI Automation &mdash; Book Before <strong>15th Jan 2027</strong>
                        to Save Straight <strong>20%</strong> On Your Entire Project!
                    </p>

                    <div class="dr-hero-checks">
                        <div class="dr-check-pill">
                            <span class="dr-check-icon">&#10003;</span>
                            <span>Flat 20% Instant Project Discount</span>
                        </div>
                        <div class="dr-check-pill">
                            <span class="dr-check-icon">&#10003;</span>
                            <span>Binary, Matrix, Unilevel &amp; Custom Plans</span>
                        </div>
                        <div class="dr-check-pill">
                            <span class="dr-check-icon">&#10003;</span>
                            <span>Web Portal + Android / iOS App Ready</span>
                        </div>
                        <div class="dr-check-pill">
                            <span class="dr-check-icon">&#10003;</span>
                            <span>Live Demo &amp; Quote In 5&ndash;10 Minutes</span>
                        </div>
                    </div>

                    <div class="dr-price-slash-box">
                        <div class="dr-price-copy">
                            <div
                                style="font-size: 0.84rem; font-weight: 800; color: #92400e; text-transform: uppercase; letter-spacing: 0.03em;">
                                NEW YEAR CAMPAIGN DEAL &bull; CODE: NY2027
                            </div>
                            <div
                                style="font-size: clamp(1.04rem, 1.8vw, 1.24rem); font-weight: 900; color: #090d16; margin-top: 4px; line-height: 1.35;">
                                Regular Quote <s style="color: #64748b;">100% Cost</s> &rarr; Pay <span
                                    style="color: #16a34a;">20% LESS Instantly</span>
                            </div>
                        </div>
                        <div class="dr-big-20">20% OFF</div>
                    </div>

                    <div class="dr-hero-cta-row">
                        <a href="#lead-form-card" class="dr-cta-main">
                            CLAIM MY 20% DISCOUNT NOW &darr;
                        </a>
                        <a href="{{ $profile['whatsapp_url'] ?? 'https://wa.me/919058521613' }}" target="_blank" rel="noopener noreferrer" class="dr-cta-wa">
                            WhatsApp Us Directly
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- 3. WHY UPGRADE NOW? (GIANT STAT NUMBERS) --}}
        <section class="dr-sec">
            <div class="dr-wrap">
                <h2 class="dr-sec-title">
                    WHY BUSINESSES ARE LAUNCHING IN <span class="dr-highlight-yellow">NEW YEAR 2027</span>
                </h2>
                <p class="dr-sec-sub">
                    Manual sheets and slow legacy scripts break trust. Modern distributors join brands with instant wallets,
                    transparent trees &amp; clean mobile apps.
                </p>

                <div class="dr-grid-3">
                    <div class="dr-stat-card">
                        <div class="dr-stat-big">20% SAVED</div>
                        <h3 class="dr-stat-title">Instant Project Discount</h3>
                        <p class="dr-stat-desc">Save 20% immediately on development, setup &amp; customization during the
                            New Year campaign.</p>
                    </div>

                    <div class="dr-stat-card">
                        <div class="dr-stat-big">100% AUTO</div>
                        <h3 class="dr-stat-title">Zero Manual Payout Errors</h3>
                        <p class="dr-stat-desc">Automated Binary, Matrix, Unilevel, Level Income, Rewards &amp; Section 194H
                            TDS calculations.</p>
                    </div>

                    <div class="dr-stat-card">
                        <div class="dr-stat-big">5&ndash;10 MIN</div>
                        <h3 class="dr-stat-title">Super-Fast Live Walkthrough</h3>
                        <p class="dr-stat-desc">Submit the form and get an instant specialist callback with a live software
                            demo.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- 4. EVERYTHING YOU GET INSIDE (GIANT CHECKMARK BLOCKS) --}}
        <section class="dr-sec dr-sec--soft">
            <div class="dr-wrap">
                <h2 class="dr-sec-title">
                    WHAT YOU GET WITH OUR <span class="dr-highlight-red">MLM SOFTWARE</span>
                </h2>
                <p class="dr-sec-sub">
                    Everything built to launch, automate &amp; scale your network without hiring a large tech team:
                </p>

                <div class="dr-grid-2">
                    <div class="dr-big-feature">
                        <span class="dr-big-tick">&#10003;</span>
                        <div>
                            <h3>Binary, Matrix &amp; Unilevel Plans</h3>
                            <p>Custom pair matching, spillover logic, capping, level overrides &amp; rank rewards configured
                                to your exact plan.</p>
                        </div>
                    </div>

                    <div class="dr-big-feature">
                        <span class="dr-big-tick">&#10003;</span>
                        <div>
                            <h3>Automated Wallets, KYC &amp; Payouts</h3>
                            <p>Multi-wallet ledgers, PAN/Aadhaar verification, bank/UPI withdrawals &amp; instant TDS
                                deduction reports.</p>
                        </div>
                    </div>

                    <div class="dr-big-feature">
                        <span class="dr-big-tick">&#10003;</span>
                        <div>
                            <h3>Live Interactive Genealogy Tree</h3>
                            <p>Visual sponsor &amp; binary tree explorer so every distributor sees team depth, BV/PV &amp;
                                downline growth clearly.</p>
                        </div>
                    </div>

                    <div class="dr-big-feature">
                        <span class="dr-big-tick">&#10003;</span>
                        <div>
                            <h3>Android &amp; iOS Mobile Apps</h3>
                            <p>Fast Flutter distributor apps connected live to your website APIs, notifications &amp;
                                referral sharing tools.</p>
                        </div>
                    </div>

                    <div class="dr-big-feature">
                        <span class="dr-big-tick">&#10003;</span>
                        <div>
                            <h3>AI Tools &amp; Smart Campaign CRM</h3>
                            <p>AI analytics, personalized partner links, QR code invites &amp; automated lead collection in
                                your database.</p>
                        </div>
                    </div>

                    <div class="dr-big-feature">
                        <span class="dr-big-tick">&#10003;</span>
                        <div>
                            <h3>E-Commerce, Stockist &amp; GST Billing</h3>
                            <p>Built-in product catalog, BV/PV shopping cart, invoice generation &amp; franchise inventory
                                management.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 5. COUNTDOWN + FREE NEW YEAR BONUSES --}}
        <section class="dr-sec dr-sec--cream">
            <div class="dr-wrap">
                <div class="dr-bonus-box">
                    <h2 class="dr-sec-title">
                        ENQUIRE BEFORE <span class="dr-highlight-yellow">15TH JAN 2027</span> &amp; UNLOCK THESE BONUSES
                    </h2>
                    <p class="dr-sec-sub">
                        Along with your <strong>20% Instant Project Discount</strong>, early New Year enquiries receive
                        these extras at zero extra cost:
                    </p>

                    <div class="dr-countdown" id="dr-countdown">
                        <div class="dr-cd-item">
                            <strong id="cd-days">--</strong>
                            <span>Days</span>
                        </div>
                        <div class="dr-cd-item">
                            <strong id="cd-hours">--</strong>
                            <span>Hours</span>
                        </div>
                        <div class="dr-cd-item">
                            <strong id="cd-mins">--</strong>
                            <span>Minutes</span>
                        </div>
                        <div class="dr-cd-item">
                            <strong id="cd-secs">--</strong>
                            <span>Seconds</span>
                        </div>
                    </div>

                    <div class="dr-grid-3" style="margin-top: 0;">
                        <div class="dr-bonus-card">
                            <span class="dr-free-tag">BONUS #1 &bull; FREE</span>
                            <h3>Custom Brand Logo &amp; UI Setup</h3>
                            <p>Full color branding, custom domain configuration &amp; clean responsive layout ready for
                                launch.</p>
                        </div>

                        <div class="dr-bonus-card">
                            <span class="dr-free-tag">BONUS #2 &bull; FREE</span>
                            <h3>Partner Campaign &amp; QR Link Pages</h3>
                            <p>Dedicated personalized referral links &amp; lead capture forms so partners convert prospects
                                faster.</p>
                        </div>

                        <div class="dr-bonus-card">
                            <span class="dr-free-tag">BONUS #3 &bull; FREE</span>
                            <h3>Live Admin &amp; Plan Training</h3>
                            <p>Complete walkthrough for your management team on closings, payouts, KYC approval &amp;
                                reports.</p>
                        </div>
                    </div>

                    <div style="text-align: center; margin-top: 28px;">
                        <a href="#lead-form-card" class="dr-cta-main">
                            LOCK MY 20% OFF + FREE BONUSES NOW &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- 6. WHO IS THIS OFFER FOR? --}}
        <section class="dr-sec">
            <div class="dr-wrap">
                <h2 class="dr-sec-title">IS THIS OFFER FOR YOU?</h2>
                <p class="dr-sec-sub">
                    Yes &mdash; if you fit ANY of the 4 categories below, you qualify for the Flat 20% New Year Discount:
                </p>

                <div class="dr-grid-4">
                    <div class="dr-who-card">
                        <span class="dr-who-num">1</span>
                        <h3>New MLM Startups</h3>
                        <p>Launching a brand-new Binary, Matrix, or Unilevel business and want rock-solid software from Day
                            1.</p>
                    </div>

                    <div class="dr-who-card">
                        <span class="dr-who-num">2</span>
                        <h3>Product &amp; E-Com Brands</h3>
                        <p>Adding repurchase income, BV/PV points &amp; distributor rewards to sell physical or digital
                            products.</p>
                    </div>

                    <div class="dr-who-card">
                        <span class="dr-who-num">3</span>
                        <h3>Upgrading Old Portals</h3>
                        <p>Replacing slow, outdated PHP scripts with a fast modern UI, wallet system &amp; Flutter mobile
                            app.</p>
                    </div>

                    <div class="dr-who-card">
                        <span class="dr-who-num">4</span>
                        <h3>Scaling Enterprises</h3>
                        <p>Need AI modules, high-volume payout stability, multi-admin controls &amp; dedicated tech support.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- 7. SOCIAL PROOF & RATINGS --}}
        <section class="dr-sec dr-sec--soft">
            <div class="dr-wrap">
                <h2 class="dr-sec-title">
                    RATED <span class="dr-highlight-yellow">4.9 / 5 STARS</span> BY GROWING NETWORK FOUNDERS
                </h2>
                <p class="dr-sec-sub">
                    Real feedback from teams running their daily operations, payouts &amp; mobile apps on our platform:
                </p>

                <div class="dr-grid-3">
                    <div class="dr-review-card">
                        <div class="dr-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                        <p>&ldquo;Zero payout mistakes since launch! Our Binary + Level Income closing runs automatically in
                            seconds.&rdquo;</p>
                        <div style="margin-top: 14px; font-size: 0.9rem; font-weight: 800; color: #dc2626;">
                            Rajesh Verma &mdash; Wellness Direct
                        </div>
                    </div>

                    <div class="dr-review-card">
                        <div class="dr-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                        <p>&ldquo;Clean user portal and QR referral links doubled how fast our leaders onboard new
                            distributors.&rdquo;</p>
                        <div style="margin-top: 14px; font-size: 0.9rem; font-weight: 800; color: #dc2626;">
                            Ankita Sharma &mdash; AgroCare Network
                        </div>
                    </div>

                    <div class="dr-review-card">
                        <div class="dr-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                        <p>&ldquo;KYC, TDS statements, and Android app sync worked right out of the box. Support team is
                            super responsive.&rdquo;</p>
                        <div style="margin-top: 14px; font-size: 0.9rem; font-weight: 800; color: #dc2626;">
                            Vikram Singh &mdash; Vyapar Ventures
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 8. FAQ SECTION --}}
        <section class="dr-sec">
            <div class="dr-wrap">
                <h2 class="dr-sec-title">FREQUENTLY ASKED QUESTIONS</h2>
                <p class="dr-sec-sub">Clear answers before you submit your enquiry:</p>

                <div class="dr-faq-list">
                    <div class="dr-faq-item is-open">
                        <button type="button" class="dr-faq-btn">
                            <span>How do I claim the Flat 20% New Year Discount?</span>
                            <span>+</span>
                        </button>
                        <div class="dr-faq-ans">
                            Simply fill out the <strong>Get Your 20% Offer Now</strong> form at the bottom of this page with
                            your name, mobile, email &amp; business plan requirement. Your 20% campaign discount is
                            automatically tagged via partner <strong>{{ $profile['name'] }}
                                ({{ $profile['member_code'] }})</strong>.
                        </div>
                    </div>

                    <div class="dr-faq-item">
                        <button type="button" class="dr-faq-btn">
                            <span>How quickly will your team contact me after submitting the form?</span>
                            <span>+</span>
                        </button>
                        <div class="dr-faq-ans">
                            Our product specialist contacts all interested campaign leads within <strong>5&ndash;10
                                minutes</strong> during business hours to share a live software demo and exact discounted
                            pricing.
                        </div>
                    </div>

                    <div class="dr-faq-item">
                        <button type="button" class="dr-faq-btn">
                            <span>Can the MLM plan percentages &amp; payout rules be customized for my company?</span>
                            <span>+</span>
                        </button>
                        <div class="dr-faq-ans">
                            Yes, 100%! Whether you run Binary, Matrix, Unilevel, Generation, Repurchase, Direct + Level
                            Income, or custom Rewards, we configure every percentage, wallet &amp; TDS rule to match your
                            plan.
                        </div>
                    </div>

                    <div class="dr-faq-item">
                        <button type="button" class="dr-faq-btn">
                            <span>Till when is this 20% New Year Offer valid?</span>
                            <span>+</span>
                        </button>
                        <div class="dr-faq-ans">
                            This limited-time New Year campaign offer is valid till <strong>15th January 2027</strong>.
                            Submitting your enquiry now locks in your eligibility before the offer closes.
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 9. BOTTOM CONVERSION SECTION: EMBEDDED FORM AT THE BOTTOM --}}
        <section id="claim-offer" class="dr-sec dr-sec--cream">
            <div class="dr-wrap">
                <h2 class="dr-sec-title">
                    CLAIM YOUR <span class="dr-highlight-red">20% NEW YEAR DISCOUNT</span> NOW
                </h2>
                <p class="dr-sec-sub">
                    Fill your details in the form below. Referred by <strong>{{ $profile['name'] }}
                        ({{ $profile['member_code'] }})</strong> &mdash; our specialist will contact you within 5&ndash;10
                    minutes.
                </p>

                <div class="dr-bottom-form-wrap">
                    @include('frontend.campaigns.partials.lead-form', [
                        'leadTheme' => 'festive',
                        'showLeadLogo' => true,
                        'leadBadge' => 'LIMITED TIME • VALID TILL 15TH JAN 2027',
                        'leadTitle' => 'GET YOUR 20% OFFER NOW',
                        'leadSubtitle' =>
                            'Enter your details below. Our software specialist will call you within 5–10 minutes with a custom demo & 20% discounted quote.',
                        'leadRequirementPlaceholder' =>
                            'Enter Your Business Type / MLM Plan (e.g. Binary, Matrix, Unilevel, E-Commerce, Mobile App...)',
                        'leadSubmitLabel' => 'CLAIM 20% DISCOUNT & SUBMIT ENQUIRY',
                    ])
                </div>
            </div>
        </section>

        {{-- 10. DEDICATED CONTACT US SECTION (Staff Details + Direct Call / Email / Copy Link) --}}
        <section id="contact-us" class="dr-sec">
            <div class="dr-wrap">
                <h2 class="dr-sec-title">
                    NEED HELP? <span class="dr-highlight-yellow">CONTACT US</span> DIRECTLY
                </h2>
                <p class="dr-sec-sub">
                    Have questions about your 20% New Year Discount or custom MLM plan? Reach out directly to your dedicated
                    campaign representative:
                </p>

                <div class="dr-contact-card">
                    <div class="dr-contact-top">
                        <div class="dr-contact-person">
                            <div class="dr-contact-avatar">
                                @if (!empty($profile['avatar_url']))
                                    <img src="{{ $profile['avatar_url'] }}" alt="{{ $profile['name'] }}"
                                        style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    {{ $profile['initials'] }}
                                @endif
                            </div>
                            <div>
                                <div style="font-size: 1.08rem; font-weight: 900; color: #090d16;">
                                    {{ $profile['name'] }}
                                    <span
                                        style="font-size: 0.82rem; font-weight: 800; color: #dc2626;">({{ $profile['member_code'] }})</span>
                                </div>
                                <div style="font-size: 0.84rem; font-weight: 700; color: #64748b; margin-top: 2px;">
                                    &#64;{{ $profile['username'] }}
                                    @if (!empty($profile['company_name']))
                                        &bull; {{ $profile['company_name'] }}
                                    @else
                                        &bull; Verified Campaign Representative
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- <button
                        type="button"
                        style="background: #facc15; color: #090d16; border: none; border-radius: 10px; padding: 11px 18px; font-size: 0.85rem; font-weight: 900; flex-shrink: 0;"
                        onclick="navigator.clipboard.writeText('{{ $profile['profile_url'] }}'); this.textContent='LINK COPIED!'; setTimeout(() => this.textContent='COPY OFFER LINK', 2000);"
                    >
                        COPY OFFER LINK
                    </button> --}}
                    </div>

                    <div class="dr-contact-methods">
                        <a href="{{ !empty($profile['mobile']) ? 'tel:' . $profile['mobile'] : 'tel:+919058521613' }}"
                            class="dr-contact-tile">
                            <span class="dr-contact-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path
                                        d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                                </svg>
                            </span>
                            <div style="min-width: 0;">
                                <div
                                    style="font-size: 0.72rem; font-weight: 800; color: #64748b; text-transform: uppercase;">
                                    Call Directly</div>
                                <div
                                    style="font-size: 0.94rem; font-weight: 900; color: #090d16; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    {{ $profile['mobile'] ?: '+91 90585 21613' }}
                                </div>
                            </div>
                        </a>

                        <a href="{{ !empty($profile['email']) ? 'mailto:' . $profile['email'] : 'mailto:support@mlmsoftwares.org' }}"
                            class="dr-contact-tile">
                            <span class="dr-contact-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                    <polyline points="22,6 12,13 2,6" />
                                </svg>
                            </span>
                            <div style="min-width: 0;">
                                <div
                                    style="font-size: 0.72rem; font-weight: 800; color: #64748b; text-transform: uppercase;">
                                    Email Us</div>
                                <div
                                    style="font-size: 0.94rem; font-weight: 900; color: #090d16; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    {{ $profile['email'] ?: 'support@mlmsoftwares.org' }}
                                </div>
                            </div>
                        </a>

                        <a href="{{ $profile['whatsapp_url'] ?? 'https://wa.me/919058521613' }}" target="_blank" rel="noopener noreferrer"
                            class="dr-contact-tile">
                            <span class="dr-contact-icon" style="background: #dcfce7; color: #16a34a;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path
                                        d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
                                </svg>
                            </span>
                            <div style="min-width: 0;">
                                <div
                                    style="font-size: 0.72rem; font-weight: 800; color: #64748b; text-transform: uppercase;">
                                    WhatsApp Chat</div>
                                <div style="font-size: 0.94rem; font-weight: 900; color: #16a34a;">Instant Reply</div>
                            </div>
                        </a>
                    </div>
                </div>

                <p style="margin: 22px 0 0; text-align: center; font-size: 0.84rem; font-weight: 700; color: #64748b;">
                    {{ config('app.name', 'MLM Softwares') }} &bull; Official New Year Campaign Portal
                </p>
            </div>
        </section>

        {{-- STICKY BOTTOM CONVERSION BAR --}}
        <div class="dr-sticky-bar">
            <div class="dr-sticky-inner">
                <div>
                    <div style="font-size: 1rem; font-weight: 900; color: #090d16;">
                        FLAT <span style="color: #dc2626;">20% INSTANT DISCOUNT</span> &bull; NEW YEAR OFFER
                    </div>
                    <div class="dr-sticky-text-sub" style="font-size: 0.8rem; font-weight: 700; color: #475569;">
                        Valid till 15th Jan 2027 &bull; Callback in 5&ndash;10 minutes &bull; Free Live Demo
                    </div>
                </div>

                <a href="#lead-form-card" class="dr-sticky-btn">
                    CLAIM 20% DISCOUNT NOW &rarr;
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function() {
            // Countdown timer to 15th Jan 2027
            var target = new Date('2027-01-15T23:59:59+05:30').getTime();
            var daysEl = document.getElementById('cd-days');
            var hoursEl = document.getElementById('cd-hours');
            var minsEl = document.getElementById('cd-mins');
            var secsEl = document.getElementById('cd-secs');

            function pad(n) {
                return n < 10 ? '0' + n : String(n);
            }

            function updateClock() {
                if (!daysEl || !hoursEl || !minsEl || !secsEl) {
                    return;
                }
                var diff = Math.max(0, target - Date.now());
                daysEl.textContent = pad(Math.floor(diff / (1000 * 60 * 60 * 24)));
                hoursEl.textContent = pad(Math.floor((diff / (1000 * 60 * 60)) % 24));
                minsEl.textContent = pad(Math.floor((diff / (1000 * 60)) % 60));
                secsEl.textContent = pad(Math.floor((diff / 1000) % 60));
            }

            updateClock();
            setInterval(updateClock, 1000);

            // Simple FAQ Accordion
            document.querySelectorAll('.dr-faq-btn').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var item = btn.closest('.dr-faq-item');
                    if (item) {
                        item.classList.toggle('is-open');
                    }
                });
            });

            @if (session('lead_success') || $errors->any())
                var formCard = document.getElementById('lead-form-card');
                if (formCard) {
                    formCard.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }
            @endif
        })();
    </script>
@endpush
