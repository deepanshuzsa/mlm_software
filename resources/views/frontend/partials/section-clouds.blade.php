@php
    $variant = $variant ?? 'a';
    $cloudVer = @filemtime(public_path('frontendassets/images/sections/cloud-cutout.webp')) ?: time();
    $reverseDir = in_array($variant, ['b', 'd', 'f'], true);
    $clouds = [
        ['size' => 'md', 'flip' => false, 'raise' => 'low'],
        ['size' => 'lg', 'flip' => true,  'raise' => 'mid'],
        ['size' => 'md', 'flip' => false, 'raise' => 'high'],
        ['size' => 'xl', 'flip' => true,  'raise' => 'low'],
        ['size' => 'md', 'flip' => false, 'raise' => 'mid'],
        ['size' => 'lg', 'flip' => true,  'raise' => 'high'],
        ['size' => 'md', 'flip' => false, 'raise' => 'mid'],
    ];
@endphp

<div class="section-cloud-divider section-cloud-divider--{{ $variant }}" aria-hidden="true">
    <div class="section-cloud-marquee {{ $reverseDir ? 'is-reverse' : 'is-forward' }}">
        @for ($loopGroup = 0; $loopGroup < 2; $loopGroup++)
            <div class="section-cloud-group">
                @foreach ($clouds as $cloud)
                    <picture class="cloud-puff size-{{ $cloud['size'] }} raise-{{ $cloud['raise'] }} {{ $cloud['flip'] ? 'is-flipped' : '' }}">
                        <source srcset="{{ asset('frontendassets/images/sections/cloud-cutout.webp') }}?v={{ $cloudVer }}" type="image/webp">
                        <img src="{{ asset('frontendassets/images/sections/cloud-cutout.png') }}?v={{ $cloudVer }}" alt="" width="688" height="372" decoding="async">
                    </picture>
                @endforeach
            </div>
        @endfor
    </div>
</div>
