@forelse ($projects as $project)
    <article class="sol-glass-card proj-card reveal is-visible">
        <a href="{{ route('frontend.projects.show', $project->slug) }}" class="proj-card-media" aria-label="View {{ $project->project_name }} details">
            @if ($project->thumbnail_url)
                <img src="{{ $project->thumbnail_url }}" alt="{{ $project->project_name }}" loading="lazy" decoding="async">
            @else
                <div class="proj-card-media-fallback">
                    @include('frontend.partials.icon', ['name' => 'layer'])
                </div>
            @endif
            <div class="proj-media-badges">
                <span class="proj-cat-badge">{{ $project->category }}</span>
                <span class="proj-status-badge">
                    <span class="status-dot"></span>
                    <span>Live Demo</span>
                </span>
            </div>
            @if ($project->is_featured)
                <span class="proj-featured-ribbon">Featured</span>
            @endif
        </a>

        <div class="proj-card-body">
            <h3>
                <a href="{{ route('frontend.projects.show', $project->slug) }}">{{ $project->project_name }}</a>
            </h3>
            <p class="proj-card-desc">{{ \Illuminate\Support\Str::limit($project->description, 145) }}</p>

            @if (!empty($project->technology_stack))
                <div class="proj-tech-row" aria-label="Technology stack">
                    @foreach (array_slice($project->technology_stack, 0, 5) as $tech)
                        <span class="proj-tech-pill">{{ $tech }}</span>
                    @endforeach
                </div>
            @endif

            <div class="proj-card-actions">
                <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer" class="btn-hero-primary proj-demo-btn">
                    <span>View Live Demo</span>
                    <span class="btn-hero-circle" aria-hidden="true">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M7 7h10v10" /></svg>
                    </span>
                </a>
                <a href="{{ route('frontend.projects.show', $project->slug) }}" class="btn btn-sales proj-details-btn">
                    <span>Project Details</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>
    </article>
@empty
    <div class="sol-glass-card proj-empty-card" style="grid-column: 1 / -1;">
        <div class="proj-empty-icon">
            @include('frontend.partials.icon', ['name' => 'compass'])
        </div>
        <h3>No Published Demos Match Your Filter</h3>
        <p>Try selecting another MLM software category or clearing your search keywords to browse all live demos.</p>
        <button type="button" class="btn-hero-primary" data-reset-project-filters>
            <span>Show All Projects</span>
        </button>
    </div>
@endforelse
