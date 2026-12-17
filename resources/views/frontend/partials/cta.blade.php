<section id="final-cta" class="section cta-section" aria-labelledby="finalCtaTitle">
    <div class="container">
        <div class="cta-banner cta-banner--light reveal">
            <!-- Subtle Looping Light Tech Video Backdrop with Graceful Fallback -->
            <div class="cta-video-backdrop" aria-hidden="true">
                <video autoplay muted loop playsinline preload="none" poster="https://assets.mixkit.co/videos/19276/19276-thumb-720-2.jpg" onerror="this.style.display='none'">
                    <source src="https://assets.mixkit.co/videos/19276/19276-720.mp4" type="video/mp4">
                </video>
            </div>
            <!-- Luminous Blue-Purple Ambient Glow & Particles -->
            <div class="cta-glow-a" aria-hidden="true"></div>
            <div class="cta-glow-b" aria-hidden="true"></div>
            <div class="cta-particles" aria-hidden="true">
                <span></span><span></span><span></span><span></span><span></span><span></span>
            </div>

            <div class="cta-banner-grid">
                <div class="cta-banner-copy">
                    <span class="eyebrow">
                        @include('frontend.partials.icon', ['name' => 'spark'])
                        Ready to Launch
                    </span>
                    <h2 id="finalCtaTitle">
                        Scale With <span class="hero-gradient-text">AI-Powered</span> MLM Software.
                    </h2>
                    <p>
                        Custom compensation engines, double-entry wallets, native mobile apps, and 6 AI assistants built for your network.
                    </p>
                    <div class="cta-banner-actions">
                        <a href="#demoModal" class="btn-hero-primary" data-demo-open>
                            <span>Book A Demo</span>
                            <span class="btn-hero-circle" aria-hidden="true">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14M13 6l6 6-6 6" />
                                </svg>
                            </span>
                        </a>
                        <a href="{{ route('frontend.contact') }}#consultation" class="btn-hero-watch cta-talk-btn">
                            @include('frontend.partials.icon', ['name' => 'headset'])
                            <span>Talk to Sales</span>
                        </a>
                    </div>
                    <div class="cta-quick-contact">
                        <a href="https://api.whatsapp.com/send?phone=919058521613" target="_blank" rel="noopener noreferrer">WhatsApp: +91 905 852 1613</a>
                        <span>•</span>
                        <a href="tel:+919258577952">+91 925 857 7952</a>
                        <span>•</span>
                        <a href="mailto:support@mlmsoftwares.org">support@mlmsoftwares.org</a>
                    </div>
                </div>

                <div class="cta-visual-stage" aria-hidden="true">
                    <div class="cta-orbit-ring"></div>
                    <div class="cta-orbit-ring inner"></div>
                    <div class="cta-ai-float">
                        <picture>
                            <source srcset="{{ asset('frontendassets/images/hero/ai-core.webp') }}" type="image/webp">
                            <img src="{{ asset('frontendassets/images/hero/ai-core.png') }}" alt="" width="760" height="757" loading="lazy" decoding="async">
                        </picture>
                    </div>
                    <div class="cta-float-badge top-left">
                        <span class="status-dot"></span>
                        <span>6 AI Modules</span>
                    </div>
                    <div class="cta-float-badge bottom-right">
                        @include('frontend.partials.icon', ['name' => 'shield'])
                        <span>99.98% Uptime</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
