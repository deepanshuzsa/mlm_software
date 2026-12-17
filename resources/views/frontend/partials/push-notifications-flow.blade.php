@php
    $pushSteps = [
        [
            'step' => 'Step 01',
            'tone' => 'blue',
            'icon' => 'edit',
            'title' => 'Create Notice',
            'text' => 'Compose title, payout summary, and deep-link route in admin.',
            'rule' => 'Admin Composer',
        ],
        [
            'step' => 'Step 02',
            'tone' => 'purple',
            'icon' => 'users',
            'title' => 'Target Audience',
            'text' => 'Select all opted-in members, leg leaders, or rank tiers.',
            'rule' => 'Smart Segments',
        ],
        [
            'step' => 'Step 03',
            'tone' => 'blue',
            'icon' => 'broadcast',
            'title' => 'Instant Dispatch',
            'text' => 'Push engine delivers alerts directly to eligible devices.',
            'rule' => 'FCM + Web Push',
        ],
        [
            'step' => 'Step 04',
            'tone' => 'purple',
            'icon' => 'bell',
            'title' => 'Grouped Tray',
            'text' => 'Native Android grouping with 1-tap jump into wallet or rank.',
            'rule' => 'Deep Linked',
        ],
    ];
@endphp

<div class="push-flow-wrapper reveal" id="howPushWorks">
    <div class="sol-ref-heading text-center" style="margin-bottom:24px;">
        <span class="sol-ref-eyebrow">
            @include('frontend.partials.icon', ['name' => 'broadcast'])
            <span>Android &amp; Web Push Delivery</span>
        </span>
        <h3>Website Notification <span class="hero-gradient-text">Dispatch Flow.</span></h3>
        <p>Automated dispatch from admin announcement to grouped native member alerts.</p>
    </div>

    <div class="premium-4-grid">
        @foreach ($pushSteps as $ps)
            <article class="sol-glass-card premium-widget-card tone-{{ $ps['tone'] }}">
                <div class="mlm-type-top">
                    <span class="icon-squircle-3d tone-{{ $ps['tone'] }}">
                        @include('frontend.partials.icon', ['name' => $ps['icon']])
                    </span>
                    <span class="sol-pill-badge sm">{{ $ps['step'] }}</span>
                </div>
                <div class="mlm-type-body">
                    <h3>{{ $ps['title'] }}</h3>
                    <p>{{ $ps['text'] }}</p>
                </div>
                <div class="pw-foot">
                    <span class="mlm-type-rule">{{ $ps['rule'] }}</span>
                    <span class="inner-tag-pill">Ready</span>
                </div>
            </article>
        @endforeach
    </div>

    <div class="inner-flow-pill" style="margin-top:20px;">
        <div class="inner-flow-pill-left">
            <span class="icon-squircle-3d tone-blue">@include('frontend.partials.icon', ['name' => 'shield'])</span>
            <div>
                <strong>Delivery Compatibility &amp; Opt-In Privacy</strong>
                <small>Notifications appear in supported Android &amp; web browsers under site identity based on user permissions.</small>
            </div>
        </div>
        <span class="inner-tag-pill">Opt-In Safe</span>
    </div>
</div>
