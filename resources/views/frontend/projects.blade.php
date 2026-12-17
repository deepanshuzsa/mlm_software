@extends('frontend.layouts.app')

@section('title', 'Explore Our MLM Software Projects')
@section('description', 'Discover our powerful MLM software solutions, interactive demos and intelligent business platforms across Binary, Matrix, Unilevel, E-Commerce, and Mobile Apps.')

@section('content')
    @include('frontend.partials.inner-hero', [
        'heroId' => 'projectsHeroTitle',
        'visual' => 'projects-showcase',
        'stageToastTitle' => ($totalPublished > 0 ? $totalPublished . ' Live HTTPS Demos' : 'Interactive Live Sandboxes'),
        'stageToastSub' => 'Binary · Matrix · E-Commerce · Mobile Apps',
        'breadcrumbs' => [
            ['label' => 'Home', 'url' => route('frontend.home')],
            ['label' => 'Projects'],
        ],
        'badgeIcon' => 'layer',
        'badge' => 'Live Interactive Demo Library',
        'titleHtml' => 'Explore Our MLM <span class="hero-gradient-text">Software Projects.</span>',
        'lead' => 'Discover our powerful MLM software solutions, interactive demos and intelligent business platforms.',
        'primaryBtn' => ['label' => 'Explore Live Demos', 'href' => '#projectsCatalog'],
        'secondaryBtn' => ['label' => 'Request Guided Walkthrough', 'href' => '#demoModal', 'icon' => 'calendar', 'modal' => true],
        'chips' => [
            ['icon' => 'sitemap', 'label' => $totalPublished . '+ Live Demos'],
            ['icon' => 'shield', 'label' => 'Verified HTTPS Environments'],
            ['icon' => 'ai', 'label' => 'AI-Enabled Modules'],
        ],
    ])

    <section id="projectsCatalog" class="inner-wave-section proj-catalog-section" aria-labelledby="catalogHeading">
        @include('frontend.partials.section-bg', ['tone' => 'blue'])
        <div class="container">
            <div class="sol-ref-heading text-center reveal">
                <span class="sol-ref-eyebrow">
                    @include('frontend.partials.icon', ['name' => 'grid'])
                    <span>All Published Projects</span>
                </span>
                <h2 id="catalogHeading">Filter Demos by <span class="hero-gradient-text">Compensation &amp; Stack.</span></h2>
                <p>Select a category or search by name to launch any live demo in a fresh browser tab.</p>
            </div>

            <!-- Interactive Filter & Search Shell -->
            <div class="sol-glass-card proj-filter-bar reveal in-view">
                <form id="projectFilterForm" action="{{ route('frontend.projects') }}" method="GET" class="proj-search-row">
                    <div class="proj-search-input-wrap">
                        <span class="proj-search-icon" aria-hidden="true">
                            @include('frontend.partials.icon', ['name' => 'compass'])
                        </span>
                        <input type="search" id="projectSearchInput" name="search" value="{{ $searchQuery }}"
                            placeholder="Search projects by name, plan model, or tech tag..." autocomplete="off">
                    </div>
                    <input type="hidden" id="projectCategoryInput" name="category" value="{{ $activeCategory }}">
                    <div class="proj-search-meta">
                        <span class="proj-count-pill">
                            <strong id="projectsResultCount">{{ $projects->total() }}</strong> demos shown
                        </span>
                    </div>
                </form>

                <div class="proj-category-pills" role="tablist" aria-label="Filter projects by category">
                    <button type="button"
                        class="proj-cat-pill {{ $activeCategory === '' ? 'is-active' : '' }}"
                        data-cat-filter="">
                        <span>All Projects</span>
                        <em>{{ $totalPublished }}</em>
                    </button>
                    @foreach ($categories as $cat)
                        <button type="button"
                            class="proj-cat-pill {{ $activeCategory === $cat ? 'is-active' : '' }}"
                            data-cat-filter="{{ $cat }}">
                            <span>{{ $cat }}</span>
                            @if (!empty($categoryCounts[$cat]))
                                <em>{{ $categoryCounts[$cat] }}</em>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Dynamic Project Cards Grid -->
            <div id="projectsGrid" class="proj-showcase-grid">
                @include('frontend.partials.project-cards-loop', ['projects' => $projects->items()])
            </div>

            <!-- Load More / Pagination -->
            <div id="projectsPaginationWrap" class="proj-loadmore-wrap" @if (!$projects->hasMorePages()) hidden @endif>
                <button type="button" id="btnLoadMoreProjects" class="btn-hero-primary"
                    data-next-page="{{ $projects->currentPage() + 1 }}">
                    <span>Load More Projects</span>
                    <span class="btn-hero-circle" aria-hidden="true">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12l7 7 7-7" /></svg>
                    </span>
                </button>
            </div>

            <noscript>
                <div class="proj-noscript-pages">
                    {{ $projects->links() }}
                </div>
            </noscript>
        </div>
    </section>

    @include('frontend.partials.cta')
@endsection

@push('scripts')
<script>
    (() => {
        const endpoint = @json(route('frontend.projects'));
        const grid = document.getElementById('projectsGrid');
        const searchInput = document.getElementById('projectSearchInput');
        const catInput = document.getElementById('projectCategoryInput');
        const catButtons = document.querySelectorAll('[data-cat-filter]');
        const countEl = document.getElementById('projectsResultCount');
        const loadMoreWrap = document.getElementById('projectsPaginationWrap');
        const loadMoreBtn = document.getElementById('btnLoadMoreProjects');
        const filterForm = document.getElementById('projectFilterForm');

        if (!grid || !searchInput || !catInput) return;

        let activeCategory = catInput.value || '';
        let currentSearch = searchInput.value || '';
        let isLoading = false;

        async function loadProjects({ page = 1, append = false } = {}) {
            if (isLoading) return;
            isLoading = true;
            grid.classList.add('is-loading');

            const params = new URLSearchParams();
            if (activeCategory) params.set('category', activeCategory);
            if (currentSearch.trim()) params.set('search', currentSearch.trim());
            if (page > 1) params.set('page', String(page));
            params.set('partial', '1');

            try {
                const res = await fetch(`${endpoint}?${params.toString()}`, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                });
                const data = await res.json();
                if (res.ok && data.success) {
                    if (append) {
                        grid.insertAdjacentHTML('beforeend', data.html);
                    } else {
                        grid.innerHTML = data.html;
                    }
                    if (countEl) countEl.textContent = data.count ?? 0;
                    if (loadMoreWrap && loadMoreBtn) {
                        if (data.has_more) {
                            loadMoreWrap.hidden = false;
                            loadMoreBtn.dataset.nextPage = String(data.next_page || page + 1);
                        } else {
                            loadMoreWrap.hidden = true;
                        }
                    }

                    const cleanUrlParams = new URLSearchParams();
                    if (activeCategory) cleanUrlParams.set('category', activeCategory);
                    if (currentSearch.trim()) cleanUrlParams.set('search', currentSearch.trim());
                    const nextUrl = cleanUrlParams.toString() ? `${endpoint}?${cleanUrlParams.toString()}` : endpoint;
                    window.history.replaceState({}, '', nextUrl);
                }
            } catch (e) {
                console.error('Failed to filter projects', e);
            } finally {
                isLoading = false;
                grid.classList.remove('is-loading');
            }
        }

        function setCategory(cat) {
            activeCategory = cat;
            catInput.value = cat;
            catButtons.forEach(btn => {
                btn.classList.toggle('is-active', (btn.dataset.catFilter || '') === cat);
            });
            loadProjects({ page: 1, append: false });
        }

        catButtons.forEach(btn => {
            btn.addEventListener('click', () => setCategory(btn.dataset.catFilter || ''));
        });

        let debounceTimer;
        searchInput.addEventListener('input', () => {
            currentSearch = searchInput.value;
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => loadProjects({ page: 1, append: false }), 240);
        });

        filterForm?.addEventListener('submit', (e) => {
            e.preventDefault();
            currentSearch = searchInput.value;
            loadProjects({ page: 1, append: false });
        });

        loadMoreBtn?.addEventListener('click', () => {
            const nextPage = Number(loadMoreBtn.dataset.nextPage || '2');
            loadProjects({ page: nextPage, append: true });
        });

        grid.addEventListener('click', (e) => {
            if (e.target.closest('[data-reset-project-filters]')) {
                searchInput.value = '';
                currentSearch = '';
                setCategory('');
            }
        });
    })();
</script>
@endpush
