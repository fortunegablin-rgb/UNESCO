@props([
    'eyebrow' => null,
    'title' => null,
    'lead' => null,
    'breadcrumbs' => [],
    'image' => null,
    'meta' => [],
    'size' => 'default',
])

@php
    // Every page header carries photography: an explicit image wins, otherwise
    // fall back to the section image configured in config/zimnatcom.php.
    $image ??= \App\Support\Site::headerImage();

    $padding = $size === 'compact' ? 'py-12 md:py-14' : 'py-14 md:py-20';
    $titleSize = $size === 'compact' ? 'text-3xl md:text-4xl' : 'text-[2rem] leading-[1.12] md:text-[2.75rem] md:leading-[1.1]';
@endphp

<section class="relative isolate overflow-hidden bg-navy text-white">
    @if ($image)
        <img src="{{ \App\Support\Site::image($image) }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover" loading="eager">
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-navy via-navy/95 to-navy/70" aria-hidden="true"></div>
    @else
        <div class="absolute inset-0 -z-10 bg-gradient-to-br from-navy-deep via-navy to-unesco-ink" aria-hidden="true"></div>
    @endif

    <div class="grid-veil absolute inset-0 -z-10 opacity-50" aria-hidden="true"></div>

    <div class="shell {{ $padding }}">
        {{-- Breadcrumbs are no longer rendered in page headers. The prop is
             still accepted so existing views keep working unchanged. --}}

        <div class="max-w-4xl">
            @if ($eyebrow)
                <p class="eyebrow flex items-center gap-3 text-gold-soft">
                    <span class="h-px w-8 bg-gold-soft/60" aria-hidden="true"></span>
                    {{ $eyebrow }}
                </p>
            @endif

            @if ($title)
                <h1 class="display mt-4 {{ $titleSize }} text-white">{{ $title }}</h1>
            @endif

            {{-- The `lead` paragraph is no longer rendered in page headers; the
                 prop is still accepted so callers keep working unchanged. --}}

            @if (! empty($meta))
                <dl class="mt-9 flex flex-wrap gap-x-10 gap-y-5 border-t border-white/15 pt-6">
                    @foreach ($meta as $item)
                        <div>
                            <dt class="eyebrow text-white/50">{{ __($item['label']) }}</dt>
                            <dd class="mt-1.5 font-serif text-[17px] font-semibold text-white">{{ $item['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            @endif

            {{ $slot }}
        </div>
    </div>
</section>
