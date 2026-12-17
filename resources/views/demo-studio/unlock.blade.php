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

<body class="saas-body admin-demo-body">
    @include('frontend.partials.svg-defs')

    <div class="admin-demo-shell studio-unlock-shell">
        @include('frontend.partials.section-bg', ['tone' => 'purple'])

        <main class="container studio-unlock-wrap">
            <div class="sol-glass-card studio-unlock-card">
                <div class="studio-unlock-brand">
                    <span class="brand-mark" aria-hidden="true">
                        <svg width="38" height="34" viewBox="0 0 42 36" fill="none">
                            <defs>
                                <linearGradient id="unlockBrandGrad" x1="0" y1="36" x2="42" y2="0" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#087BFF" />
                                    <stop offset="52%" stop-color="#1649E8" />
                                    <stop offset="100%" stop-color="#7200E8" />
                                </linearGradient>
                            </defs>
                            <path d="M15.8 3.5C16.5 2 18.6 2 19.3 3.5L29.6 28.4C30.2 29.8 29.1 31.4 27.6 31.4H23.7C22.7 31.4 21.8 30.8 21.4 29.9L19.9 26.1H11.9L10.4 29.9C10 30.8 9.1 31.4 8.1 31.4H4.3C2.8 31.4 1.7 29.8 2.3 28.4L12.6 3.5H15.8ZM13.7 20.8H18.1L15.9 14.6L13.7 20.8Z" fill="url(#unlockBrandGrad)" />
                            <rect x="32.5" y="12.2" width="5.6" height="19.2" rx="2.8" fill="url(#unlockBrandGrad)" />
                            <circle cx="35.3" cy="5.8" r="3.2" fill="url(#unlockBrandGrad)" />
                        </svg>
                    </span>
                    <span class="admin-shield-pill">
                        @include('frontend.partials.icon', ['name' => 'shield'])
                        <span>Private Demo Studio</span>
                    </span>
                </div>

                <h1>Unlock <span class="hero-gradient-text">Demo Studio.</span></h1>
                <p>Enter your private studio passkey to add, edit, upload screenshots, and publish MLM software demos directly to the public Projects showcase.</p>

                @if (session('status'))
                    <div class="admin-toast is-success" style="margin-bottom:14px;">{{ session('status') }}</div>
                @endif

                @if (!$passkeyConfigured)
                    <div class="admin-form-errors">
                        Server configuration required: add <code>DEMO_MANAGER_PASSKEY</code> inside <code>.env</code> to enable passkey unlock.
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
                        <label for="studioPasskey">Studio Passkey</label>
                        <div class="studio-pass-wrap">
                            <input type="password" id="studioPasskey" name="passkey"
                                placeholder="Enter your private passkey" required autofocus autocomplete="current-password">
                            <button type="button" class="studio-pass-toggle" id="togglePasskeyBtn" aria-label="Show or hide passkey">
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

    <script>
        document.getElementById('togglePasskeyBtn')?.addEventListener('click', () => {
            const input = document.getElementById('studioPasskey');
            if (!input) return;
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    </script>
</body>

</html>
