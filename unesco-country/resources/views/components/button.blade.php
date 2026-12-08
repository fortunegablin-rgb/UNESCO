@props([
    'href' => null,
    'variant' => 'default',
    'size' => 'md',
    'icon' => null,
    'iconTrailing' => null,
    'type' => 'button',
    'external' => false,
])

@php
    /**
     * shadcn/ui Button.
     *
     * Variants: default · outline · secondary · ghost · link · destructive
     *           inverse · outline-inverse  (the last two are institutional
     *           additions for dark navy panels)
     * Sizes:    xs · sm · md · lg · icon
     */
    $variants = ['default', 'outline', 'secondary', 'ghost', 'link', 'destructive', 'inverse', 'outline-inverse'];
    $sizes = ['xs', 'sm', 'md', 'lg', 'icon'];

    $variant = in_array($variant, $variants, true) ? $variant : 'default';
    $size = in_array($size, $sizes, true) ? $size : 'md';

    $classes = "ui-btn ui-btn-{$variant} ui-btn-{$size}";
    $tag = $href ? 'a' : 'button';
@endphp

<{{ $tag }}
    @if ($href) href="{{ $href }}" @endif
    @if ($href && $external) target="_blank" rel="noopener noreferrer" @endif
    @if (! $href) type="{{ $type }}" @endif
    {{ $attributes->merge(['class' => $classes]) }}>

    @if ($icon)
        <x-ico :name="$icon" />
    @endif

    {{ $slot }}

    @if ($iconTrailing)
        <x-ico :name="$iconTrailing" />
    @endif
</{{ $tag }}>
