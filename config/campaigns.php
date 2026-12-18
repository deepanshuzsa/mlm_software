<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Campaign Dynamic Routes Registry
    |--------------------------------------------------------------------------
    | Each key defines a `/<slug>/{username}` route mapped to its own Blade view.
    | Registered `{username}` shows the campaign view with user details;
    | unregistered `{username}` redirects to `/404`.
    */
    'compaignone' => [
        'slug' => 'compaignone',
        'title' => 'Campaign One',
        'badge' => 'Campaign One',
        'description' => 'Official Partner Campaign Portal',
        'view' => 'frontend.campaigns.compaignone',
    ],
    'compaigntwo' => [
        'slug' => 'compaigntwo',
        'title' => 'Campaign Two',
        'badge' => 'Campaign Two',
        'description' => 'Partner Growth & MLM Expansion Drive',
        'view' => 'frontend.campaigns.compaigntwo',
    ],
    'new-year-discount' => [
        'slug' => 'new-year-discount',
        'title' => 'New Year Special Offer — 20% Instant Discount',
        'badge' => 'New Year 20% Off',
        'description' => 'New Year Special Offer: Get Instant 20% Discount on AI-Powered MLM Software.',
        'view' => 'frontend.campaigns.new-year-discount',
    ],
];
