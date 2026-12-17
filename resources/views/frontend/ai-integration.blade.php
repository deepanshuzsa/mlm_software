@extends('frontend.layouts.app')

@section('title', 'AI Integration Built for Your MLM Software | Navigation, Form, Chat, Plan & Voice')
@section('description', 'Explore AI-powered assistance for platform navigation, form completion, member information, MLM plan explanations, and voice-based interaction. Purpose-built modules for your MLM platform.')
@section('image', asset('uploads/P1778757788.jpg'))

@section('content')
    @include('frontend.partials.inner-hero', [
        'heroId' => 'aiPageHeroTitle',
        'visual' => 'ecosystem',
        'breadcrumbs' => [
            ['label' => 'Home', 'url' => route('frontend.home')],
            ['label' => 'AI Integration'],
        ],
        'badgeIcon' => 'ai',
        'badge' => 'Dedicated AI Capability Suite',
        'titleHtml' => 'AI Integration Built for Your<br><span class="hero-gradient-text">MLM Platform.</span>',
        'lead' => 'Explore AI-powered assistance for platform navigation, form completion, member information, MLM plan explanations, push alerts, and voice interaction engineered around real MLM workflows.',
        'primaryBtn' => ['label' => 'Book Free AI Demo', 'href' => '#demoModal', 'modal' => true],
        'secondaryBtn' => ['label' => 'Discuss on WhatsApp', 'href' => 'https://wa.me/+919058521613', 'target' => '_blank', 'icon' => 'whatsapp'],
        'chips' => [
            ['icon' => 'compass', 'label' => 'AI Navigation'],
            ['icon' => 'edit', 'label' => 'AI Form Filler'],
            ['icon' => 'message', 'label' => 'AI Chat Assistant'],
            ['icon' => 'sitemap', 'label' => 'AI Plan Explainer'],
            ['icon' => 'mic', 'label' => 'AI Voice Talk'],
            ['icon' => 'bell', 'label' => 'Push Notification'],
        ],
    ])

    <!-- Home-Matched Orbital 8-Module AI Ecosystem Visual Section -->
    @include('frontend.partials.home-ai-ecosystem', ['includeAnchor' => false])

    <!-- Main AI Suite Sections: Intro Panel, 6 Modules Grid, Interactive Preview -->
    <section class="inner-wave-section ai-section" id="ai-integration" aria-labelledby="aiModulesTitle">
        @include('frontend.partials.section-bg', ['tone' => 'purple'])
        <div class="container">
            @include('frontend.partials.ai-modules-suite')
        </div>
    </section>

    @include('frontend.partials.cta')
@endsection