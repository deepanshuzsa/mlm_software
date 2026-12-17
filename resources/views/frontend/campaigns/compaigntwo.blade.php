@extends('frontend.campaigns.layout')

@section('title', ($campaign['title'] ?? 'Campaign Two') . ' - ' . $profile['name'])
@section('description', 'Campaign Two growth showcase for ' . $profile['name'])

@push('styles')
<style>
    .c2-shell {
        background:
            radial-gradient(circle at 8% 0%, rgba(37, 99, 235, 0.08), transparent 30%),
            radial-gradient(circle at 88% 4%, rgba(6, 182, 212, 0.07), transparent 28%),
            linear-gradient(180deg, #ffffff 0%, #f8fbff 44%, #ffffff 100%);
        color: #0b1220;
        padding: 36px 16px 28px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .c2-container {
        width: 100%;
        max-width: 1020px;
        display: grid;
        grid-template-columns: 340px 1fr;
        gap: 24px;
        align-items: stretch;
    }
    .c2-profile-card {
        background: #ffffff;
        border: 1px solid #dbe6f5;
        border-radius: 26px;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(37, 99, 235, 0.08);
        display: flex;
        flex-direction: column;
    }
    .c2-profile-banner {
        height: 104px;
        background: linear-gradient(135deg, #2563eb 0%, #4f46e5 46%, #7c3aed 100%);
        padding: 16px;
        display: flex;
        justify-content: flex-end;
        align-items: flex-start;
    }
    .c2-profile-inner {
        padding: 0 24px 26px;
        text-align: center;
    }
    .c2-avatar {
        width: 88px;
        height: 88px;
        margin: -44px auto 14px;
        border-radius: 24px;
        border: 4px solid #ffffff;
        background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        font-weight: 800;
        box-shadow: 0 12px 26px rgba(37, 99, 235, 0.25);
    }
    .c2-right-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 26px;
        padding: 32px;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.05);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 24px;
    }
    .c2-detail-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }
    .c2-detail-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 16px;
    }
    .c2-share-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        border-radius: 14px;
        padding: 10px 12px 10px 16px;
    }
    @media (max-width: 860px) {
        .c2-container {
            grid-template-columns: 1fr;
        }
        .c2-detail-list {
            grid-template-columns: 1fr;
        }
        .c2-right-card {
            padding: 24px 20px;
        }
    }
</style>
@endpush

@section('content')
<div class="c2-shell">
    <div class="c2-container">
        {{-- Left Sticky Partner Card --}}
        <aside class="c2-profile-card">
            <div class="c2-profile-banner">
                <span style="background: rgba(255, 255, 255, 0.18); color: #ffffff; border: 1px solid rgba(255, 255, 255, 0.28); padding: 4px 10px; border-radius: 999px; font-size: 0.72rem; font-weight: 700;">
                    &#10003; Verified
                </span>
            </div>

            <div class="c2-profile-inner">
                <div class="c2-avatar" style="overflow: hidden;">
                    @if (!empty($profile['avatar_url']))
                        <img src="{{ $profile['avatar_url'] }}" alt="{{ $profile['name'] }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        {{ $profile['initials'] }}
                    @endif
                </div>

                <h1 style="font-size: 1.4rem; font-weight: 800; color: #0f172a; margin: 0;">
                    {{ $profile['name'] }}
                </h1>
                <div style="font-size: 0.85rem; color: #059669; font-weight: 700; margin-top: 4px;">
                    &#64;{{ $profile['username'] }}
                </div>

                <div style="display: inline-block; margin-top: 12px; background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 5px 12px; border-radius: 8px; font-size: 0.8rem; font-weight: 800;">
                    Member ID: {{ $profile['member_code'] }}
                </div>

                <div style="margin-top: 22px; padding-top: 18px; border-top: 1px solid #f1f5f9; display: flex; justify-content: space-around;">
                    @if ($profile['downline'] !== null)
                        <div>
                            <div style="font-size: 1.3rem; font-weight: 800; color: #059669;">{{ $profile['downline'] }}</div>
                            <div style="font-size: 0.75rem; color: #64748b; font-weight: 600;">Downline Team</div>
                        </div>
                    @else
                        <div>
                            <div style="font-size: 0.96rem; font-weight: 800; color: #059669; padding-top: 4px;">{{ $profile['mobile_masked'] ?: 'Active' }}</div>
                            <div style="font-size: 0.75rem; color: #64748b; font-weight: 600;">{{ $profile['mobile_masked'] ? 'Mobile' : 'Status' }}</div>
                        </div>
                    @endif
                    <div style="width: 1px; background: #e2e8f0;"></div>
                    <div>
                        <div style="font-size: 0.92rem; font-weight: 800; color: #0f172a; padding-top: 4px;">{{ $profile['joined_at'] }}</div>
                        <div style="font-size: 0.75rem; color: #64748b; font-weight: 600;">Member Since</div>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Right Campaign Two Showcase --}}
        <main class="c2-right-card">
            <div>
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; margin-bottom: 14px;">
                    <span style="background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; border-radius: 999px; padding: 5px 14px; font-size: 0.76rem; font-weight: 800; letter-spacing: 0.04em;">
                        {{ strtoupper($campaign['badge'] ?? 'CAMPAIGN TWO') }}
                    </span>
                    <a href="{{ route('frontend.home') }}" style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.82rem; font-weight: 700; color: #475569;">
                        <img src="{{ asset('logo/logo.png') }}" alt="{{ config('app.name') }}" style="width: 22px; height: 22px; object-fit: contain;">
                        {{ config('app.name') }}
                    </a>
                </div>

                <h2 style="font-size: clamp(1.45rem, 2.5vw, 1.95rem); font-weight: 800; color: #0f172a; margin: 0 0 10px 0; line-height: 1.25;">
                    Partner Growth Campaign &mdash; {{ $profile['name'] }}
                </h2>

                <p style="color: #475569; font-size: 0.94rem; line-height: 1.65; margin: 0;">
                    You are viewing the Campaign Two presentation page for registered partner <strong>{{ $profile['name'] }}</strong>. Review verified member information below or connect directly.
                </p>
            </div>

            <div class="c2-detail-list">
                <div class="c2-detail-box">
                    <div style="font-size: 0.74rem; color: #64748b; font-weight: 700; text-transform: uppercase;">Member Name</div>
                    <div style="font-size: 0.96rem; font-weight: 800; color: #0f172a; margin-top: 4px;">{{ $profile['name'] }}</div>
                </div>
                <div class="c2-detail-box">
                    <div style="font-size: 0.74rem; color: #64748b; font-weight: 700; text-transform: uppercase;">{{ !empty($profile['company_name']) ? 'Company' : 'Verified Mobile' }}</div>
                    <div style="font-size: 0.96rem; font-weight: 800; color: #0f172a; margin-top: 4px;">{{ $profile['company_name'] ?: ($profile['mobile_masked'] ?: config('app.name')) }}</div>
                </div>
                <div class="c2-detail-box">
                    <div style="font-size: 0.74rem; color: #64748b; font-weight: 700; text-transform: uppercase;">Member ID</div>
                    <div style="font-size: 0.96rem; font-weight: 800; color: #059669; margin-top: 4px;">{{ $profile['member_code'] }}</div>
                </div>
                <div class="c2-detail-box">
                    <div style="font-size: 0.74rem; color: #64748b; font-weight: 700; text-transform: uppercase;">Verified Email</div>
                    <div style="font-size: 0.96rem; font-weight: 800; color: #0f172a; margin-top: 4px;">{{ $profile['email_masked'] ?: 'Verified Partner' }}</div>
                </div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 12px;">
                <div class="c2-share-bar">
                    <span style="font-size: 0.84rem; font-weight: 600; color: #065f46; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                        {{ $profile['profile_url'] }}
                    </span>
                    <button
                        type="button"
                        style="background: #065f46; color: #ffffff; border: none; border-radius: 9px; padding: 8px 14px; font-size: 0.8rem; font-weight: 700; flex-shrink: 0;"
                        onclick="navigator.clipboard.writeText('{{ $profile['profile_url'] }}'); this.textContent='Copied!'; setTimeout(() => this.textContent='Copy Link', 2000);"
                    >
                        Copy Link
                    </button>
                </div>

                <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                    <a href="#lead-form-card" style="flex: 1; min-width: 150px; text-align: center; background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%); color: #ffffff; border-radius: 12px; padding: 13px 18px; font-size: 0.9rem; font-weight: 700;">
                        Submit Details
                    </a>
                    <a href="https://wa.me/+919058521613" target="_blank" rel="noopener noreferrer" style="flex: 1; min-width: 150px; text-align: center; background: #f8fafc; border: 1px solid #cbd5e1; color: #0f172a; border-radius: 12px; padding: 13px 18px; font-size: 0.9rem; font-weight: 700;">
                        Chat on WhatsApp
                    </a>
                </div>
            </div>
        </main>
    </div>
</div>
<div style="background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%); padding: 0 16px 56px; display: flex; justify-content: center;">
    <div style="width: 100%; max-width: 540px;">
        @include('frontend.campaigns.partials.lead-form')
    </div>
</div>
@endsection
