<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex,nofollow">
    <meta name="referrer" content="no-referrer">
    <title>Demo Studio - AI MLM Company</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontendassets/css/frontend.css') }}?v={{ filemtime(public_path('frontendassets/css/frontend.css')) }}">
</head>

@php
    $workspaceBalls = [
        ['class' => 'studio-ball--1', 'mouse' => '34',  'phase' => '0.4'],
        ['class' => 'studio-ball--2', 'mouse' => '-28', 'phase' => '1.3'],
        ['class' => 'studio-ball--3', 'mouse' => '42',  'phase' => '2.2'],
        ['class' => 'studio-ball--4', 'mouse' => '-36', 'phase' => '3.1'],
        ['class' => 'studio-ball--7', 'mouse' => '46',  'phase' => '0.9'],
        ['class' => 'studio-ball--8', 'mouse' => '-40', 'phase' => '1.9'],
        ['class' => 'studio-ball--9', 'mouse' => '30',  'phase' => '2.8'],
        ['class' => 'studio-ball--10','mouse' => '-32', 'phase' => '3.7'],
    ];
@endphp

<body class="saas-body admin-demo-body">
    @include('frontend.partials.svg-defs')

    <div class="admin-demo-shell" data-mouse-zone>
        @include('frontend.partials.section-bg', ['tone' => 'blue'])

        <div class="studio-bg-fx" aria-hidden="true">
            <canvas class="hero-particles-canvas" data-hero-particles></canvas>
            @foreach ($workspaceBalls as $ball)
                <span class="footer-ball studio-ball {{ $ball['class'] }}" data-mouse-ball="{{ $ball['mouse'] }}" data-ball-float="{{ $ball['phase'] }}"></span>
            @endforeach
        </div>

        <!-- Hidden Admin Topbar -->
        <header class="admin-demo-topbar">
            <div class="container">
                <div class="admin-demo-nav">
                    <div class="admin-demo-brand-group">
                        <a href="{{ route('demo-studio.index') }}" class="brand brand-lockup" aria-label="Demo Studio Home">
                            <span class="brand-mark" aria-hidden="true">
                                <svg width="34" height="30" viewBox="0 0 42 36" fill="none">
                                    <defs>
                                        <linearGradient id="admNavGrad" x1="0" y1="36" x2="42" y2="0" gradientUnits="userSpaceOnUse">
                                            <stop offset="0%" stop-color="#087BFF" />
                                            <stop offset="52%" stop-color="#1649E8" />
                                            <stop offset="100%" stop-color="#7200E8" />
                                        </linearGradient>
                                    </defs>
                                    <path d="M15.8 3.5C16.5 2 18.6 2 19.3 3.5L29.6 28.4C30.2 29.8 29.1 31.4 27.6 31.4H23.7C22.7 31.4 21.8 30.8 21.4 29.9L19.9 26.1H11.9L10.4 29.9C10 30.8 9.1 31.4 8.1 31.4H4.3C2.8 31.4 1.7 29.8 2.3 28.4L12.6 3.5H15.8ZM13.7 20.8H18.1L15.9 14.6L13.7 20.8Z" fill="url(#admNavGrad)" />
                                    <rect x="32.5" y="12.2" width="5.6" height="19.2" rx="2.8" fill="url(#admNavGrad)" />
                                    <circle cx="35.3" cy="5.8" r="3.2" fill="url(#admNavGrad)" />
                                </svg>
                            </span>
                            <span class="brand-wordmark">
                                <strong>Demo Studio</strong>
                                <span>Private Workspace</span>
                            </span>
                        </a>
                        <span class="admin-shield-pill">
                            @include('frontend.partials.icon', ['name' => 'shield'])
                            <span>Password Unlocked</span>
                        </span>
                    </div>

                    <div class="admin-demo-actions">
                        <a href="{{ route('frontend.projects') }}" target="_blank" rel="noopener noreferrer" class="btn btn-sales btn-sm">
                            @include('frontend.partials.icon', ['name' => 'eye'])
                            <span>Public Showcase</span>
                        </a>
                        <button type="button" class="btn-hero-primary btn-sm-pill" id="btnOpenAddProject">
                            <span>+ Add New Project</span>
                        </button>
                        <form action="{{ route('demo-studio.lock') }}" method="POST" style="display:inline-flex;margin:0;">
                            @csrf
                            <button type="submit" class="btn btn-sales btn-sm admin-logout-btn">
                                @include('frontend.partials.icon', ['name' => 'lock'])
                                <span>Lock Studio</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="container admin-demo-main">
            <!-- Hero Banner -->
            <section class="admin-demo-header-card sol-glass-card">
                <div>
                    <span class="sol-ref-eyebrow">
                        @include('frontend.partials.icon', ['name' => 'layer'])
                        <span>Hidden Project Demo Command</span>
                    </span>
                    <h1>Manage MLM <span class="hero-gradient-text">Project Demos.</span></h1>
                    <p>Create, preview, feature, publish, unpublish, and organize live software demos shown on the public Projects showcase without touching frontend code.</p>
                </div>
                <div class="admin-header-quick-meta">
                    <div class="admin-meta-pill">
                        <span class="status-dot"></span>
                        <span>Changes sync instantly to /projects</span>
                    </div>
                </div>
            </section>

            <!-- KPI Statistics -->
            <section class="admin-kpi-grid" aria-label="Demo project statistics">
                <article class="sol-glass-card admin-kpi-card">
                    <div class="admin-kpi-icon admin-kpi-icon--blue">
                        @include('frontend.partials.icon', ['name' => 'layer'])
                    </div>
                    <div>
                        <span class="admin-kpi-label">Total Projects</span>
                        <strong class="admin-kpi-value" id="statTotal">{{ $stats['total'] }}</strong>
                    </div>
                </article>
                <article class="sol-glass-card admin-kpi-card">
                    <div class="admin-kpi-icon admin-kpi-icon--emerald">
                        @include('frontend.partials.icon', ['name' => 'check'])
                    </div>
                    <div>
                        <span class="admin-kpi-label">Published Demos</span>
                        <strong class="admin-kpi-value" id="statPublished">{{ $stats['published'] }}</strong>
                    </div>
                </article>
                <article class="sol-glass-card admin-kpi-card">
                    <div class="admin-kpi-icon admin-kpi-icon--amber">
                        @include('frontend.partials.icon', ['name' => 'edit'])
                    </div>
                    <div>
                        <span class="admin-kpi-label">Draft Projects</span>
                        <strong class="admin-kpi-value" id="statDraft">{{ $stats['draft'] }}</strong>
                    </div>
                </article>
                <article class="sol-glass-card admin-kpi-card">
                    <div class="admin-kpi-icon admin-kpi-icon--purple">
                        @include('frontend.partials.icon', ['name' => 'star'])
                    </div>
                    <div>
                        <span class="admin-kpi-label">Featured Projects</span>
                        <strong class="admin-kpi-value" id="statFeatured">{{ $stats['featured'] }}</strong>
                    </div>
                </article>
            </section>

            <!-- Notification Toast -->
            <div id="adminToast" class="admin-toast" role="status" aria-live="polite" hidden></div>

            <!-- Filter & Table Panel -->
            <section class="sol-glass-card admin-table-panel" aria-label="Project demos list">
                <div class="admin-toolbar">
                    <div class="admin-search-box">
                        <span class="admin-search-icon" aria-hidden="true">
                            @include('frontend.partials.icon', ['name' => 'compass'])
                        </span>
                        <input type="search" id="adminSearchInput" placeholder="Search by project name, category, or description..." autocomplete="off">
                    </div>

                    <div class="admin-filter-controls">
                        <select id="adminCategoryFilter" class="admin-select" aria-label="Filter by category">
                            <option value="">All Categories</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>

                        <div class="admin-status-tabs" role="tablist" aria-label="Filter by status">
                            <button type="button" class="admin-tab-btn is-active" data-status-filter="">All</button>
                            <button type="button" class="admin-tab-btn" data-status-filter="published">Published</button>
                            <button type="button" class="admin-tab-btn" data-status-filter="draft">Drafts</button>
                        </div>
                    </div>
                </div>

                <div class="admin-table-wrap">
                    <table class="admin-projects-table">
                        <thead>
                            <tr>
                                <th>Project Demo</th>
                                <th>Category &amp; Tech Stack</th>
                                <th>Live Demo Link</th>
                                <th>Featured</th>
                                <th>Status</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="adminProjectsBody">
                            @forelse ($projects as $project)
                                <tr data-project-id="{{ $project->id }}">
                                    <td>
                                        <div class="admin-project-cell">
                                            @if ($project->thumbnail_url)
                                                <img src="{{ $project->thumbnail_url }}" alt="{{ $project->project_name }}" class="admin-project-thumb">
                                            @else
                                                <div class="admin-project-thumb admin-project-thumb--empty">AI</div>
                                            @endif
                                            <div>
                                                <strong class="admin-project-title">{{ $project->project_name }}</strong>
                                                <span class="admin-project-desc">{{ \Illuminate\Support\Str::limit($project->description, 78) }}</span>
                                                <code class="admin-project-slug">/{{ $project->slug }}</code>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="admin-cat-badge">{{ $project->category }}</span>
                                        <div class="admin-tech-mini">
                                            @foreach (array_slice($project->technology_stack ?? [], 0, 3) as $tech)
                                                <span>{{ $tech }}</span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer" class="admin-demo-link">
                                            <span>Open Demo</span>
                                            <span aria-hidden="true">&nearr;</span>
                                        </a>
                                    </td>
                                    <td>
                                        <button type="button"
                                            class="admin-toggle-chip {{ $project->is_featured ? 'is-featured' : '' }}"
                                            data-action="toggle-featured"
                                            data-id="{{ $project->id }}"
                                            title="Toggle Featured">
                                            <span>{{ $project->is_featured ? 'Featured' : 'Standard' }}</span>
                                        </button>
                                    </td>
                                    <td>
                                        <button type="button"
                                            class="admin-status-chip {{ $project->isPublished() ? 'is-published' : 'is-draft' }}"
                                            data-action="toggle-status"
                                            data-id="{{ $project->id }}"
                                            title="Click to toggle Publish / Draft">
                                            <span class="status-dot"></span>
                                            <span>{{ $project->isPublished() ? 'Published' : 'Draft' }}</span>
                                        </button>
                                    </td>
                                    <td>
                                        <div class="admin-row-actions">
                                            <button type="button" class="admin-icon-btn" data-action="edit" data-id="{{ $project->id }}" title="Edit project">
                                                @include('frontend.partials.icon', ['name' => 'edit'])
                                                <span>Edit</span>
                                            </button>
                                            @if ($project->isPublished())
                                                <a href="{{ route('frontend.projects.show', $project->slug) }}" target="_blank" rel="noopener noreferrer" class="admin-icon-btn" title="View public details">
                                                    @include('frontend.partials.icon', ['name' => 'eye'])
                                                </a>
                                            @endif
                                            <button type="button" class="admin-icon-btn admin-icon-btn--danger" data-action="delete" data-id="{{ $project->id }}" data-name="{{ $project->project_name }}" title="Delete project">
                                                <span>Delete</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="admin-empty-cell">
                                        No project demos created yet. Click <strong>+ Add New Project</strong> to publish your first MLM demo.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <!-- Add / Edit Project Demo Modal -->
    <div id="projectFormModal" class="admin-modal-overlay" hidden aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="projectModalTitle">
        <div class="admin-modal-card">
            <div class="admin-modal-header">
                <div>
                    <span class="sol-pill-badge">
                        <span class="status-dot"></span>
                        <span id="projectModalModeBadge">Create Demo</span>
                    </span>
                    <h2 id="projectModalTitle">Add New MLM Project Demo</h2>
                </div>
                <button type="button" class="admin-modal-close" id="btnCloseProjectModal" aria-label="Close modal">&times;</button>
            </div>

            <form id="projectDemoForm" enctype="multipart/form-data" novalidate>
                <input type="hidden" id="editProjectId" value="">
                <input type="hidden" id="removeThumbnailFlag" name="remove_thumbnail" value="0">

                <div id="projectFormErrors" class="admin-form-errors" hidden></div>

                <div class="admin-form-grid">
                    <div class="admin-form-field admin-form-field--full">
                        <label for="projectName">1. Project Name <span class="req">*</span></label>
                        <input type="text" id="projectName" name="project_name" placeholder="e.g., BinaryAI Pro Enterprise Suite" required maxlength="160">
                    </div>

                    <div class="admin-form-field">
                        <label for="projectCategory">2. Project Category <span class="req">*</span></label>
                        <select id="projectCategory" name="category" required>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="admin-form-field">
                        <label for="projectDemoUrl">3. Live Demo URL (HTTPS) <span class="req">*</span></label>
                        <input type="url" id="projectDemoUrl" name="demo_url" placeholder="https://demo.mlmsoftwares.org/binary-pro" required>
                        <small class="admin-field-help">Must be a valid HTTPS link. Opens safely in a new tab.</small>
                    </div>

                    <div class="admin-form-field admin-form-field--full">
                        <label for="projectDescription">4. Short Project Description <span class="req">*</span></label>
                        <textarea id="projectDescription" name="description" rows="3" placeholder="Concise overview displayed on the public project showcase cards..." required maxlength="2000"></textarea>
                    </div>

                    <div class="admin-form-field admin-form-field--full">
                        <label for="projectDetails">5. Detailed Project Specifications</label>
                        <textarea id="projectDetails" name="project_details" rows="5" placeholder="Full architecture highlights, included MLM plans, wallet flows, AI modules, and security specs shown on the Project Details page..."></textarea>
                    </div>

                    <!-- Technology Stack -->
                    <div class="admin-form-field admin-form-field--full">
                        <label for="techTagInput">6. Technology Stack</label>
                        <div class="admin-tech-input-wrap">
                            <div id="techTagsContainer" class="admin-tech-chips"></div>
                            <input type="text" id="techTagInput" placeholder="Type technology & press Enter (e.g. Laravel 12, MySQL 8, Flutter, AI Engine)">
                        </div>
                        <div class="admin-tech-suggestions">
                            <span>Quick add:</span>
                            @foreach (['Laravel 12', 'MySQL 8', 'AI Plan Engine', 'Flutter', 'React', 'Ledger Wallet', 'REST API', 'KYC OCR'] as $preset)
                                <button type="button" class="admin-suggest-chip" data-suggest-tech="{{ $preset }}">+ {{ $preset }}</button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Thumbnail Upload with Live Preview -->
                    <div class="admin-form-field">
                        <label>7. Project Thumbnail Image <span class="req">*</span></label>
                        <div class="admin-upload-box" id="thumbnailDropzone">
                            <input type="file" id="thumbnailInput" name="thumbnail_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" hidden>
                            <div id="thumbnailEmptyState" class="admin-upload-placeholder">
                                <div class="admin-upload-icon">@include('frontend.partials.icon', ['name' => 'eye'])</div>
                                <strong>Click or drop cover image</strong>
                                <span>JPG, PNG or WebP (max 4MB)</span>
                            </div>
                            <div id="thumbnailPreviewState" class="admin-thumb-preview" hidden>
                                <img id="thumbnailPreviewImg" alt="Thumbnail preview">
                                <div class="admin-preview-actions">
                                    <button type="button" class="btn-mini" id="btnChangeThumb">Change</button>
                                    <button type="button" class="btn-mini btn-mini--danger" id="btnRemoveThumb">Remove</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Gallery Images Upload -->
                    <div class="admin-form-field">
                        <label>8. Additional Gallery Images (up to 8)</label>
                        <div class="admin-upload-box admin-upload-box--gallery" id="galleryDropzone">
                            <input type="file" id="galleryInput" multiple accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" hidden>
                            <div class="admin-upload-placeholder admin-upload-placeholder--compact" id="btnPickGallery">
                                <strong>+ Add Gallery Screenshots</strong>
                                <span>JPG, PNG or WebP (multiple allowed)</span>
                            </div>
                            <div id="galleryPreviewGrid" class="admin-gallery-grid"></div>
                        </div>
                    </div>

                    <!-- Toggles -->
                    <div class="admin-form-field">
                        <label>9. Featured Spotlight</label>
                        <label class="admin-switch-card">
                            <input type="checkbox" id="isFeaturedCheckbox" name="is_featured" value="1">
                            <span class="admin-switch-slider"></span>
                            <span class="admin-switch-text">
                                <strong>Mark as Featured Project</strong>
                                <small>Pin inside the Featured Bento Spotlight on /projects</small>
                            </span>
                        </label>
                    </div>

                    <div class="admin-form-field">
                        <label>10. Publication Status <span class="req">*</span></label>
                        <div class="admin-status-segmented" role="radiogroup" aria-label="Project status">
                            <label class="admin-seg-option">
                                <input type="radio" name="status" value="published" id="statusPublished" checked>
                                <span>Published (Public)</span>
                            </label>
                            <label class="admin-seg-option">
                                <input type="radio" name="status" value="draft" id="statusDraft">
                                <span>Draft (Hidden)</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="admin-modal-footer">
                    <button type="button" class="btn btn-sales" id="btnCancelProjectModal">Cancel</button>
                    <button type="submit" class="btn-hero-primary" id="btnSaveProject">
                        <span id="btnSaveProjectText">Save Project Demo</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteConfirmModal" class="admin-modal-overlay" hidden aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">
        <div class="admin-modal-card admin-modal-card--sm">
            <div class="admin-modal-header">
                <h2 id="deleteModalTitle">Delete Project Demo?</h2>
                <button type="button" class="admin-modal-close" id="btnCloseDeleteModal" aria-label="Close">&times;</button>
            </div>
            <p class="admin-delete-copy">
                This will permanently remove <strong id="deleteTargetName">this project</strong> and all uploaded thumbnail/gallery files from storage.
            </p>
            <div class="admin-modal-footer">
                <button type="button" class="btn btn-sales" id="btnCancelDelete">Cancel</button>
                <button type="button" class="btn-danger-solid" id="btnConfirmDelete">Yes, Delete Permanently</button>
            </div>
        </div>
    </div>

    <script src="{{ asset('frontendassets/js/frontend.js') }}?v={{ filemtime(public_path('frontendassets/js/frontend.js')) }}" defer></script>
    <script>
        (() => {
            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const routes = {
                list: @json(route('demo-studio.list')),
                store: @json(route('demo-studio.store')),
                baseProject: @json(url('/demo-studio/projects')),
            };

            const els = {
                tbody: document.getElementById('adminProjectsBody'),
                search: document.getElementById('adminSearchInput'),
                catFilter: document.getElementById('adminCategoryFilter'),
                statusTabs: document.querySelectorAll('[data-status-filter]'),
                toast: document.getElementById('adminToast'),
                statTotal: document.getElementById('statTotal'),
                statPublished: document.getElementById('statPublished'),
                statDraft: document.getElementById('statDraft'),
                statFeatured: document.getElementById('statFeatured'),

                modal: document.getElementById('projectFormModal'),
                modalTitle: document.getElementById('projectModalTitle'),
                modalBadge: document.getElementById('projectModalModeBadge'),
                form: document.getElementById('projectDemoForm'),
                errors: document.getElementById('projectFormErrors'),
                editId: document.getElementById('editProjectId'),
                removeThumbFlag: document.getElementById('removeThumbnailFlag'),

                name: document.getElementById('projectName'),
                category: document.getElementById('projectCategory'),
                demoUrl: document.getElementById('projectDemoUrl'),
                description: document.getElementById('projectDescription'),
                details: document.getElementById('projectDetails'),
                isFeatured: document.getElementById('isFeaturedCheckbox'),
                statusPub: document.getElementById('statusPublished'),
                statusDraft: document.getElementById('statusDraft'),

                techInput: document.getElementById('techTagInput'),
                techContainer: document.getElementById('techTagsContainer'),

                thumbDrop: document.getElementById('thumbnailDropzone'),
                thumbInput: document.getElementById('thumbnailInput'),
                thumbEmpty: document.getElementById('thumbnailEmptyState'),
                thumbPreviewWrap: document.getElementById('thumbnailPreviewState'),
                thumbPreviewImg: document.getElementById('thumbnailPreviewImg'),
                btnChangeThumb: document.getElementById('btnChangeThumb'),
                btnRemoveThumb: document.getElementById('btnRemoveThumb'),

                galleryDrop: document.getElementById('galleryDropzone'),
                galleryInput: document.getElementById('galleryInput'),
                btnPickGallery: document.getElementById('btnPickGallery'),
                galleryGrid: document.getElementById('galleryPreviewGrid'),

                btnSave: document.getElementById('btnSaveProject'),
                btnSaveText: document.getElementById('btnSaveProjectText'),

                delModal: document.getElementById('deleteConfirmModal'),
                delName: document.getElementById('deleteTargetName'),
                btnConfirmDel: document.getElementById('btnConfirmDelete'),
            };

            let state = {
                statusFilter: '',
                techTags: [],
                existingGallery: [],
                removedGalleryPaths: [],
                newGalleryFiles: [],
                deleteId: null,
            };

            function escapeHtml(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            let toastTimer = null;
            function showToast(msg, isError = false) {
                els.toast.textContent = msg;
                els.toast.className = 'admin-toast ' + (isError ? 'is-error' : 'is-success');
                els.toast.hidden = false;
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => { els.toast.hidden = true; }, 4200);
            }

            function updateStats(stats) {
                if (!stats) return;
                els.statTotal.textContent = stats.total ?? 0;
                els.statPublished.textContent = stats.published ?? 0;
                els.statDraft.textContent = stats.draft ?? 0;
                els.statFeatured.textContent = stats.featured ?? 0;
            }

            function renderTable(projects) {
                if (!projects || projects.length === 0) {
                    els.tbody.innerHTML = '<tr><td colspan="6" class="admin-empty-cell">No matching project demos found.</td></tr>';
                    return;
                }

                els.tbody.innerHTML = projects.map((p) => {
                    const thumb = p.thumbnail_url
                        ? `<img src="${escapeHtml(p.thumbnail_url)}" alt="${escapeHtml(p.project_name)}" class="admin-project-thumb">`
                        : `<div class="admin-project-thumb admin-project-thumb--empty">AI</div>`;

                    const techs = (p.technology_stack || []).slice(0, 3)
                        .map(t => `<span>${escapeHtml(t)}</span>`).join('');

                    const shortDesc = p.description.length > 78 ? p.description.slice(0, 78) + '...' : p.description;
                    const viewBtn = p.status === 'published' && p.public_url
                        ? `<a href="${escapeHtml(p.public_url)}" target="_blank" rel="noopener noreferrer" class="admin-icon-btn" title="View public details">View</a>`
                        : '';

                    return `
                        <tr data-project-id="${p.id}">
                            <td>
                                <div class="admin-project-cell">
                                    ${thumb}
                                    <div>
                                        <strong class="admin-project-title">${escapeHtml(p.project_name)}</strong>
                                        <span class="admin-project-desc">${escapeHtml(shortDesc)}</span>
                                        <code class="admin-project-slug">/${escapeHtml(p.slug)}</code>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="admin-cat-badge">${escapeHtml(p.category)}</span>
                                <div class="admin-tech-mini">${techs}</div>
                            </td>
                            <td>
                                <a href="${escapeHtml(p.demo_url)}" target="_blank" rel="noopener noreferrer" class="admin-demo-link">
                                    <span>Open Demo</span>
                                    <span aria-hidden="true">&nearr;</span>
                                </a>
                            </td>
                            <td>
                                <button type="button" class="admin-toggle-chip ${p.is_featured ? 'is-featured' : ''}" data-action="toggle-featured" data-id="${p.id}">
                                    <span>${p.is_featured ? 'Featured' : 'Standard'}</span>
                                </button>
                            </td>
                            <td>
                                <button type="button" class="admin-status-chip ${p.status === 'published' ? 'is-published' : 'is-draft'}" data-action="toggle-status" data-id="${p.id}">
                                    <span class="status-dot"></span>
                                    <span>${p.status === 'published' ? 'Published' : 'Draft'}</span>
                                </button>
                            </td>
                            <td>
                                <div class="admin-row-actions">
                                    <button type="button" class="admin-icon-btn" data-action="edit" data-id="${p.id}"><span>Edit</span></button>
                                    ${viewBtn}
                                    <button type="button" class="admin-icon-btn admin-icon-btn--danger" data-action="delete" data-id="${p.id}" data-name="${escapeHtml(p.project_name)}"><span>Delete</span></button>
                                </div>
                            </td>
                        </tr>
                    `;
                }).join('');
            }

            async function fetchProjects() {
                const params = new URLSearchParams();
                if (els.search.value.trim()) params.set('search', els.search.value.trim());
                if (els.catFilter.value) params.set('category', els.catFilter.value);
                if (state.statusFilter) params.set('status', state.statusFilter);

                const res = await fetch(`${routes.list}?${params.toString()}`, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                });
                const data = await res.json();
                if (res.ok && data.success) {
                    updateStats(data.stats);
                    renderTable(data.projects);
                }
            }

            function renderTechTags() {
                els.techContainer.innerHTML = state.techTags.map((tag, i) => `
                    <span class="admin-tech-chip">
                        <span>${escapeHtml(tag)}</span>
                        <button type="button" data-remove-tech="${i}" aria-label="Remove ${escapeHtml(tag)}">&times;</button>
                    </span>
                `).join('');
            }

            function addTechTag(raw) {
                raw.split(',').map(t => t.trim()).filter(Boolean).forEach(t => {
                    if (!state.techTags.includes(t) && state.techTags.length < 15) {
                        state.techTags.push(t.slice(0, 40));
                    }
                });
                renderTechTags();
            }

            function setThumbnailPreview(url) {
                if (url) {
                    els.thumbPreviewImg.src = url;
                    els.thumbPreviewWrap.hidden = false;
                    els.thumbEmpty.hidden = true;
                } else {
                    els.thumbPreviewImg.removeAttribute('src');
                    els.thumbPreviewWrap.hidden = true;
                    els.thumbEmpty.hidden = false;
                }
            }

            function renderGalleryPreviews() {
                const items = [];
                state.existingGallery.forEach((item) => {
                    if (state.removedGalleryPaths.includes(item.path)) return;
                    items.push(`
                        <div class="admin-gallery-item">
                            <img src="${escapeHtml(item.url)}" alt="Gallery image">
                            <button type="button" class="admin-gallery-remove" data-remove-existing-gallery="${escapeHtml(item.path)}" title="Remove image">&times;</button>
                        </div>
                    `);
                });
                state.newGalleryFiles.forEach((file, idx) => {
                    const url = URL.createObjectURL(file);
                    items.push(`
                        <div class="admin-gallery-item is-new">
                            <img src="${url}" alt="${escapeHtml(file.name)}">
                            <button type="button" class="admin-gallery-remove" data-remove-new-gallery="${idx}" title="Remove image">&times;</button>
                        </div>
                    `);
                });
                els.galleryGrid.innerHTML = items.join('');
            }

            function openCreateModal() {
                els.form.reset();
                els.errors.hidden = true;
                els.errors.innerHTML = '';
                els.editId.value = '';
                els.removeThumbFlag.value = '0';
                els.thumbInput.value = '';
                state.techTags = ['Laravel 12', 'MySQL 8', 'AI Plan Engine'];
                state.existingGallery = [];
                state.removedGalleryPaths = [];
                state.newGalleryFiles = [];
                renderTechTags();
                setThumbnailPreview(null);
                renderGalleryPreviews();
                els.statusPub.checked = true;
                els.isFeatured.checked = false;
                els.modalBadge.textContent = 'Create Demo';
                els.modalTitle.textContent = 'Add New MLM Project Demo';
                els.btnSaveText.textContent = 'Save Project Demo';
                els.modal.hidden = false;
                els.modal.setAttribute('aria-hidden', 'false');
            }

            async function openEditModal(id) {
                const res = await fetch(`${routes.baseProject}/${id}`, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                });
                const data = await res.json();
                if (!res.ok || !data.success) {
                    showToast('Unable to load project details.', true);
                    return;
                }
                const p = data.project;
                els.form.reset();
                els.errors.hidden = true;
                els.errors.innerHTML = '';
                els.editId.value = p.id;
                els.removeThumbFlag.value = '0';
                els.thumbInput.value = '';
                els.name.value = p.project_name || '';
                els.category.value = p.category || '';
                els.demoUrl.value = p.demo_url || '';
                els.description.value = p.description || '';
                els.details.value = p.project_details || '';
                els.isFeatured.checked = Boolean(p.is_featured);
                if (p.status === 'published') els.statusPub.checked = true;
                else els.statusDraft.checked = true;

                state.techTags = Array.isArray(p.technology_stack) ? [...p.technology_stack] : [];
                state.existingGallery = Array.isArray(p.gallery_items) ? [...p.gallery_items] : [];
                state.removedGalleryPaths = [];
                state.newGalleryFiles = [];
                renderTechTags();
                setThumbnailPreview(p.thumbnail_url || null);
                renderGalleryPreviews();

                els.modalBadge.textContent = 'Edit Demo';
                els.modalTitle.textContent = `Edit: ${p.project_name}`;
                els.btnSaveText.textContent = 'Update Project Demo';
                els.modal.hidden = false;
                els.modal.setAttribute('aria-hidden', 'false');
            }

            function closeProjectModal() {
                els.modal.hidden = true;
                els.modal.setAttribute('aria-hidden', 'true');
            }

            function openDeleteModal(id, name) {
                state.deleteId = id;
                els.delName.textContent = name || 'this project';
                els.delModal.hidden = false;
                els.delModal.setAttribute('aria-hidden', 'false');
            }

            function closeDeleteModal() {
                state.deleteId = null;
                els.delModal.hidden = true;
                els.delModal.setAttribute('aria-hidden', 'true');
            }

            // Event wiring
            document.getElementById('btnOpenAddProject').addEventListener('click', openCreateModal);
            document.getElementById('btnCloseProjectModal').addEventListener('click', closeProjectModal);
            document.getElementById('btnCancelProjectModal').addEventListener('click', closeProjectModal);
            document.getElementById('btnCloseDeleteModal').addEventListener('click', closeDeleteModal);
            document.getElementById('btnCancelDelete').addEventListener('click', closeDeleteModal);

            els.statusTabs.forEach(btn => {
                btn.addEventListener('click', () => {
                    els.statusTabs.forEach(b => b.classList.remove('is-active'));
                    btn.classList.add('is-active');
                    state.statusFilter = btn.dataset.statusFilter || '';
                    fetchProjects();
                });
            });

            let searchTimer;
            els.search.addEventListener('input', () => {
                clearTimeout(searchTimer);
                searchTimer = setTimeout(fetchProjects, 220);
            });
            els.catFilter.addEventListener('change', fetchProjects);

            els.techInput.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ',') {
                    e.preventDefault();
                    addTechTag(els.techInput.value);
                    els.techInput.value = '';
                }
            });
            els.techContainer.addEventListener('click', (e) => {
                const btn = e.target.closest('[data-remove-tech]');
                if (!btn) return;
                state.techTags.splice(Number(btn.dataset.removeTech), 1);
                renderTechTags();
            });
            document.querySelectorAll('[data-suggest-tech]').forEach(btn => {
                btn.addEventListener('click', () => addTechTag(btn.dataset.suggestTech));
            });

            // Thumbnail preview & drag/drop
            els.thumbEmpty.addEventListener('click', () => els.thumbInput.click());
            els.btnChangeThumb.addEventListener('click', () => els.thumbInput.click());
            els.btnRemoveThumb.addEventListener('click', () => {
                els.thumbInput.value = '';
                els.removeThumbFlag.value = '1';
                setThumbnailPreview(null);
            });
            els.thumbInput.addEventListener('change', () => {
                const file = els.thumbInput.files[0];
                if (!file) return;
                els.removeThumbFlag.value = '0';
                setThumbnailPreview(URL.createObjectURL(file));
            });

            // Gallery preview
            els.btnPickGallery.addEventListener('click', () => els.galleryInput.click());
            els.galleryInput.addEventListener('change', () => {
                Array.from(els.galleryInput.files || []).forEach(file => {
                    const currentTotal = state.existingGallery.filter(g => !state.removedGalleryPaths.includes(g.path)).length + state.newGalleryFiles.length;
                    if (currentTotal < 8) state.newGalleryFiles.push(file);
                });
                els.galleryInput.value = '';
                renderGalleryPreviews();
            });
            els.galleryGrid.addEventListener('click', (e) => {
                const existBtn = e.target.closest('[data-remove-existing-gallery]');
                if (existBtn) {
                    state.removedGalleryPaths.push(existBtn.dataset.removeExistingGallery);
                    renderGalleryPreviews();
                    return;
                }
                const newBtn = e.target.closest('[data-remove-new-gallery]');
                if (newBtn) {
                    state.newGalleryFiles.splice(Number(newBtn.dataset.removeNewGallery), 1);
                    renderGalleryPreviews();
                }
            });

            // Submit Create / Update
            els.form.addEventListener('submit', async (e) => {
                e.preventDefault();
                if (els.techInput.value.trim()) {
                    addTechTag(els.techInput.value);
                    els.techInput.value = '';
                }

                const fd = new FormData();
                fd.append('project_name', els.name.value.trim());
                fd.append('category', els.category.value);
                fd.append('demo_url', els.demoUrl.value.trim());
                fd.append('description', els.description.value.trim());
                fd.append('project_details', els.details.value.trim());
                fd.append('status', els.statusPub.checked ? 'published' : 'draft');
                fd.append('is_featured', els.isFeatured.checked ? '1' : '0');
                fd.append('remove_thumbnail', els.removeThumbFlag.value);

                state.techTags.forEach(tag => fd.append('technology_stack[]', tag));
                state.removedGalleryPaths.forEach(path => fd.append('removed_gallery_paths[]', path));
                if (els.thumbInput.files[0]) {
                    fd.append('thumbnail_image', els.thumbInput.files[0]);
                }
                state.newGalleryFiles.forEach(file => fd.append('gallery_images[]', file));

                const id = els.editId.value;
                const url = id ? `${routes.baseProject}/${id}` : routes.store;
                if (id) fd.append('_method', 'PUT');

                els.btnSave.disabled = true;
                els.errors.hidden = true;

                try {
                    const res = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrf,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: fd,
                    });
                    const data = await res.json();
                    if (!res.ok || !data.success) {
                        const msgs = [];
                        if (data.errors) {
                            Object.values(data.errors).forEach(arr => msgs.push(...arr));
                        } else if (data.message) {
                            msgs.push(data.message);
                        }
                        els.errors.innerHTML = msgs.map(m => `<div>&bull; ${escapeHtml(m)}</div>`).join('') || 'Please review form inputs.';
                        els.errors.hidden = false;
                        return;
                    }
                    closeProjectModal();
                    showToast(data.message || 'Saved successfully.');
                    await fetchProjects();
                } catch (err) {
                    els.errors.textContent = 'Network error while saving project demo.';
                    els.errors.hidden = false;
                } finally {
                    els.btnSave.disabled = false;
                }
            });

            // Table Row Delegation
            els.tbody.addEventListener('click', async (e) => {
                const btn = e.target.closest('[data-action]');
                if (!btn) return;
                const action = btn.dataset.action;
                const id = btn.dataset.id;

                if (action === 'edit') {
                    openEditModal(id);
                } else if (action === 'delete') {
                    openDeleteModal(id, btn.dataset.name);
                } else if (action === 'toggle-status' || action === 'toggle-featured') {
                    const endpoint = action === 'toggle-status' ? 'toggle-status' : 'toggle-featured';
                    btn.disabled = true;
                    const res = await fetch(`${routes.baseProject}/${id}/${endpoint}`, {
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': csrf,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });
                    const data = await res.json();
                    btn.disabled = false;
                    if (res.ok && data.success) {
                        showToast(data.message);
                        await fetchProjects();
                    } else {
                        showToast(data.message || 'Action failed.', true);
                    }
                }
            });

            // Confirm Delete
            els.btnConfirmDel.addEventListener('click', async () => {
                if (!state.deleteId) return;
                els.btnConfirmDel.disabled = true;
                const res = await fetch(`${routes.baseProject}/${state.deleteId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                const data = await res.json();
                els.btnConfirmDel.disabled = false;
                closeDeleteModal();
                if (res.ok && data.success) {
                    showToast(data.message);
                    await fetchProjects();
                } else {
                    showToast(data.message || 'Delete failed.', true);
                }
            });
        })();
    </script>
</body>

</html>
