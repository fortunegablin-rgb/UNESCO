@props([
    'variant' => 'default',
    'title' => null,
    'icon' => null,
    'tone' => 'light',
])

@php
    /**
     * shadcn/ui Alert — grid layout with an optional leading icon.
     *
     * Variants: default · destructive · info · notice
     * (`info` and `notice` map to the institutional blue and heritage gold.)
     */
    $variants = ['default', 'destructive', 'info', 'notice'];
    $variant = in_array($variant, $variants, true) ? $variant : 'default';

    $surface = match ($variant) {
        'destructive' => 'border-destructive/30 bg-destructive/5 text-destructive',
        'info' => 'border-unesco/30 bg-sky/60 text-unesco-ink',
        'notice' => 'border-gold/30 bg-gold-tint text-navy',
        default => 'border-border bg-card text-card-foreground',
    };

    $titleColor = match ($variant) {
        'destructive' => 'text-destructive',
        'info' => 'text-unesco-deep',
        'notice' => 'text-navy',
        default => 'text-foreground',
    };

    $iconColor = match ($variant) {
        'destructive' => 'text-destructive',
        'info' => 'text-unesco',
        'notice' => 'text-gold',
        default => 'text-muted-foreground',
    };
@endphp

<div
    role="alert"
    {{ $attributes->merge(['class' => "grid w-full items-start gap-x-3 gap-y-0.5 rounded-lg border px-4 py-3 text-sm {$surface}"]) }}>

    @if ($icon)
        <x-ico :name="$icon" class="mt-0.5 h-4 w-4 shrink-0 {{ $iconColor }}" />
    @endif

    <div class="{{ $icon ? 'col-start-2' : 'col-span-2' }}">
        @if ($title)
            <p class="font-medium tracking-tight {{ $titleColor }}">{{ $title }}</p>
        @endif

        @if (trim($slot->toHtml()) !== '')
            <div class="mt-1 leading-relaxed text-slate-ink/85">{{ $slot }}</div>
        @endif
    </div>
</div>
