@extends('frontend.campaigns.layout')

@section('title', ($campaign['title'] ?? 'Campaign One') . ' - ' . $profile['name'])
@section('description', 'Verified partner spotlight for ' . $profile['name'] . ' (' . $profile['member_code'] . ')')

@push('styles')
<style>
    .c1-shell {
        min-height: 100vh;
        background:
            radial-gradient(circle at 8% 0%, rgba(37, 99, 235, 0.08), transparent 30%),
            radial-gradient(circle at 88% 4%, rgba(6, 182, 212, 0.07), transparent 28%),
            linear-gradient(180deg, #ffffff 0%, #f8fbff 44%, #ffffff 100%);
        color: #0b1220;
        padding: 32px 16px 56px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .c1-wrap {
        width: 100%;
        max-width: 1040px;
    }
    .c1-top-strip {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }
    .c1-brand-pill {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #ffffff;
        border: 1px solid #dbe6f5;
        padding: 8px 14px;
        border-radius: 999px;
        font-size: 0.85rem;
        font-weight: 700;
        color: #0b1220;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.04);
    }
    .c1-verified-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 700;
    }
    .c1-card-main {
        background: #ffffff;
        border: 1px solid #dbe6f5;
        border-radius: 26px;
        box-shadow: 0 24px 65px rgba(37, 99, 235, 0.09);
        overflow: hidden;
    }
    .c1-hero {
        padding: 34px 32px;
        background:
            radial-gradient(circle at 92% 10%, rgba(124, 58, 237, 0.08), transparent 36%),
            linear-gradient(135deg, #f8fbff 0%, #eef6ff 100%);
        border-bottom: 1px solid #dbe6f5;
        display: grid;
        grid-template-columns: 1.35fr 0.9fr;
        gap: 26px;
        align-items: center;
    }
    .c1-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #eef6ff;
        border: 1px solid #c8d8ef;
        color: #1d4ed8;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 800;
        letter-spacing: 0.05em;
        margin-bottom: 14px;
    }
    .c1-title {
        font-size: clamp(1.7rem, 3.1vw, 2.3rem);
        font-weight: 800;
        line-height: 1.2;
        margin: 0 0 10px 0;
        letter-spacing: -0.025em;
        color: #0b1220;
    }
    .c1-subtitle {
        color: #42526b;
        font-size: 0.96rem;
        line-height: 1.65;
        margin: 0;
    }
    .c1-identity-box {
        background: #ffffff;
        border: 1px solid #dbe6f5;
        border-radius: 20px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
    }
    .c1-avatar {
        width: 66px;
        height: 66px;
        border-radius: 18px;
        background: linear-gradient(135deg, #2563eb 0%, #4f46e5 46%, #7c3aed 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.55rem;
        font-weight: 800;
        flex-shrink: 0;
        box-shadow: 0 10px 24px rgba(37, 99, 235, 0.25);
    }
    .c1-body {
        padding: 30px 32px;
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        gap: 24px;
    }
    .c1-stats-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }
    .c1-stat-tile {
        background: #f8fbff;
        border: 1px solid #dbe6f5;
        border-radius: 16px;
        padding: 16px 18px;
    }
    .c1-stat-label {
        font-size: 0.74rem;
        font-weight: 700;
        color: #607089;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .c1-stat-val {
        font-size: 1.05rem;
        font-weight: 800;
        color: #0b1220;
        word-break: break-word;
    }
    .c1-cta-panel {
        background: #f8fbff;
        border: 1px solid #dbe6f5;
        border-radius: 20px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 18px;
    }
    .c1-copy-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        background: #ffffff;
        border: 1px solid #dbe6f5;
        border-radius: 12px;
        padding: 8px 10px 8px 14px;
    }
    .c1-copy-url {
        font-size: 0.82rem;
        color: #24334d;
        font-weight: 600;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .c1-btn-copy {
        background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
        color: #ffffff;
        border: none;
        border-radius: 9px;
        padding: 9px 14px;
        font-size: 0.8rem;
        font-weight: 700;
        flex-shrink: 0;
    }
    .c1-btn-row {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    .c1-btn-primary {
        flex: 1;
        min-width: 150px;
        text-align: center;
        background: linear-gradient(135deg, #2563eb 0%, #4f46e5 46%, #7c3aed 100%);
        color: #ffffff;
        border-radius: 12px;
        padding: 13px 18px;
        font-size: 0.9rem;
        font-weight: 700;
        box-shadow: 0 12px 26px rgba(37, 99, 235, 0.22);
    }
    .c1-btn-ghost {
        flex: 1;
        min-width: 150px;
        text-align: center;
        background: #ffffff;
        border: 1px solid #c8d8ef;
        color: #0b1220;
        border-radius: 12px;
        padding: 13px 18px;
        font-size: 0.9rem;
        font-weight: 700;
    }
    @media (max-width: 820px) {
        .c1-hero, .c1-body {
            grid-template-columns: 1fr;
            padding: 24px 20px;
        }
        .c1-stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="c1-shell">
    <div class="c1-wrap">
        <div class="c1-top-strip">
            <a href="{{ route('frontend.home') }}" class="c1-brand-pill">
                <img src="{{ asset('logo/logo.png') }}" alt="{{ config('app.name') }}" style="width: 24px; height: 24px; object-fit: contain;">
                <span>{{ config('app.name', 'MLM Software') }}</span>
            </a>

            <span class="c1-verified-pill">
                <span>&#10003;</span>
                Verified Campaign Partner
            </span>
        </div>

        <div class="c1-card-main">
            <div class="c1-hero">
                <div>
                    <div class="c1-tag">
                        {{ strtoupper($campaign['badge'] ?? 'CAMPAIGN ONE') }}
                    </div>
                    <h1 class="c1-title">
                        {{ $profile['name'] }} &mdash; Official Campaign One Hub
                    </h1>
                    <p class="c1-subtitle">
                        Welcome to the verified partner page of <strong style="color: #0b1220;">{{ $profile['name'] }}</strong>
                        @if (!empty($profile['company_name']))
                            from <strong style="color: #1d4ed8;">{{ $profile['company_name'] }}</strong>.
                        @endif
                        Connect directly using verified Member ID <strong style="color: #4f46e5;">{{ $profile['member_code'] }}</strong>.
                    </p>
                </div>

                <div class="c1-identity-box">
                    <div class="c1-avatar" style="overflow: hidden;">
                        @if (!empty($profile['avatar_url']))
                            <img src="{{ $profile['avatar_url'] }}" alt="{{ $profile['name'] }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            {{ $profile['initials'] }}
                        @endif
                    </div>
                    <div style="min-width: 0;">
                        <div style="font-size: 1.15rem; font-weight: 800; color: #0b1220;">
                            {{ $profile['name'] }}
                        </div>
                        <div style="font-size: 0.84rem; color: #607089; margin-top: 4px;">
                            &#64;{{ $profile['username'] }}
                        </div>
                        <div style="display: inline-block; margin-top: 8px; background: #eef6ff; color: #1d4ed8; border: 1px solid #dbe6f5; border-radius: 8px; padding: 3px 10px; font-size: 0.78rem; font-weight: 700;">
                            ID: {{ $profile['member_code'] }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="c1-body" style="align-items: start;">
                <div style="display: flex; flex-direction: column; gap: 20px;">
                    <div class="c1-stats-grid">
                        <div class="c1-stat-tile">
                            <div class="c1-stat-label">Member ID</div>
                            <div class="c1-stat-val" style="color: #1d4ed8;">{{ $profile['member_code'] }}</div>
                        </div>
                        <div class="c1-stat-tile">
                            <div class="c1-stat-label">{{ !empty($profile['company_name']) ? 'Organization' : 'Verified Mobile' }}</div>
                            <div class="c1-stat-val">{{ $profile['company_name'] ?: ($profile['mobile_masked'] ?: 'Verified') }}</div>
                        </div>
                        @if ($profile['downline'] !== null)
                            <div class="c1-stat-tile">
                                <div class="c1-stat-label">Downline Network</div>
                                <div class="c1-stat-val" style="color: #059669;">{{ $profile['downline'] }} Members</div>
                            </div>
                        @else
                            <div class="c1-stat-tile">
                                <div class="c1-stat-label">Verified Email</div>
                                <div class="c1-stat-val">{{ $profile['email_masked'] ?: 'Verified Member' }}</div>
                            </div>
                        @endif
                        <div class="c1-stat-tile">
                            <div class="c1-stat-label">Registered Since</div>
                            <div class="c1-stat-val">{{ $profile['joined_at'] }}</div>
                        </div>
                        @if ($profile['downline'] !== null && !empty($profile['email_masked']))
                            <div class="c1-stat-tile" style="grid-column: 1 / -1;">
                                <div class="c1-stat-label">Verified Email</div>
                                <div class="c1-stat-val">{{ $profile['email_masked'] }}</div>
                            </div>
                        @endif
                    </div>

                    <div class="c1-cta-panel">
                        <div>
                            <h2 style="font-size: 1.18rem; font-weight: 800; margin: 0 0 8px 0; color: #0b1220;">
                                Partner Campaign Link
                            </h2>
                            <p style="font-size: 0.88rem; color: #607089; line-height: 1.6; margin: 0;">
                                Copy or share this direct Campaign One URL for {{ $profile['name'] }}.
                            </p>
                        </div>

                        <div class="c1-copy-row">
                            <span class="c1-copy-url">{{ $profile['profile_url'] }}</span>
                            <button
                                type="button"
                                class="c1-btn-copy"
                                onclick="navigator.clipboard.writeText('{{ $profile['profile_url'] }}'); this.textContent='Copied!'; setTimeout(() => this.textContent='Copy Link', 2000);"
                            >
                                Copy Link
                            </button>
                        </div>

                        <div class="c1-btn-row">
                            <a href="#lead-form-card" class="c1-btn-primary">
                                Submit Details
                            </a>
                            <a href="https://wa.me/+919058521613" target="_blank" rel="noopener noreferrer" class="c1-btn-ghost">
                                WhatsApp Support
                            </a>
                        </div>
                    </div>
                </div>

                <div>
                    @include('frontend.campaigns.partials.lead-form')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
