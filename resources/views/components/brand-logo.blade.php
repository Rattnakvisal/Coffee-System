@props(['full' => false, 'size' => 48])

{{-- Both views use the same transparent PNG. The narrow view shows the flask beside the shop name. --}}
<svg xmlns="http://www.w3.org/2000/svg" width="{{ $full ? $size : $size * 0.85 }}" height="{{ $size }}"
    viewBox="{{ $full ? '340 68 846 846' : '498 58 527 620' }}" overflow="hidden"
    @if ($full) role="img" aria-label="BrewLab Café" @else aria-hidden="true" @endif
    {{ $attributes->class(['block shrink-0']) }}>
    <image href="{{ asset('images/brand/brewlab-cafe.png') }}" width="1536" height="1024" />
</svg>
