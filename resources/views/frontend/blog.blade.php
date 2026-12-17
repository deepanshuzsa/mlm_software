@extends('frontend.layouts.app')

@section('title', 'MLM Software Blog')
@section('description', 'Read insights about MLM software, compensation plans, wallets, payouts, mobile apps, AI integration, and direct selling platform growth.')

@section('content')
    @include('frontend.partials.inner-hero', [
        'heroId' => 'blogTitle',
        'visual' => 'ai-editorial',
        'breadcrumbs' => [
            ['label' => 'Home', 'url' => route('frontend.home')],
            ['label' => 'Blog'],
        ],
        'badgeIcon' => 'file',
        'badge' => 'Insights & Resources',
        'titleHtml' => 'MLM Software <span class="hero-gradient-text">Blog &amp; Insights.</span>',
        'lead' => 'Practical architecture guides on MLM compensation plans, ledger wallets, automated payouts, mobile apps, and AI-powered direct selling automation.',
        'primaryBtn' => ['label' => 'Explore Articles', 'href' => '#blogGrid'],
        'secondaryBtn' => ['label' => 'Book A Demo', 'href' => route('frontend.contact') . '#consultation', 'icon' => 'calendar'],
        'chips' => [
            ['icon' => 'sitemap', 'label' => 'Plan Engineering'],
            ['icon' => 'wallet', 'label' => 'E-Wallet Security'],
            ['icon' => 'ai', 'label' => 'AI Automation'],
        ],
    ])

    <section id="blogGrid" class="inner-wave-section blog-main-section" aria-labelledby="blogSectionHeading">
        @include('frontend.partials.section-bg', ['tone' => 'blue'])
        <div class="container">
            <div class="sol-ref-heading text-center reveal">
                <span class="sol-ref-eyebrow">
                    @include('frontend.partials.icon', ['name' => 'file'])
                    <span>Latest Articles</span>
                </span>
                <h2 id="blogSectionHeading">Guides for Modern <span class="hero-gradient-text">Direct Selling Teams.</span></h2>
            </div>

            <div class="blog-grid">
                @forelse($blogs as $blog)
                    <article class="blog-card reveal" onclick="window.location.href='{{ route('frontend.blog.details', \Illuminate\Support\Str::slug($blog->title)) }}'">
                        <div class="blog-image-wrap">
                            @if ($blog->primary_image_url)
                                <img src="{{ $blog->primary_image_url }}" alt="{{ $blog->title }}" class="blog-image" loading="lazy">
                            @else
                                <div class="blog-image-placeholder">
                                    @include('frontend.partials.icon', ['name' => 'file'])
                                </div>
                            @endif

                            @if (!empty($blog->social_url))
                                <a href="{{ $blog->social_url }}" target="_blank" rel="noopener noreferrer" class="social-icon-badge"
                                    onclick="event.stopPropagation();" aria-label="Open social post">
                                    @include('frontend.partials.icon', ['name' => 'spark'])
                                </a>
                            @endif
                        </div>

                        <div class="blog-card-body">
                            <span class="blog-category">MLM software</span>
                            <h2 class="blog-title">{{ $blog->title }}</h2>
                            <div class="blog-meta">
                                <span>Admin</span>
                                <span>/</span>
                                <span>{{ $blog->created_at->format('M d, Y') }}</span>
                            </div>
                            <p class="blog-text">
                                {{ \Illuminate\Support\Str::limit(strip_tags($blog->text), 120, '...') }}
                            </p>
                            <div class="blog-card-cta">
                                <a href="{{ route('frontend.blog.details', \Illuminate\Support\Str::slug($blog->title)) }}" class="blog-btn"
                                    onclick="event.stopPropagation();">
                                    Read More
                                    @include('frontend.partials.icon', ['name' => 'file'])
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="sol-glass-card inner-bento-media-card blog-empty-state reveal" style="grid-column:1 / -1;text-align:left;padding:30px;">
                        <div class="sol-card-copy">
                            <span class="sol-pill-badge">
                                <span class="status-dot"></span>
                                <span>Editorial Knowledge Hub</span>
                            </span>
                            <h2 style="margin-top:8px;">MLM Architecture &amp; AI Insights</h2>
                            <p>Guides covering Binary, Matrix &amp; Unilevel payout engineering, double-entry ledger wallets, native distributor apps, and our 6 AI assistants are published here.</p>
                            <a href="{{ route('frontend.contact') }}" class="btn-hero-primary" style="margin-top:12px;">
                                <span>Talk to Software Expert</span>
                                <span class="btn-hero-circle" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                                </span>
                            </a>
                        </div>
                        <div class="bento-art-soft-card">
                            <picture>
                                <source srcset="{{ asset('frontendassets/images/sections/mlm-command-dashboard.webp') }}" type="image/webp">
                                <img src="{{ asset('frontendassets/images/sections/mlm-command-dashboard.jpg') }}" alt="3D MLM Enterprise Analytics &amp; Insights" width="1152" height="864" loading="lazy" decoding="async">
                            </picture>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    @include('frontend.partials.cta')
@endsection
