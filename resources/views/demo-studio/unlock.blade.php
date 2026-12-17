<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex,nofollow">
    <title>Unlock Demo Studio - AI MLM Company</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontendassets/css/frontend.css') }}?v={{ filemtime(public_path('frontendassets/css/frontend.css')) }}">
</head>

@php
    $studioBalls = [
        ['class' => 'studio-ball--1',  'mouse' => '36',  'phase' => '0.3'],
        ['class' => 'studio-ball--2',  'mouse' => '-30', 'phase' => '1.1'],
        ['class' => 'studio-ball--3',  'mouse' => '44',  'phase' => '2.0'],
        ['class' => 'studio-ball--4',  'mouse' => '-38', 'phase' => '2.9'],
        ['class' => 'studio-ball--5',  'mouse' => '28',  'phase' => '3.7'],
        ['class' => 'studio-ball--6',  'mouse' => '-24', 'phase' => '4.5'],
        ['class' => 'studio-ball--7',  'mouse' => '48',  'phase' => '0.8'],
        ['class' => 'studio-ball--8',  'mouse' => '-42', 'phase' => '1.8'],
        ['class' => 'studio-ball--9',  'mouse' => '32',  'phase' => '2.6'],
        ['class' => 'studio-ball--10', 'mouse' => '-34', 'phase' => '3.4'],
    ];
@endphp

<body class="saas-body admin-demo-body">
    @include('frontend.partials.svg-defs')

    <div class="admin-demo-shell studio-unlock-shell" data-mouse-zone>
        @include('frontend.partials.section-bg', ['tone' => 'purple'])

        <!-- Kinetic Backdrop: Orbital Rings, Particle Canvas, Mouse-Reactive 3D Spheres & Floating Glass Widgets -->
        <div class="studio-bg-fx" aria-hidden="true">
            <div class="studio-ambient-ring is-outer"></div>
            <div class="studio-ambient-ring is-inner"></div>
            <canvas class="hero-particles-canvas" data-hero-particles></canvas>

            @foreach ($studioBalls as $ball)
                <span class="footer-ball studio-ball {{ $ball['class'] }}" data-mouse-ball="{{ $ball['mouse'] }}" data-ball-float="{{ $ball['phase'] }}"></span>
            @endforeach

            <div class="sol-glass-card studio-float-widget is-tl" data-tilt-layer="18">
                <img src="{{ asset('frontendassets/images/hero/tile-shield.webp') }}" alt="" width="56" height="56">
                <div>
                    <strong>Password Protected</strong>
                    <span>Private Studio Workspace</span>
                </div>
            </div>

            <div class="sol-glass-card studio-float-widget is-tr" data-tilt-layer="20">
                <img src="{{ asset('frontendassets/images/hero/tile-growth.webp') }}" alt="" width="56" height="56">
                <div>
                    <strong>8 MLM Plan Types</strong>
                    <span>Binary · Matrix · Hybrid</span>
                </div>
            </div>

            <div class="sol-glass-card studio-float-widget is-bl" data-tilt-layer="22">
                <picture>
                    <source srcset="{{ asset('frontendassets/images/sections/mlm-command-dashboard.webp') }}" type="image/webp">
                    <img src="{{ asset('frontendassets/images/sections/mlm-command-dashboard.jpg') }}" alt="" width="64" height="48">
                </picture>
                <div>
                    <strong>Instant /projects Sync</strong>
                    <span>Publish &amp; Draft Control</span>
                </div>
            </div>

            <div class="sol-glass-card studio-float-widget is-br" data-tilt-layer="16">
                <img src="{{ asset('frontendassets/images/hero/tile-team.webp') }}" alt="" width="56" height="56">
                <div>
                    <strong>Media &amp; Tech Stack</strong>
                    <span>Cover · Gallery · Live URL</span>
                </div>
            </div>
        </div>

        <main class="container studio-unlock-wrap">
            <div class="sol-glass-card studio-unlock-card">
                <div class="studio-unlock-brand">
                    <img src="{{ asset('logo/logo.png') }}" alt="MLM Software Powered by AI logo" class="unlock-logo-img" width="58" height="60">
                    <span class="admin-shield-pill">
                        @include('frontend.partials.icon', ['name' => 'shield'])
                        <span>Private Demo Studio</span>
                    </span>
                </div>

                <h1>Unlock <span class="hero-gradient-text">Demo Studio.</span></h1>
                <p>Enter your studio password to add, edit, upload screenshots, and publish MLM software demos directly to the public Projects showcase.</p>

                @if (session('status'))
                    <div class="admin-toast is-success" style="margin-bottom:14px;">{{ session('status') }}</div>
                @endif

                @if (!$passkeyConfigured)
                    <div class="admin-form-errors">
                        Server configuration required: add <code>DEMO_MANAGER_PASSKEY</code> inside <code>.env</code> to enable password login.
                    </div>
                @endif

                @if ($errors->any())
                    <div class="admin-form-errors">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('demo-studio.unlock') }}" method="POST" class="studio-unlock-form">
                    @csrf
                    <div class="admin-form-field">
                        <label for="studioPassword">Password</label>
                        <div class="studio-pass-wrap">
                            <input type="password" id="studioPassword" name="password"
                                placeholder="Enter password" required autofocus autocomplete="current-password">
                            <button type="button" class="studio-pass-toggle" id="togglePasskeyBtn" aria-label="Show or hide password">
                                @include('frontend.partials.icon', ['name' => 'eye'])
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-hero-primary studio-unlock-btn" @if (!$passkeyConfigured) disabled @endif>
                        <span>Unlock Demo Studio</span>
                        <span class="btn-hero-circle" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                        </span>
                    </button>
                </form>

                <div class="studio-unlock-footer">
                    <a href="{{ route('frontend.projects') }}">&larr; Back to Public Projects Showcase</a>
                </div>
            </div>
        </main>
    </div>

    <script src="{{ asset('frontendassets/js/frontend.js') }}?v={{ filemtime(public_path('frontendassets/js/frontend.js')) }}" defer></script>
    <script>
        document.getElementById('togglePasskeyBtn')?.addEventListener('click', () => {
            const input = document.getElementById('studioPassword');
            if (!input) return;
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    </script>
</body>

</html>
