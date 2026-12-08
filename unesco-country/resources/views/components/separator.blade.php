@props(['orientation' => 'horizontal', 'tone' => 'default'])

@php
    /**
     * shadcn/ui Separator — a 1px hairline driven by the border token.
     */
    $toneClass = match ($tone) {
        'strong' => 'bg-slate-ink/20',
        'inverse' => 'bg-white/15',
        default => 'bg-border',
    };
    $orientationClass = $orientation === 'vertical' ? 'h-full w-px' : 'h-px w-full';
@endphp

<div
    role="presentation"
    aria-hidden="true"
    {{ $attributes->merge(['class' => "shrink-0 {$orientationClass} {$toneClass}"]) }}></div>
