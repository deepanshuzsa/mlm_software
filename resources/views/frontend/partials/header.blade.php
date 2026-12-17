@php
    $navItems = [
        ['label' => 'Home', 'route' => 'frontend.home', 'match' => 'frontend.home'],
        ['label' => 'Services', 'route' => 'frontend.services', 'match' => 'frontend.services'],
        ['label' => 'Projects', 'route' => 'frontend.projects', 'match' => ['frontend.projects', 'frontend.projects.show']],
        ['label' => 'About Us', 'route' => 'frontend.about', 'match' => 'frontend.about'],
        ['label' => 'Mobile App', 'route' => 'frontend.mobile-app', 'match' => 'frontend.mobile-app'],
        ['label' => 'Blog', 'route' => 'frontend.blog', 'match' => ['frontend.blog', 'frontend.blog.details']],
        ['label' => 'Contact', 'route' => 'frontend.contact', 'match' => 'frontend.contact'],
    ];
    $isOverlayHero = request()->routeIs(
        'frontend.home',
        'frontend.services',
        'frontend.projects',
        'frontend.projects.show',
        'frontend.about',
        'frontend.mobile-app',
        'frontend.ai-integration',
        'frontend.blog',
        'frontend.blog.details',
        'frontend.contact',
        'frontend.meerut'
    );
@endphp

<header class="topbar {{ $isOverlayHero ? 'topbar--overlay' : '' }}" data-site-header>
    <nav class="nav-shell" aria-label="Primary navigation">
        <div class="nav-inner">
            <a href="{{ route('frontend.home') }}" class="brand brand-lockup" aria-label="AI MLM Company home">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="36" height="32" viewBox="0 0 42 36" fill="none">
                        <defs>
                            <linearGradient id="navAiBrandGrad" x1="0" y1="36" x2="42" y2="0" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#087BFF" />
                                <stop offset="52%" stop-color="#1649E8" />
                                <stop offset="100%" stop-color="#7200E8" />
                            </linearGradient>
                        </defs>
                        <!-- Geometric A -->
                        <path d="M15.8 3.5C16.5 2 18.6 2 19.3 3.5L29.6 28.4C30.2 29.8 29.1 31.4 27.6 31.4H23.7C22.7 31.4 21.8 30.8 21.4 29.9L19.9 26.1H11.9L10.4 29.9C10 30.8 9.1 31.4 8.1 31.4H4.3C2.8 31.4 1.7 29.8 2.3 28.4L12.6 3.5H15.8ZM13.7 20.8H18.1L15.9 14.6L13.7 20.8Z" fill="url(#navAiBrandGrad)" />
                        <!-- Dot & stem for i -->
                        <rect x="32.5" y="12.2" width="5.6" height="19.2" rx="2.8" fill="url(#navAiBrandGrad)" />
                        <circle cx="35.3" cy="5.8" r="3.2" fill="url(#navAiBrandGrad)" />
                    </svg>
                </span>
                <span class="brand-wordmark">
                    <strong>AI MLM</strong>
                    <span>Company</span>
                </span>
            </a>

            <div class="nav-links" aria-label="Desktop navigation">
                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}" data-nav-link @class(['active' => request()->routeIs($item['match'] ?? $item['route'])])>
                        {{ $item['label'] }}
                    </a>
                @endforeach

                <span class="nav-divider" aria-hidden="true"></span>

                <a href="{{ route('frontend.ai-integration') }}" data-nav-link @class(['nav-ai-link', 'active' => request()->routeIs('frontend.ai-integration')])>
                    <span class="nav-ai-star" aria-hidden="true">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                            <defs>
                                <linearGradient id="navStarGrad" x1="0" y1="0" x2="24" y2="24">
                                    <stop offset="0%" stop-color="#087BFF" />
                                    <stop offset="100%" stop-color="#7200E8" />
                                </linearGradient>
                            </defs>
                            <circle cx="12" cy="12" r="10" stroke="url(#navStarGrad)" stroke-width="1.8" />
                            <path d="M12 6.5L13.55 10.1L17.4 10.45L14.45 12.95L15.35 16.7L12 14.7L8.65 16.7L9.55 12.95L6.6 10.45L10.45 10.1L12 6.5Z" fill="url(#navStarGrad)" />
                        </svg>
                    </span>
                    <span>AI Integration</span>
                    <span class="nav-badge">NEW</span>
                </a>
            </div>

            <div class="nav-actions">
                <span class="nav-divider nav-divider-actions" aria-hidden="true"></span>
                <a href="https://wa.me/+919058521613" target="_blank" rel="noopener noreferrer"
                    class="btn btn-sales btn-sm">
                    @include('frontend.partials.icon', ['name' => 'headset'])
                    <span>Talk to Sales</span>
                </a>
                <a href="#demoModal" class="btn btn-primary btn-sm nav-demo-btn" data-demo-open>
                    @include('frontend.partials.icon', ['name' => 'calendar'])
                    <span>Book A Demo</span>
                </a>
            </div>

            <button class="menu-toggle" type="button" aria-label="Open menu" aria-expanded="false" data-menu-button>
                <span></span>
            </button>
        </div>

        <div class="mobile-panel" data-mobile-menu aria-hidden="true">
            <div class="mobile-links">
                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}" data-nav-link @class(['active' => request()->routeIs($item['match'] ?? $item['route'])])>
                        <span>{{ $item['label'] }}</span>
                        <span class="mobile-link-arrow">&rarr;</span>
                    </a>
                @endforeach
                <a href="{{ route('frontend.ai-integration') }}" data-nav-link @class(['nav-ai-link', 'active' => request()->routeIs('frontend.ai-integration')])>
                    <span class="mobile-ai-label">
                        @include('frontend.partials.icon', ['name' => 'spark'])
                        AI Integration
                    </span>
                    <span class="nav-badge">NEW</span>
                </a>
                <div class="mobile-actions-grid">
                    <a href="https://wa.me/+919058521613" target="_blank" rel="noopener noreferrer"
                        class="btn btn-sales">
                        @include('frontend.partials.icon', ['name' => 'headset'])
                        <span>Talk to Sales</span>
                    </a>
                    <a href="#demoModal" class="btn btn-primary" data-demo-open>
                        @include('frontend.partials.icon', ['name' => 'calendar'])
                        <span>Book A Demo</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>
