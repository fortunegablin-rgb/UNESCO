@props([
    'href' => null,
    'title' => null,
    'eyebrow' => null,
    'description' => null,
    'image' => null,
    'icon' => null,
    'badge' => null,
    'meta' => [],
    'cta' => 'Read more',
    'external' => false,
    'tone' => 'default',
])

@php
    /**
     * Card — shadcn/ui anatomy (`card` + `card-header` + `card-content` +
     * `card-footer`) with the institutional typography retained.
     *
     * The public API is unchanged from the previous implementation, so every
     * existing usage inherits the new surface, radius, border and hover
     * behaviour without view edits.
     */
    $tag = $href ? 'a' : 'div';

    $surface = match ($tone) {
        'stone' => 'bg-surface border-border',
        'navy' => 'bg-navy border-navy text-white',
        default => 'bg-card border-border text-card-foreground',
    };

    $hasMedia = isset($media) || $image || $icon;

    $titleColor = $tone === 'navy' ? 'text-white' : 'text-navy';
    $bodyColor = $tone === 'navy' ? 'text-white/70' : 'text-muted-foreground';
    $metaColor = $tone === 'navy' ? 'text-white/60' : 'text-muted-foreground';
    $ctaColor = $tone === 'navy' ? 'text-gold-soft' : 'text-primary';
@endphp

<{{ $tag }}
    @if ($href) href="{{ $href }}" @endif
    @if ($external) target="_blank" rel="noopener noreferrer" @endif
    {{ $attributes->merge(['class' => 'group flex h-full flex-col overflow-hidden rounded-xl border shadow-xs transition-all duration-200 ' . $surface . ($href ? ' hover:-translate-y-0.5 hover:border-unesco/40 hover:shadow-lift' : '')]) }}>

    {{-- Media band --}}
    @if ($hasMedia)
        @isset($media)
            {{ $media }}
        @elseif ($image)
            <div class="relative aspect-[16/9] overflow-hidden bg-stone-deep">
                <img src="{{ \App\Support\Site::image($image) }}" alt=""
                     class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                     loading="lazy" decoding="async">
                <div class="absolute inset-0 bg-gradient-to-t from-navy/45 via-transparent to-transparent" aria-hidden="true"></div>
                @if ($badge)
                    <x-badge class="absolute top-3 left-3 bg-white/95 text-navy">{{ $badge }}</x-badge>
                @endif
            </div>
        @else
            <div class="relative flex aspect-[16/9] items-center justify-center overflow-hidden bg-gradient-to-br from-navy-deep via-navy to-unesco-ink">
                <div class="grid-veil absolute inset-0 opacity-70" aria-hidden="true"></div>
                <x-ico :name="$icon" class="relative h-10 w-10 text-gold-soft" />
                @if ($badge)
                    <x-badge class="absolute top-3 left-3 border-white/20 bg-white/10 text-gold-soft">{{ $badge }}</x-badge>
                @endif
            </div>
        @endisset
    @endif

    {{-- Header + content --}}
    <div class="flex flex-1 flex-col gap-2 p-6">
        @if ($eyebrow)
            <p class="eyebrow {{ $tone === 'navy' ? 'text-gold-soft' : 'text-gold' }}">{{ $eyebrow }}</p>
        @endif

        @if ($title)
            <h3 class="font-serif text-[1.15rem] leading-snug font-semibold text-balance {{ $titleColor }} {{ $href && $tone !== 'navy' ? 'group-hover:text-primary' : '' }} {{ $href && $tone === 'navy' ? 'group-hover:text-gold-soft' : '' }}">
                {{ $title }}
            </h3>
        @endif

        @if ($description)
            <p class="text-sm leading-relaxed pretty {{ $bodyColor }}">{{ $description }}</p>
        @endif

        @if (! empty($meta))
            <ul class="mt-1 flex flex-wrap items-center gap-x-2.5 gap-y-1 text-xs {{ $metaColor }}">
                @foreach ($meta as $item)
                    <li class="flex items-center gap-2">
                        @if (! $loop->first)
                            <span class="h-1 w-1 rounded-full bg-current opacity-40" aria-hidden="true"></span>
                        @endif
                        {{ $item }}
                    </li>
                @endforeach
            </ul>
        @endif

        {{ $slot }}

        {{-- Footer --}}
        @if ($href && $cta)
            <span class="mt-auto flex items-center gap-2 pt-5 text-sm font-semibold {{ $ctaColor }}">
                {{ __($cta) }}
                <x-ico name="arrow-right" class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1" />
            </span>
        @endif
    </div>
</{{ $tag }}>
