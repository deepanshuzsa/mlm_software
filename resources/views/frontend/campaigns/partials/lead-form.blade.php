<style>
    .lead-card {
        background:
            radial-gradient(circle at 18% 8%, rgba(37, 99, 235, 0.08), transparent 34%),
            #eef2f7;
        border: 1px solid #dbe6f5;
        border-radius: 26px;
        padding: 28px 24px 24px;
        box-shadow: 0 22px 55px rgba(15, 23, 42, 0.08);
    }
    .lead-logo-wrap {
        display: flex;
        justify-content: center;
        margin-bottom: 14px;
    }
    .lead-logo-wrap img {
        height: 74px;
        width: auto;
        object-fit: contain;
    }
    .lead-head {
        text-align: center;
        margin-bottom: 20px;
    }
    .lead-head h2 {
        margin: 0;
        color: #0b1220;
        font-size: 1.55rem;
        line-height: 1.2;
        font-weight: 800;
        letter-spacing: -0.02em;
    }
    .lead-head p {
        margin: 10px 0 0;
        color: #607089;
        font-size: 0.88rem;
        line-height: 1.55;
    }
    .lead-form {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .lead-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
    }
    .lead-input,
    .lead-textarea {
        width: 100%;
        border: 1px solid #d5e1f0;
        border-radius: 14px;
        padding: 13px 15px;
        color: #0b1220;
        background: #ffffff;
        font-size: 0.9rem;
        outline: none;
        transition: border-color 180ms ease, box-shadow 180ms ease;
    }
    .lead-input::placeholder,
    .lead-textarea::placeholder {
        color: #8392a7;
    }
    .lead-input:focus,
    .lead-textarea:focus {
        border-color: #38bdf8;
        box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.22);
    }
    .lead-textarea {
        resize: vertical;
        min-height: 92px;
        line-height: 1.5;
    }
    .lead-submit-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        width: 100%;
        min-height: 48px;
        margin-top: 4px;
        border: none;
        border-radius: 999px;
        padding: 12px 20px;
        font-size: 0.94rem;
        font-weight: 800;
        color: #ffffff;
        background: linear-gradient(135deg, #f3be42 0%, #d89419 100%);
        box-shadow: 0 14px 30px rgba(217, 148, 25, 0.28);
        transition: transform 180ms ease, box-shadow 180ms ease;
    }
    .lead-submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 18px 34px rgba(217, 148, 25, 0.36);
    }
    .lead-alert-success {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
        border-radius: 12px;
        padding: 11px 14px;
        font-size: 0.86rem;
        font-weight: 600;
        margin-bottom: 14px;
    }
    .lead-alert-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
        border-radius: 12px;
        padding: 11px 14px;
        font-size: 0.84rem;
        font-weight: 600;
        margin-bottom: 14px;
    }
    .lead-field-error {
        display: block;
        color: #dc2626;
        font-size: 0.76rem;
        font-weight: 600;
        margin-top: 4px;
        padding-left: 4px;
    }
    .lead-secure-note {
        margin: 8px 0 0;
        text-align: center;
        color: #607089;
        font-size: 0.82rem;
        line-height: 1.5;
    }
    @media (max-width: 600px) {
        .lead-grid-3 {
            grid-template-columns: 1fr;
        }
        .lead-card {
            padding: 24px 18px 20px;
        }
    }
</style>

<div id="lead-form-card" class="lead-card">
    <div class="lead-logo-wrap">
        <img src="{{ asset('logo/logo.png') }}" alt="{{ config('app.name', 'MLM Software') }}">
    </div>

    <div class="lead-head">
        <h2>Share Your Requirement</h2>
        <p>
            Tell us about your business or software requirements and our team will connect with you shortly.
        </p>
    </div>

    @if (session('lead_success'))
        <div class="lead-alert-success">
            &#10003; {{ session('lead_success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="lead-alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('campaign.lead.store') }}" method="POST" class="lead-form">
        @csrf
        <input type="hidden" name="user_id" value="{{ $profile['member_code'] ?? '' }}">
        <input type="hidden" name="campaign" value="{{ $campaign['slug'] ?? 'direct' }}">

        <div>
            <input
                class="lead-input"
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="Full Name"
                required
            >
            @error('name')
                <span class="lead-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <input
                class="lead-input"
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Email"
                required
            >
            @error('email')
                <span class="lead-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <input
                class="lead-input"
                type="text"
                name="mobile"
                value="{{ old('mobile') }}"
                placeholder="Mobile"
                required
                onkeypress="return event.charCode >= 48 && event.charCode <= 57"
            >
            @error('mobile')
                <span class="lead-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="lead-grid-3">
            <div>
                <input
                    class="lead-input"
                    type="text"
                    name="city"
                    value="{{ old('city') }}"
                    placeholder="City"
                >
            </div>
            <div>
                <input
                    class="lead-input"
                    type="text"
                    name="state"
                    value="{{ old('state') }}"
                    placeholder="State"
                >
            </div>
            <div>
                <input
                    class="lead-input"
                    type="text"
                    name="country"
                    value="{{ old('country', 'India') }}"
                    placeholder="Country"
                >
            </div>
        </div>

        <div>
            <textarea
                class="lead-textarea"
                name="requirement"
                placeholder="Write your requirement (e.g. Custom billing & inventory software, web portal, mobile app...)"
                required
            >{{ old('requirement') }}</textarea>
            @error('requirement')
                <span class="lead-field-error">{{ $message }}</span>
            @enderror
        </div>

        <button class="lead-submit-btn" type="submit">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="22" y1="2" x2="11" y2="13"></line>
                <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
            </svg>
            <span>Submit Details</span>
        </button>

        <p class="lead-secure-note">
            Your details are kept confidential and used only to respond to your inquiry.
        </p>
    </form>
</div>
