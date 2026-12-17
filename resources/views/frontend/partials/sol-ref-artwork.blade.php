@php
    $art = $name ?? 'robot';
    $artMap = [
        'robot' => [
            'base' => 'frontendassets/images/sections/mlm-3d-robot',
            'alt' => '3D AI Business Assistant Robot',
            'w' => 1024,
            'h' => 1024,
            'cls' => 'sol-art sol-art-robot sol-3d-render',
        ],
        'gift' => [
            'base' => 'frontendassets/images/sections/mlm-3d-gift-coins',
            'alt' => '3D Bonus Plan Gift Box and Coins',
            'w' => 1024,
            'h' => 1024,
            'cls' => 'sol-art sol-art-gift sol-3d-render',
        ],
        'wallet' => [
            'base' => 'frontendassets/images/sections/mlm-wallet-payouts-3d',
            'alt' => '3D Digital E-Wallet and Payouts',
            'w' => 1152,
            'h' => 864,
            'cls' => 'sol-art sol-art-wallet sol-3d-render',
        ],
        'chart' => [
            'base' => 'frontendassets/images/sections/mlm-3d-analytics-bars',
            'alt' => '3D Commission Growth Analytics Chart',
            'w' => 1024,
            'h' => 1024,
            'cls' => 'sol-art sol-art-chart sol-3d-render',
        ],
        'tree' => [
            'base' => 'frontendassets/images/sections/mlm-genealogy-3d',
            'alt' => '3D Interactive MLM Genealogy Tree',
            'w' => 1152,
            'h' => 864,
            'cls' => 'sol-art sol-art-tree sol-3d-render',
        ],
        'phone' => [
            'base' => 'frontendassets/images/sections/mlm-mobile-screens-3d',
            'alt' => '3D Mobile MLM App UI',
            'w' => 1152,
            'h' => 864,
            'cls' => 'sol-art sol-art-phone sol-3d-render',
        ],
    ];
    $item = $artMap[$art] ?? $artMap['robot'];
@endphp

<div class="sol-3d-art-frame {{ $item['cls'] }}" aria-hidden="true">
    <picture>
        <source srcset="{{ asset($item['base'] . '.webp') }}" type="image/webp">
        <img src="{{ asset($item['base'] . '.jpg') }}" alt="{{ $item['alt'] }}" width="{{ $item['w'] }}" height="{{ $item['h'] }}" loading="lazy" decoding="async">
    </picture>
</div>
