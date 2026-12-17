@php
    $aiModules = [
        [
            'key' => 'nav',
            'category' => 'automation',
            'tone' => 'blue',
            'icon' => 'compass',
            'index' => '01',
            'badge' => 'Voice & Text Routing',
            'title' => 'AI Navigation Assistant',
            'desc' => 'Jump directly to dashboards, genealogy trees, and payout reports using natural language.',
            'example' => '"Open my team dashboard and show downline genealogy"',
            'guardrail' => 'Session-Authorized Routes Only',
            'tags' => ['Voice + Text', 'Deep-Links', 'Role-Scoped'],
            'cta' => 'Preview Navigation',
        ],
        [
            'key' => 'form',
            'category' => 'automation',
            'tone' => 'purple',
            'icon' => 'edit',
            'index' => '02',
            'badge' => 'User-Confirmed',
            'title' => 'AI Form Filler',
            'desc' => 'Pre-populate registration, onboarding, and KYC fields while keeping final review with the user.',
            'example' => '"Fill new distributor profile for Rahul Verma, Binary Left"',
            'guardrail' => 'Explicit Confirmation Before Save',
            'tags' => ['Structured Mapping', 'Validation Hints', 'Human Review'],
            'cta' => 'Preview Form Filler',
        ],
        [
            'key' => 'chat',
            'category' => 'conversational',
            'tone' => 'blue',
            'icon' => 'message',
            'index' => '03',
            'badge' => 'Role-Scoped Q&A',
            'title' => 'AI Chat Assistant',
            'desc' => 'Instant answers on wallet balances, team stats, and platform workflows behind auth controls.',
            'example' => '"Show my active referral link and current wallet balance"',
            'guardrail' => 'Cross-Account Ledger Isolated',
            'tags' => ['Wallet Q&A', 'Team Stats', '24/7 Support'],
            'cta' => 'Preview Chat',
        ],
        [
            'key' => 'voice',
            'category' => 'conversational',
            'tone' => 'purple',
            'icon' => 'mic',
            'index' => '04',
            'badge' => 'Hands-Free Speech',
            'title' => 'AI Voice Talk',
            'desc' => 'Conversational voice commands and spoken responses across mobile and desktop browsers.',
            'example' => '"Explain my direct referral bonus and where to track it"',
            'guardrail' => 'Explicit Microphone Permission',
            'tags' => ['Low Latency', 'Spoken Replies', 'Mobile Safe'],
            'cta' => 'Preview Voice Talk',
        ],
        [
            'key' => 'plan',
            'category' => 'plan',
            'tone' => 'blue',
            'icon' => 'sitemap',
            'index' => '05',
            'badge' => 'Configured Logic',
            'title' => 'AI Plan Explainer',
            'desc' => 'Break down Binary, Matrix, Unilevel, and rank qualification rules from your live config.',
            'example' => '"What are the eligibility rules for Gold Rank in our plan?"',
            'guardrail' => 'Configured Plan Parameters Only',
            'tags' => ['Binary + Matrix', 'Rank BV Rules', 'Pair Capping'],
            'cta' => 'Preview Plan Logic',
        ],
        [
            'key' => 'push',
            'category' => 'alerts',
            'tone' => 'purple',
            'icon' => 'bell',
            'index' => '06',
            'badge' => 'Android & Web Push',
            'title' => 'Website Notification System',
            'desc' => 'Deliver grouped payout alerts, rank updates, and announcements directly to opted-in devices.',
            'example' => '"Dispatch weekly payout cycle notice to active distributors"',
            'guardrail' => 'Respects Browser Opt-In Consent',
            'tags' => ['Grouped Tray', 'Rank Segment', '1-Tap Deep Link'],
            'cta' => 'Preview Push Alerts',
        ],
    ];
@endphp

<div class="ai-suite-wrapper" id="aiModulesSection">
    <div class="sol-ref-heading text-center reveal">
        <span class="sol-ref-eyebrow">
            @include('frontend.partials.icon', ['name' => 'puzzle'])
            <span>6 Native AI Modules</span>
        </span>
        <h2 id="aiModulesTitle">Purpose-Built <span class="hero-gradient-text">AI Automation</span> Suite.</h2>
        <p>Filter capabilities or preview live workflows inside the interactive AI console below.</p>
    </div>

    <div class="sol-glass-card inner-bento-media-card reveal" style="margin-bottom:26px;padding:26px 28px;">
        <div class="sol-card-copy">
            <span class="sol-pill-badge">
                <span class="status-dot"></span>
                <span>Role-Scoped Intelligence</span>
            </span>
            <h3>One Neural Core Connected Across Every MLM Surface</h3>
            <p>Each assistant operates strictly inside authenticated role boundaries—navigating screens, pre-filling KYC forms for confirmation, explaining real plan rules, and dispatching grouped mobile alerts.</p>
            <div class="ui-cap-pills">
                <span class="ui-cap-pill"><span class="dot"></span>Zero Data Leaks</span>
                <span class="ui-cap-pill purple"><span class="dot"></span>Real Plan Configs</span>
                <span class="ui-cap-pill"><span class="dot"></span>Web + Mobile Ready</span>
            </div>
        </div>
        <div class="bento-art-soft-card">
            <picture>
                <source srcset="{{ asset('frontendassets/images/sections/mlm-ai-automation-hero.webp') }}" type="image/webp">
                <img src="{{ asset('frontendassets/images/sections/mlm-ai-automation-hero.jpg') }}" alt="3D AI Processor Connected to Analytics Panels" width="1344" height="756" loading="lazy" decoding="async">
            </picture>
        </div>
    </div>

    <div class="mlm-types-filter reveal" role="tablist" aria-label="AI Modules Filter" data-tabs="aiModules">
        <button type="button" class="filter-pill is-active" data-tab="all" role="tab" aria-selected="true">
            All Modules (6)
        </button>
        <button type="button" class="filter-pill" data-tab="automation" role="tab" aria-selected="false">
            Automation
        </button>
        <button type="button" class="filter-pill" data-tab="conversational" role="tab" aria-selected="false">
            Conversational
        </button>
        <button type="button" class="filter-pill" data-tab="plan" role="tab" aria-selected="false">
            Plan Logic
        </button>
        <button type="button" class="filter-pill" data-tab="alerts" role="tab" aria-selected="false">
            Smart Alerts
        </button>
    </div>

    <div class="mlm-types-grid cols-3">
        @foreach ($aiModules as $mod)
            <article id="mod-{{ $mod['key'] }}" class="sol-glass-card mlm-type-card tone-{{ $mod['tone'] }} reveal"
                data-module-card="{{ $mod['key'] }}"
                data-module-category="{{ $mod['category'] }}">
                <div class="mlm-type-top">
                    <span class="icon-squircle-3d tone-{{ $mod['tone'] }}">
                        @include('frontend.partials.icon', ['name' => $mod['icon']])
                    </span>
                    <span class="sol-pill-badge sm">MOD-{{ $mod['index'] }} · {{ $mod['badge'] }}</span>
                </div>

                <div class="mlm-type-body">
                    <h3>{{ $mod['title'] }}</h3>
                    <p>{{ $mod['desc'] }}</p>

                    <div class="ui-prompt-glass" style="margin-top:12px;">
                        <span class="dot" aria-hidden="true"></span>
                        <span>{{ $mod['example'] }}</span>
                    </div>

                    <div class="ui-cap-pills">
                        @foreach ($mod['tags'] as $tag)
                            <span class="ui-cap-pill {{ $loop->even ? 'purple' : '' }}"><span class="dot"></span>{{ $tag }}</span>
                        @endforeach
                    </div>
                </div>

                <div class="mlm-type-foot">
                    <button type="button" class="btn-inline-sim" data-sim-trigger="{{ $mod['key'] }}" style="border-radius:999px;">
                        @include('frontend.partials.icon', ['name' => 'play'])
                        <span>{{ $mod['cta'] }}</span>
                    </button>
                    <a href="#demoModal" class="sol-circle-arrow sm" data-demo-open data-module-target="{{ $mod['title'] }}" aria-label="Request demo for {{ $mod['title'] }}">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                    </a>
                </div>
            </article>
        @endforeach
    </div>

    <!-- Interactive Workflow Simulator (Home Glassmorphism Console) -->
    <div class="sol-glass-card ai-simulation-panel ai-sim--light reveal">
        <div class="sim-toolbar">
            <div class="sim-toolbar-left">
                <span class="sol-pill-badge">
                    <span class="status-dot"></span>
                    <span>Interactive AI Simulator</span>
                </span>
                <h4 style="margin-top:8px;">Live Workflow Preview</h4>
            </div>
            <div class="sim-switcher" role="tablist" aria-label="Simulator preview switcher">
                <button type="button" class="sim-switch-btn is-active" data-sim-trigger="nav">Navigation</button>
                <button type="button" class="sim-switch-btn" data-sim-trigger="form">Form Filler</button>
                <button type="button" class="sim-switch-btn" data-sim-trigger="chat">Chat</button>
                <button type="button" class="sim-switch-btn" data-sim-trigger="plan">Plan Logic</button>
                <button type="button" class="sim-switch-btn" data-sim-trigger="voice">Voice Talk</button>
                <button type="button" class="sim-switch-btn" data-sim-trigger="push">Push Alerts</button>
            </div>
        </div>

        <div class="simulation-body">
            <!-- NAV SIMULATION -->
            <div class="sim-panel is-active" data-sim-panel="nav">
                <div class="sim-terminal">
                    <div class="sim-term-bar">
                        <span class="term-dot dot-red"></span>
                        <span class="term-dot dot-yellow"></span>
                        <span class="term-dot dot-green"></span>
                        <span class="term-title">AI Navigation Assistant &mdash; Member Portal Session</span>
                    </div>
                    <div class="sim-dialog">
                        <div class="sim-msg user">
                            <span class="sim-avatar">USR</span>
                            <div class="sim-bubble">“Open my team dashboard and show downline genealogy”</div>
                        </div>
                        <div class="sim-msg assistant">
                            <span class="sim-avatar ai">AI</span>
                            <div class="sim-bubble">
                                <p>Verified session access. Routing directly to your downline genealogy explorer...</p>
                                <div class="sim-nav-action-card">
                                    <span class="sim-nav-btn">Open Genealogy Explorer &rarr;</span>
                                    <span class="sim-nav-subtext">/member/genealogy-tree · Authorized</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FORM SIMULATION -->
            <div class="sim-panel" data-sim-panel="form" hidden>
                <div class="sim-terminal">
                    <div class="sim-term-bar">
                        <span class="term-dot dot-red"></span>
                        <span class="term-dot dot-yellow"></span>
                        <span class="term-dot dot-green"></span>
                        <span class="term-title">AI Form Filler &mdash; Pre-Fill with Confirmation</span>
                    </div>
                    <div class="sim-dialog">
                        <div class="sim-msg user">
                            <span class="sim-avatar">USR</span>
                            <div class="sim-bubble">“Prepare distributor onboarding for Rahul Verma under Binary Left Leg”</div>
                        </div>
                        <div class="sim-msg assistant">
                            <span class="sim-avatar ai">AI</span>
                            <div class="sim-bubble">
                                <p>Fields mapped. Review values and click Confirm &amp; Save when ready:</p>
                                <div class="sim-fields-preview">
                                    <div class="sim-field-row"><span class="lbl">Full Name</span><span class="val">Rahul Verma</span><span class="field-status">Mapped</span></div>
                                    <div class="sim-field-row"><span class="lbl">Placement Leg</span><span class="val">Binary &middot; Left Node</span><span class="field-status">Mapped</span></div>
                                    <div class="sim-field-row"><span class="lbl">Action</span><span class="val">Awaiting User Confirmation</span><span class="field-status">Safe</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CHAT SIMULATION -->
            <div class="sim-panel" data-sim-panel="chat" hidden>
                <div class="sim-terminal">
                    <div class="sim-term-bar">
                        <span class="term-dot dot-red"></span>
                        <span class="term-dot dot-yellow"></span>
                        <span class="term-dot dot-green"></span>
                        <span class="term-title">AI Chat Assistant &mdash; Role-Scoped Telemetry</span>
                    </div>
                    <div class="sim-dialog">
                        <div class="sim-msg user">
                            <span class="sim-avatar">USR</span>
                            <div class="sim-bubble">“What is my available e-wallet balance and pending payout?”</div>
                        </div>
                        <div class="sim-msg assistant">
                            <span class="sim-avatar ai">AI</span>
                            <div class="sim-bubble">
                                <p>Fetched from your authenticated member ledger:</p>
                                <div class="sim-stats-preview">
                                    <div class="sim-stat-box"><span class="lbl">Available E-Wallet</span><span class="val">$4,820.50</span></div>
                                    <div class="sim-stat-box"><span class="lbl">Next Payout Cycle</span><span class="val">$640.00 (Friday)</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PLAN SIMULATION -->
            <div class="sim-panel" data-sim-panel="plan" hidden>
                <div class="sim-terminal">
                    <div class="sim-term-bar">
                        <span class="term-dot dot-red"></span>
                        <span class="term-dot dot-yellow"></span>
                        <span class="term-dot dot-green"></span>
                        <span class="term-title">AI Plan Explainer &mdash; Configured Compensation Engine</span>
                    </div>
                    <div class="sim-dialog">
                        <div class="sim-msg user">
                            <span class="sim-avatar">USR</span>
                            <div class="sim-bubble">“What are the eligibility conditions for Gold Rank in our configured plan?”</div>
                        </div>
                        <div class="sim-msg assistant">
                            <span class="sim-avatar ai">AI</span>
                            <div class="sim-bubble">
                                <p>Based on your platform's active Hybrid Binary-Unilevel configuration:</p>
                                <ul class="sim-check-list">
                                    <li><strong>Direct Active Sponsors:</strong> Minimum 3 active personally sponsored members.</li>
                                    <li><strong>Weaker Leg Volume:</strong> 10,000 Group BV in the current cycle.</li>
                                    <li><strong>Pair Matching:</strong> 1:1 ratio with configured daily capping applied.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- VOICE SIMULATION -->
            <div class="sim-panel" data-sim-panel="voice" hidden>
                <div class="sim-terminal">
                    <div class="sim-term-bar">
                        <span class="term-dot dot-red"></span>
                        <span class="term-dot dot-yellow"></span>
                        <span class="term-dot dot-green"></span>
                        <span class="term-title">AI Voice Talk &mdash; Hands-Free Speech Session</span>
                    </div>
                    <div class="sim-dialog">
                        <div class="sim-msg user">
                            <span class="sim-avatar voice">@include('frontend.partials.icon', ['name' => 'mic'])</span>
                            <div class="sim-bubble voice-bubble">
                                <div class="voice-wave-anim" aria-hidden="true">
                                    <span></span><span></span><span></span><span></span><span></span>
                                </div>
                                “Explain my direct referral link and where to share it”
                            </div>
                        </div>
                        <div class="sim-msg assistant">
                            <span class="sim-avatar ai">AI</span>
                            <div class="sim-bubble">
                                <p><strong>Spoken Response:</strong> “Your replicated referral link is active under Dashboard Header &rarr; Invite Network. Would you like me to open that panel?”</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PUSH NOTIFICATION SIMULATION -->
            <div class="sim-panel" data-sim-panel="push" hidden>
                <div class="sim-android-shade">
                    <div class="shade-status-bar">
                        <span class="shade-time">10:45 AM</span>
                        <div class="shade-icons">
                            <span>5G</span>
                            <span class="battery-icon">100%</span>
                        </div>
                    </div>

                    <div class="shade-notification-group">
                        <div class="shade-group-header">
                            <div class="shade-site-identity">
                                <span class="site-icon">@include('frontend.partials.icon', ['name' => 'bell'])</span>
                                <strong>MLM Software Portal</strong>
                                <span class="shade-dot">&bull;</span>
                                <span class="shade-time-ago">just now</span>
                            </div>
                            <span class="shade-expand-pill">Grouped (2) &#9662;</span>
                        </div>

                        <div class="shade-notification-item">
                            <h5 class="notif-title">Payout Cycle #402 Dispatched</h5>
                            <p class="notif-body">Weekly withdrawal ledger has been verified and queued to your e-wallet.</p>
                            <span class="notif-action-tag">Open Wallet &rarr;</span>
                        </div>

                        <div class="shade-notification-item nested">
                            <h5 class="notif-title">Rank Milestone Reached</h5>
                            <p class="notif-body">Your weaker leg crossed 10,000 BV. Gold Rank bonus unlocked.</p>
                            <span class="notif-action-tag">View Rank Report &rarr;</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="ai-push-flow-container" style="margin-top:32px;">
        @include('frontend.partials.push-notifications-flow')
    </div>
</div>
