@php
    $footerBalls = [
        ['class' => 'footer-ball--1',  'mouse' => '34',  'phase' => '0.2'],
        ['class' => 'footer-ball--2',  'mouse' => '-28', 'phase' => '1.1'],
        ['class' => 'footer-ball--3',  'mouse' => '42',  'phase' => '2.0'],
        ['class' => 'footer-ball--4',  'mouse' => '-36', 'phase' => '2.9'],
        ['class' => 'footer-ball--5',  'mouse' => '26',  'phase' => '3.7'],
        ['class' => 'footer-ball--6',  'mouse' => '-22', 'phase' => '4.4'],
        ['class' => 'footer-ball--7',  'mouse' => '48',  'phase' => '0.8'],
        ['class' => 'footer-ball--8',  'mouse' => '-40', 'phase' => '1.9'],
        ['class' => 'footer-ball--9',  'mouse' => '30',  'phase' => '2.6'],
        ['class' => 'footer-ball--10', 'mouse' => '-32', 'phase' => '3.5'],
        ['class' => 'footer-ball--11', 'mouse' => '38',  'phase' => '4.9'],
        ['class' => 'footer-ball--12', 'mouse' => '-44', 'phase' => '5.4'],
        ['class' => 'footer-ball--13', 'mouse' => '22',  'phase' => '1.4'],
        ['class' => 'footer-ball--14', 'mouse' => '-26', 'phase' => '3.1'],
    ];
@endphp

<footer class="footer footer--light" data-footer-mouse-zone>
    <!-- Seamless Futuristic Wave & Mouse-Reactive 3D Spheres Backdrop -->
    <div class="footer-bg" aria-hidden="true">
        <div class="footer-wave-img">
            <picture>
                <source srcset="{{ asset('frontendassets/images/hero/hero-waves-bg.webp') }}" type="image/webp">
                <img src="{{ asset('frontendassets/images/hero/hero-waves-bg.jpg') }}" alt="" width="1440" height="768" decoding="async">
            </picture>
        </div>
        <svg class="footer-waves-svg" viewBox="0 0 1440 520" preserveAspectRatio="none" fill="none">
            <defs>
                <linearGradient id="ftrWaveA" x1="0" y1="360" x2="1440" y2="120" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#087BFF" stop-opacity="0.20" />
                    <stop offset="50%" stop-color="#60A5FA" stop-opacity="0.10" />
                    <stop offset="100%" stop-color="#7900E8" stop-opacity="0.22" />
                </linearGradient>
                <linearGradient id="ftrWaveB" x1="1440" y1="420" x2="0" y2="180" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#38BDF8" stop-opacity="0.16" />
                    <stop offset="55%" stop-color="#A855F7" stop-opacity="0.12" />
                    <stop offset="100%" stop-color="#174DEB" stop-opacity="0.18" />
                </linearGradient>
            </defs>
            <path d="M-80 410C220 315 510 470 860 350C1140 255 1310 290 1520 205V520H-80V410Z" fill="url(#ftrWaveA)" />
            <path d="M-60 455C260 355 580 515 920 395C1195 298 1345 340 1520 265V520H-60V455Z" fill="url(#ftrWaveB)" />
            <path d="M-40 315C280 230 560 385 900 280C1160 200 1330 225 1510 150" stroke="#7C3AED" stroke-opacity="0.20" stroke-width="2" />
            <path d="M-40 365C260 295 570 435 910 330C1180 245 1350 265 1510 195" stroke="#087BFF" stroke-opacity="0.22" stroke-width="1.6" />
        </svg>
        <div class="footer-balls-stage">
            @foreach ($footerBalls as $ball)
                <span class="footer-ball {{ $ball['class'] }}" data-mouse-ball="{{ $ball['mouse'] }}" data-ball-float="{{ $ball['phase'] }}"></span>
            @endforeach
        </div>
    </div>
    <div class="footer-glow" aria-hidden="true"></div>
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand-col">
                <a href="{{ route('frontend.home') }}" class="brand brand-lockup footer-brand" aria-label="AI MLM Company home">
                    <span class="brand-mark" aria-hidden="true">
                        <svg width="36" height="32" viewBox="0 0 42 36" fill="none">
                            <defs>
                                <linearGradient id="footerAiBrandGrad" x1="0" y1="36" x2="42" y2="0" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#087BFF" />
                                    <stop offset="52%" stop-color="#1649E8" />
                                    <stop offset="100%" stop-color="#7200E8" />
                                </linearGradient>
                            </defs>
                            <path d="M15.8 3.5C16.5 2 18.6 2 19.3 3.5L29.6 28.4C30.2 29.8 29.1 31.4 27.6 31.4H23.7C22.7 31.4 21.8 30.8 21.4 29.9L19.9 26.1H11.9L10.4 29.9C10 30.8 9.1 31.4 8.1 31.4H4.3C2.8 31.4 1.7 29.8 2.3 28.4L12.6 3.5H15.8ZM13.7 20.8H18.1L15.9 14.6L13.7 20.8Z" fill="url(#footerAiBrandGrad)" />
                            <rect x="32.5" y="12.2" width="5.6" height="19.2" rx="2.8" fill="url(#footerAiBrandGrad)" />
                            <circle cx="35.3" cy="5.8" r="3.2" fill="url(#footerAiBrandGrad)" />
                        </svg>
                    </span>
                    <span class="brand-wordmark">
                        <strong>AI MLM</strong>
                        <span>Company</span>
                    </span>
                </a>
                <p class="footer-desc">
                    Enterprise MLM software engineering, 6 native AI modules, ledger-verified wallets, genealogy engines, and mobile apps for modern direct selling brands.
                </p>
                <div class="footer-badges" aria-label="Platform highlights">
                    <span class="footer-chip">AI-Ready Architecture</span>
                    <span class="footer-chip">Ledger-First Wallets</span>
                    <span class="footer-chip">iOS &amp; Android</span>
                </div>
                <div class="social-row" aria-label="Social media links">
                    <a href="https://www.linkedin.com/in/mlm-softwares-899165415/" target="_blank" rel="noopener noreferrer"
                        aria-label="LinkedIn">@include('frontend.partials.icon', ['name' => 'linkedin'])</a>
                    <a href="#" aria-label="X">@include('frontend.partials.icon', ['name' => 'x'])</a>
                    <a href="https://www.facebook.com/profile.php?id=61590049440335" target="_blank"
                        rel="noopener noreferrer" aria-label="Facebook">@include('frontend.partials.icon', ['name' => 'facebook'])</a>
                    <a href="https://www.youtube.com/@MLMSoftware-MLM" target="_blank" rel="noopener noreferrer"
                        aria-label="YouTube">@include('frontend.partials.icon', ['name' => 'youtube'])</a>
                    <a href="https://www.instagram.com/ai_mlm_softwares.1982?igsh=N3pzbzlqZWRvZHBr" target="_blank"
                        rel="noopener noreferrer" aria-label="Instagram">@include('frontend.partials.icon', ['name' => 'instagram'])</a>
                </div>
            </div>

            <div>
                <h4>Services</h4>
                <div class="footer-links">
                    <a href="{{ route('frontend.services') }}#binary-mlm-software">Binary MLM Software</a>
                    <a href="{{ route('frontend.services') }}#matrix-mlm-software">Matrix MLM Software</a>
                    <a href="{{ route('frontend.services') }}#unilevel-mlm-software">Unilevel MLM Software</a>
                    <a href="{{ route('frontend.services') }}#wallet-payout-system">E-Wallet &amp; Payouts</a>
                    <a href="{{ route('frontend.services') }}#crypto-mlm-software">Blockchain MLM Software</a>
                    <a href="{{ route('frontend.mobile-app') }}">Mobile MLM Apps</a>
                </div>
            </div>

            <div>
                <h4>AI Solutions</h4>
                <div class="footer-links">
                    <a href="{{ route('frontend.ai-integration') }}">AI Integration Suite</a>
                    <a href="{{ route('frontend.home') }}#ai-integration">AI Navigation Assistant</a>
                    <a href="{{ route('frontend.home') }}#ai-integration">AI Form Filler</a>
                    <a href="{{ route('frontend.home') }}#ai-integration">AI Chat &amp; Voice Talk</a>
                    <a href="{{ route('frontend.home') }}#ai-integration">AI Plan Explainer</a>
                    <a href="{{ route('frontend.home') }}#ai-integration">Smart Notifications</a>
                </div>
            </div>

            <div>
                <h4>Company &amp; Contact</h4>
                <div class="footer-links">
                    <a href="{{ route('frontend.home') }}">Home</a>
                    <a href="{{ route('frontend.projects') }}">Project Demos</a>
                    <a href="{{ route('frontend.about') }}">About Us</a>
                    <a href="{{ route('frontend.blog') }}">Blog &amp; Insights</a>
                    <a href="{{ route('frontend.contact') }}">Contact Us</a>
                    <a href="https://wa.me/+919058521613" target="_blank" rel="noopener noreferrer">WhatsApp: +91 905 852 1613</a>
                    <a href="tel:+919258577952">Sales: +91 925 857 7952 / +91 897 970 3005</a>
                    <a href="mailto:support@mlmsoftwares.org">support@mlmsoftwares.org</a>
                </div>
                <a href="#demoModal" class="btn btn-primary btn-sm footer-cta-button" data-demo-open>
                    @include('frontend.partials.icon', ['name' => 'calendar'])
                    <span>Book A Demo</span>
                </a>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="footer-bottom-inner">
                <span>&copy; {{ date('Y') }} AI MLM Company. All rights reserved.</span>
                <div class="footer-bottom-links">
                    <a href="{{ route('frontend.contact') }}#consultation">Consultation</a>
                    <a href="{{ route('frontend.ai-integration') }}">AI Modules</a>
                    <a href="{{ route('frontend.services') }}">Services</a>
                </div>
            </div>
        </div>
    </div>
</footer>
