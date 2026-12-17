@extends('frontend.campaigns.layout')

@section('title', '404 - User or Page Not Found')
@section('description', 'The requested user profile or page could not be found.')

@section('content')
<div style="min-height: 100vh; background: radial-gradient(circle at 20% 20%, rgba(37, 99, 235, 0.08), transparent 40%), #f8fafc; display: flex; align-items: center; justify-content: center; padding: 24px 16px;">
    <div style="width: 100%; max-width: 480px; background: #ffffff; border: 1px solid #dbe6f5; border-radius: 26px; padding: 40px 28px; text-align: center; box-shadow: 0 24px 60px rgba(15, 23, 42, 0.08);">
        <div style="width: 78px; height: 78px; border-radius: 22px; background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; display: inline-flex; align-items: center; justify-content: center; font-size: 1.75rem; font-weight: 800; margin-bottom: 18px;">
            404
        </div>

        <div style="display: inline-block; background: #eef6ff; color: #1d4ed8; border-radius: 999px; padding: 5px 14px; font-size: 0.76rem; font-weight: 800; letter-spacing: 0.04em; margin-bottom: 12px;">
            USER OR PAGE NOT FOUND
        </div>

        <h1 style="font-size: 1.65rem; font-weight: 800; color: #0b1220; margin: 0 0 10px 0;">
            Registered User Not Found
        </h1>

        <p style="color: #607089; font-size: 0.94rem; line-height: 1.65; margin: 0 0 24px 0;">
            The member profile or campaign link you opened is not registered in our system, or the page does not exist.
        </p>

        <div style="display: flex; flex-wrap: wrap; gap: 10px; justify-content: center;">
            <a href="{{ route('frontend.home') }}" style="background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%); color: #ffffff; padding: 12px 22px; border-radius: 12px; font-size: 0.9rem; font-weight: 700;">
                Back to Homepage
            </a>
            <a href="{{ route('frontend.contact') }}" style="background: #f1f5f9; color: #0f172a; border: 1px solid #cbd5e1; padding: 12px 22px; border-radius: 12px; font-size: 0.9rem; font-weight: 700;">
                Contact Support
            </a>
        </div>
    </div>
</div>
@endsection
