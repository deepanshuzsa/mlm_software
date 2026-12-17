@extends('frontend.layouts.app')

@section('title', $project->project_name . ' - Project Demo')
@section('description', \Illuminate\Support\Str::limit(strip_tags($project->description), 155))
@section('image', $project->thumbnail_url ?? '')

@section('content')
    @include('frontend.partials.inner-hero', [
        'heroId' => 'projectDetailHeroTitle',
        'visual' => !empty($project->thumbnail_url) ? 'blog-featured' : 'dashboard',
        'featuredImage' => $project->thumbnail_url ?? null,
        'featuredAlt' => $project->project_name,
        'breadcrumbs' => [
            ['label' => 'Home', 'url' => route('frontend.home')],
            ['label' => 'Projects', 'url' => route('frontend.projects')],
            ['label' => $project->project_name],
        ],
        'badgeIcon' => 'layer',
        'badge' => $project->category . ' · Live Demo Available',
        'titleHtml' => e($project->project_name),
        'lead' => $project->description,
        'primaryBtn' => ['label' => 'View Live Demo', 'href' => $project->demo_url, 'target' => '_blank'],
        'secondaryBtn' => ['label' => 'All Projects', 'href' => route('frontend.projects'), 'icon' => 'grid'],
        'chips' => array_merge(
            [['icon' => 'shield', 'label' => 'HTTPS Live Sandbox']],
            array_map(fn ($tech) => ['icon' => 'code', 'label' => $tech], array_slice($project->technology_stack ?? [], 0, 2))
        ),
    ])

    <section class="inner-wave-section proj-detail-section" aria-labelledby="projectOverviewHeading">
        @include('frontend.partials.section-bg', ['tone' => 'purple'])
        <div class="container">
            <div class="proj-detail-layout">
                <!-- Left Cover + Specifications + Live Demo Card -->
                <div class="proj-detail-left">
                    <div class="sol-glass-card proj-detail-cover-card reveal">
                        @if ($project->thumbnail_url)
                            <div class="proj-detail-cover-wrap">
                                <img src="{{ $project->thumbnail_url }}" alt="{{ $project->project_name }} Cover" loading="lazy">
                                <span class="proj-status-badge proj-status-badge--floating">
                                    <span class="status-dot"></span>
                                    <span>Live Demo Ready</span>
                                </span>
                            </div>
                        @endif

                        <div class="proj-spec-grid">
                            <div class="proj-spec-item">
                                <span>Category</span>
                                <strong>{{ $project->category }}</strong>
                            </div>
                            <div class="proj-spec-item">
                                <span>Demo Status</span>
                                <strong class="text-emerald">Published &amp; Active</strong>
                            </div>
                            <div class="proj-spec-item">
                                <span>Last Updated</span>
                                <strong>{{ optional($project->updated_at)->format('M d, Y') }}</strong>
                            </div>
                            <div class="proj-spec-item">
                                <span>Tech Stack</span>
                                <strong>{{ count($project->technology_stack ?? []) }} Modules</strong>
                            </div>
                        </div>

                        <div class="proj-detail-cta-row">
                            <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer" class="btn-hero-primary">
                                <span>Launch Live Demo</span>
                                <span class="btn-hero-circle" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M7 7h10v10" /></svg>
                                </span>
                            </a>
                            <a href="#demoModal" class="btn btn-sales" data-demo-open>
                                @include('frontend.partials.icon', ['name' => 'calendar'])
                                <span>Request Custom Build</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right Description & Full Stack Breakdown -->
                <div class="proj-detail-right">
                    <article class="sol-glass-card proj-detail-article reveal">
                        <span class="sol-ref-eyebrow">
                            @include('frontend.partials.icon', ['name' => 'file'])
                            <span>Architecture &amp; Capabilities</span>
                        </span>
                        <h2 id="projectOverviewHeading">Project <span class="hero-gradient-text">Overview &amp; Specifications.</span></h2>

                        <div class="proj-rich-copy">
                            @php
                                $detailsRaw = trim((string) ($project->project_details ?: $project->description));
                                $blocks = preg_split("/\n{2,}/", str_replace(["\r\n", "\r"], "\n", $detailsRaw)) ?: [];
                            @endphp
                            @foreach ($blocks as $block)
                                @php
                                    $lines = array_values(array_filter(array_map('trim', explode("\n", $block))));
                                    $bulletLines = array_filter($lines, fn ($l) => str_starts_with($l, '- ') || str_starts_with($l, '* '));
                                @endphp
                                @if (!empty($bulletLines) && count($bulletLines) === count($lines))
                                    <ul class="proj-detail-list">
                                        @foreach ($lines as $li)
                                            <li>{{ ltrim($li, '-* ') }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p>{!! nl2br(e(implode("\n", $lines))) !!}</p>
                                @endif
                            @endforeach
                        </div>

                        @if (!empty($project->technology_stack))
                            <div class="proj-stack-section">
                                <h3>Technology Stack</h3>
                                <div class="proj-tech-row proj-tech-row--lg">
                                    @foreach ($project->technology_stack as $tech)
                                        <span class="proj-tech-pill proj-tech-pill--lg">{{ $tech }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </article>
                </div>
            </div>

            @if (!empty($project->gallery_urls))
                <div class="proj-gallery-section reveal">
                    <div class="sol-ref-heading text-center">
                        <span class="sol-ref-eyebrow">
                            @include('frontend.partials.icon', ['name' => 'eye'])
                            <span>Interface Screens</span>
                        </span>
                        <h2>Project <span class="hero-gradient-text">Visual Gallery.</span></h2>
                    </div>
                    <div class="proj-gallery-grid">
                        @foreach ($project->gallery_urls as $idx => $galleryUrl)
                            <button type="button" class="sol-glass-card proj-gallery-card" data-lightbox-src="{{ $galleryUrl }}"
                                aria-label="Preview screenshot {{ $idx + 1 }}">
                                <img src="{{ $galleryUrl }}" alt="{{ $project->project_name }} Gallery {{ $idx + 1 }}" loading="lazy" decoding="async">
                                <span class="proj-gallery-zoom-tag">Click to Expand</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($relatedProjects->isNotEmpty())
                <div class="proj-related-section reveal">
                    <div class="sol-ref-heading text-center">
                        <span class="sol-ref-eyebrow">
                            @include('frontend.partials.icon', ['name' => 'layer'])
                            <span>More Demos</span>
                        </span>
                        <h2>Related MLM <span class="hero-gradient-text">Software Projects.</span></h2>
                    </div>
                    <div class="proj-showcase-grid">
                        @include('frontend.partials.project-cards-loop', ['projects' => $relatedProjects])
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- Gallery Lightbox Modal -->
    <div id="projLightbox" class="proj-lightbox-overlay" hidden aria-hidden="true" role="dialog" aria-modal="true" aria-label="Image preview">
        <button type="button" class="proj-lightbox-close" id="projLightboxClose" aria-label="Close preview">&times;</button>
        <div id="projLightboxFrame"></div>
    </div>

    @include('frontend.partials.cta')
@endsection

@push('scripts')
<script>
    (() => {
        const lightbox = document.getElementById('projLightbox');
        const lightboxFrame = document.getElementById('projLightboxFrame');
        const closeBtn = document.getElementById('projLightboxClose');
        if (!lightbox || !lightboxFrame) return;

        document.querySelectorAll('[data-lightbox-src]').forEach(btn => {
            btn.addEventListener('click', () => {
                const img = document.createElement('img');
                img.src = btn.dataset.lightboxSrc;
                img.alt = 'Expanded project screenshot';
                lightboxFrame.innerHTML = '';
                lightboxFrame.appendChild(img);
                lightbox.hidden = false;
                lightbox.setAttribute('aria-hidden', 'false');
            });
        });

        const close = () => {
            lightbox.hidden = true;
            lightbox.setAttribute('aria-hidden', 'true');
            lightboxFrame.innerHTML = '';
        };
        closeBtn?.addEventListener('click', close);
        lightbox.addEventListener('click', (e) => { if (e.target === lightbox) close(); });
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !lightbox.hidden) close(); });
    })();
</script>
@endpush
