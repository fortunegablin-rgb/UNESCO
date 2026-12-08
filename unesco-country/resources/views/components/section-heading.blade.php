@props([
    'eyebrow' => null,
    'title' => null,
    'lead' => null,
    'align' => 'left',
    'tone' => 'light',
    'eyebrowColor' => null,
    'level' => 2,
    'rule' => true,
])

@php
    $alignment = $align === 'center' ? 'text-center items-center' : 'text-left items-start';
    $titleColor = $tone === 'dark' ? 'text-white' : 'text-navy';
    $leadColor = $tone === 'dark' ? 'text-white/75' : 'text-slate-ink/85';
    $eyebrowColor = $eyebrowColor ?? ($tone === 'dark' ? 'text-gold-soft' : 'text-gold');
    $tag = 'h' . $level;
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col ' . $alignment]) }}>
    @if ($eyebrow)
        <p class="eyebrow flex items-center gap-3 {{ $eyebrowColor }} {{ $align === 'center' ? 'justify-center' : '' }}">
            <span class="h-px w-8 bg-current opacity-50" aria-hidden="true"></span>
            {{ $eyebrow }}
            <span class="hidden h-px w-8 bg-current opacity-50 sm:block" aria-hidden="true"></span>
        </p>
    @endif

    @if ($title)
        <{{ $tag }} class="display mt-4 text-[1.75rem] md:text-[2.25rem] {{ $titleColor }}">
            {{ $title }}
        </{{ $tag }}>
    @endif

    @if ($rule)
        <span class="rule-gold mt-5 {{ $align === 'center' ? 'mx-auto' : '' }}" aria-hidden="true"></span>
    @endif

    @if ($lead)
        <p class="lead mt-5 {{ $align === 'center' ? 'mx-auto' : '' }} max-w-3xl {{ $leadColor }}">{{ $lead }}</p>
    @endif

    {{ $slot }}
</div>
