<div id="watchDemoModal" class="modal-overlay watch-demo-overlay" aria-hidden="true">
    <div class="modal-content watch-demo-content" role="dialog" aria-modal="true" aria-labelledby="watchDemoTitle">
        <button class="modal-close" type="button" aria-label="Close demo preview" data-watch-demo-close>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>

        <div class="watch-demo-head">
            <span class="hero-pill-badge watch-demo-pill">
                <span class="badge-pulse"></span>
                <span>Interactive Platform Walkthrough</span>
            </span>
            <h2 id="watchDemoTitle">Inside the AI-Powered MLM Platform</h2>
            <p>Explore how compensation rules, ledger-verified e-wallets, mobile apps, and 6 native AI modules operate in sync.</p>
        </div>

        <div class="watch-demo-stage">
            <div class="watch-demo-tabs" role="tablist" aria-label="Platform demo chapters">
                <button type="button" class="watch-tab is-active" data-watch-tab="engine" role="tab" aria-selected="true">01 &middot; Compensation Engine</button>
                <button type="button" class="watch-tab" data-watch-tab="wallet" role="tab" aria-selected="false">02 &middot; Ledger E-Wallet</button>
                <button type="button" class="watch-tab" data-watch-tab="ai" role="tab" aria-selected="false">03 &middot; 6 Native AI Modules</button>
            </div>

            <div class="watch-demo-screen">
                <div class="watch-panel is-active" data-watch-panel="engine">
                    <div class="watch-panel-grid">
                        <div>
                            <span class="mono-tag">REALTIME RULE ENGINE</span>
                            <h3>Binary, Matrix, Unilevel &amp; Hybrid Rules</h3>
                            <p>Automated pair matching, spillover placement, capping enforcement, and instant rank qualification across 100k+ distributors.</p>
                        </div>
                        <div class="watch-metrics">
                            <div><span>Pair Match Latency</span><strong>&lt; 42 ms</strong></div>
                            <div><span>Rule Auditability</span><strong>100% Deterministic</strong></div>
                        </div>
                    </div>
                </div>
                <div class="watch-panel" data-watch-panel="wallet" hidden>
                    <div class="watch-panel-grid">
                        <div>
                            <span class="mono-tag">LEDGER-VERIFIED PAYOUTS</span>
                            <h3>Double-Entry E-Wallets &amp; KYC Locks</h3>
                            <p>Every credit, deduction, TDS/tax withholding, and withdrawal approval is recorded in an immutable audit ledger.</p>
                        </div>
                        <div class="watch-metrics">
                            <div><span>Uptime SLA</span><strong>99.98%</strong></div>
                            <div><span>Batch Anomaly Scan</span><strong>Active AI</strong></div>
                        </div>
                    </div>
                </div>
                <div class="watch-panel" data-watch-panel="ai" hidden>
                    <div class="watch-panel-grid">
                        <div>
                            <span class="mono-tag">6 BUILT-IN AI ASSISTANTS</span>
                            <h3>Voice, Chat, Navigation, Forms, Plan &amp; Insights</h3>
                            <p>Role-scoped AI assistants empower admins and distributors with spoken queries, auto-filled forms, and payout insights.</p>
                        </div>
                        <div class="watch-metrics">
                            <div><span>Native AI Modules</span><strong>6 Built-In</strong></div>
                            <div><span>Mobile Sync</span><strong>iOS &amp; Android</strong></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="watch-demo-footer">
            <a href="#solutions" class="btn btn-secondary" data-watch-demo-close>Explore Solutions</a>
            <a href="#demoModal" class="btn btn-primary" data-watch-demo-book>
                @include('frontend.partials.icon', ['name' => 'calendar'])
                <span>Book A Demo</span>
            </a>
        </div>
    </div>
</div>
