@props([
    'href' => null,
    'variant' => 'default',
    'icon' => null,
    'external' => false,
])

@php
    /**
     * shadcn/ui Badge.
     *
     * Variants: default · secondary · outline · gold · destructive
     * (`gold` is the institutional heritage accent added to shadcn's set.)
     */
    $variants = ['default', 'secondary', 'outline', 'gold', 'destructive'];
    $variant = in_array($variant, $variants, true) ? $variant : 'default';
    $tag = $href ? 'a' : 'span';
@endphp

<{{ $tag }}
    @if ($href) href="{{ $href }}" @endif
    @if ($href && $external) target="_blank" rel="noopener noreferrer" @endif
    {{ $attributes->merge(['class' => "ui-badge ui-badge-{$variant}"]) }}>

    @if ($icon)
        <x-ico :name="$icon" />
    @endif

    {{ $slot }}
</{{ $tag }}>
