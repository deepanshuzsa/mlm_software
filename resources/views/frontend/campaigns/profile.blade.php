@extends('frontend.campaigns.layout')

@section('title', $profile['name'] . ' - Partner Pass')
@section('description', 'Verified member card for ' . $profile['name'])

@section('content')
<div style="min-height: 100vh; background: radial-gradient(circle at 8% 0%, rgba(37, 99, 235, 0.08), transparent 30%), linear-gradient(180deg, #ffffff 0%, #f8fbff 44%, #ffffff 100%); padding: 32px 16px 56px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 28px;">
    <div style="width: 100%; max-width: 720px; background: #ffffff; border: 1px solid #dbe6f5; border-radius: 26px; overflow: hidden; box-shadow: 0 24px 60px rgba(15, 23, 42, 0.08);">
        <div style="height: 112px; background: linear-gradient(135deg, #0b1220 0%, #2563eb 65%, #4f46e5 100%); padding: 18px 24px; display: flex; justify-content: space-between; align-items: flex-start;">
            <a href="{{ route('frontend.home') }}" style="display: inline-flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.14); color: #ffffff; padding: 5px 12px; border-radius: 999px; font-size: 0.78rem; font-weight: 700;">
                <img src="{{ asset('logo/logo.png') }}" alt="{{ config('app.name') }}" style="width: 18px; height: 18px; object-fit: contain;">
                <span>{{ config('app.name') }}</span>
            </a>
            <span style="background: rgba(16, 185, 129, 0.2); border: 1px solid rgba(110, 231, 183, 0.4); color: #a7f3d0; padding: 5px 12px; border-radius: 999px; font-size: 0.76rem; font-weight: 700;">
                &#10003; Verified Partner
            </span>
        </div>

        <div style="padding: 0 28px 28px;">
            <div style="display: flex; align-items: flex-end; justify-content: space-between; flex-wrap: wrap; gap: 16px; padding-top: 14px;">
                <div style="display: flex; align-items: flex-end; gap: 16px; flex-wrap: wrap;">
                    <div style="width: 88px; height: 88px; margin-top: -58px; border-radius: 22px; border: 4px solid #ffffff; background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%); color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 1.85rem; font-weight: 800; box-shadow: 0 12px 26px rgba(37, 99, 235, 0.25); overflow: hidden;">
                        @if (!empty($profile['avatar_url']))
                            <img src="{{ $profile['avatar_url'] }}" alt="{{ $profile['name'] }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            {{ $profile['initials'] }}
                        @endif
                    </div>
                    <div>
                        <h1 style="font-size: 1.55rem; font-weight: 800; color: #0b1220; margin: 0;">{{ $profile['name'] }}</h1>
                        <div style="font-size: 0.86rem; color: #2563eb; font-weight: 700; margin-top: 4px;">
                            &#64;{{ $profile['username'] }} &bull; ID: {{ $profile['member_code'] }}
                        </div>
                    </div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; margin-top: 24px;">
                @if (!empty($profile['company_name']))
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px;">
                        <div style="font-size: 0.74rem; color: #64748b; font-weight: 700;">COMPANY</div>
                        <div style="font-size: 0.96rem; font-weight: 800; color: #0f172a; margin-top: 4px;">{{ $profile['company_name'] }}</div>
                    </div>
                @endif
                @if ($profile['downline'] !== null)
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px;">
                        <div style="font-size: 0.74rem; color: #64748b; font-weight: 700;">DOWNLINE</div>
                        <div style="font-size: 0.96rem; font-weight: 800; color: #059669; margin-top: 4px;">{{ $profile['downline'] }} Members</div>
                    </div>
                @elseif (!empty($profile['mobile_masked']))
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px;">
                        <div style="font-size: 0.74rem; color: #64748b; font-weight: 700;">MOBILE</div>
                        <div style="font-size: 0.96rem; font-weight: 800; color: #059669; margin-top: 4px;">{{ $profile['mobile_masked'] }}</div>
                    </div>
                @endif
                @if (!empty($profile['email_masked']))
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px;">
                        <div style="font-size: 0.74rem; color: #64748b; font-weight: 700;">EMAIL</div>
                        <div style="font-size: 0.96rem; font-weight: 800; color: #0f172a; margin-top: 4px;">{{ $profile['email_masked'] }}</div>
                    </div>
                @endif
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px;">
                    <div style="font-size: 0.74rem; color: #64748b; font-weight: 700;">JOINED ON</div>
                    <div style="font-size: 0.96rem; font-weight: 800; color: #0f172a; margin-top: 4px;">{{ $profile['joined_at'] }}</div>
                </div>
            </div>

            <div style="margin-top: 22px; display: flex; flex-direction: column; gap: 10px;">
                <div style="font-size: 0.8rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Active Campaign Pages</div>
                @foreach (config('campaigns', []) as $camp)
                    <a href="{{ url('/' . $camp['slug'] . '/' . $profile['username']) }}" style="display: flex; align-items: center; justify-content: space-between; padding: 12px 16px; border: 1px solid #dbe6f5; border-radius: 12px; background: #f8fbff; font-weight: 700; color: #1d4ed8; font-size: 0.9rem;">
                        <span>{{ $camp['title'] }}</span>
                        <span>/{{ $camp['slug'] }}/{{ $profile['username'] }} &rarr;</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div style="width: 100%; max-width: 540px;">
        @include('frontend.campaigns.partials.lead-form')
    </div>
</div>
@endsection
