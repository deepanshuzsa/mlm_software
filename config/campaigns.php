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
];
