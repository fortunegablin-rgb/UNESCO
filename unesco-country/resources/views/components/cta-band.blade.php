@props([
    'title' => null,
    'body' => null,
    'links' => [],
    'tone' => 'navy',
    'image' => null,
])

@php
    $surface = $tone === 'navy'
        ? 'bg-gradient-to-br from-navy-deep via-navy to-unesco-ink text-white'
        : 'bg-stone border border-stone-deep text-slate-ink';
@endphp

<section class="relative isolate overflow-hidden {{ $surface }}">
    @if ($image)
        <img src="{{ \App\Support\Site::image($image) }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover opacity-20" loading="lazy">
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-navy-deep/95 via-navy/90 to-navy-deep/85" aria-hidden="true"></div>
    @elseif ($tone === 'navy')
        <div class="grid-veil absolute inset-0 -z-10 opacity-60" aria-hidden="true"></div>
    @endif

    <div class="shell relative py-16 md:py-20">
        <div class="flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-3xl">
                @if ($title)
                    <h2 class="display text-[1.85rem] md:text-[2.25rem] {{ $tone === 'navy' ? 'text-white' : 'text-navy' }}">
                        {{ $title }}
                    </h2>
                @endif

                @if ($body)
                    <p class="mt-5 text-[16px] leading-relaxed {{ $tone === 'navy' ? 'text-white/80' : 'text-slate-ink/80' }}">
                        {{ $body }}
                    </p>
                @endif

                {{ $slot }}
            </div>

            @if (! empty($links))
                <div class="flex shrink-0 flex-wrap gap-3">
                    @foreach ($links as $link)
                        <a href="{{ $link['href'] }}"
                           class="focus-ring inline-flex items-center gap-2 rounded-full px-5 py-3 text-[14px] font-semibold transition-colors
                                  {{ ($link['style'] ?? 'primary') === 'primary'
                                        ? ($tone === 'navy' ? 'bg-white text-hero-blue hover:bg-gold-tint shadow-sm' : 'bg-hero-blue text-white hover:bg-hero-navy')
                                        : ($tone === 'navy' ? 'border border-white/30 text-white hover:border-gold-soft hover:bg-white/5' : 'border border-navy/25 text-navy hover:border-hero-blue hover:text-hero-blue') }}">
                            {{ __($link['label']) }}
                            <x-ico name="arrow-right" class="h-4 w-4" />
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
