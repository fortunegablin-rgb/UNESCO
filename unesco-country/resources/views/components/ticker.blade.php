@props([
    'items' => [],
    'label' => 'Notices',
    'href' => null,
    'linkLabel' => 'All notices',
    'speed' => 46,
])

@php
    /**
     * Notice ticker.
     *
     * A single-line marquee that sits under the home banner. Items are rendered
     * twice and the track scrolls by exactly 50%, so the loop has no seam. The
     * animation pauses on hover and on keyboard focus, and is removed entirely
     * for visitors who ask for reduced motion — they get a static, scrollable
     * row instead. The duplicate run is aria-hidden so screen readers hear each
     * notice once.
     */
    $items = collect($items)->filter(fn ($item) => ! empty($item['title']))->values();
    $speed = (int) data_get(\App\Support\Site::content(), 'home.ticker_speed', $speed);
    $duration = max(20, min(120, $speed)) . 's';
@endphp

@if ($items->isNotEmpty())
    <div class="border-y border-gold/25 bg-gold-tint" role="region" aria-label="{{ __('Notice ticker') }}">
        <div class="shell">
            <div class="flex items-center gap-4 py-2.5">

                {{-- Fixed label --}}
                <p class="hidden shrink-0 items-center gap-2 text-[10.5px] font-bold tracking-[0.18em] text-gold uppercase sm:flex">
                    <span class="relative flex h-1.5 w-1.5" aria-hidden="true">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-gold/60"></span>
                        <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-gold"></span>
                    </span>
                    {{ __($label) }}
                </p>

                <span class="hidden h-4 w-px shrink-0 bg-gold/25 sm:block" aria-hidden="true"></span>

                {{-- Scrolling track --}}
                <div class="group relative min-w-0 flex-1 overflow-hidden"
                     style="mask-image: linear-gradient(to right, transparent, #000 2.5rem, #000 calc(100% - 2.5rem), transparent);">
                    <div class="flex w-max animate-ticker items-center gap-10 group-hover:[animation-play-state:paused] group-focus-within:[animation-play-state:paused] motion-reduce:animate-none motion-reduce:overflow-x-auto"
                         style="animation-duration: {{ $duration }}">

                        @foreach ([0, 1] as $pass)
                            <div class="flex shrink-0 items-center gap-10" @if ($pass === 1) aria-hidden="true" @endif>
                                @foreach ($items as $notice)
                                    @if (! empty($notice['url']))
                                        <a href="{{ $notice['url'] }}"
                                           class="focus-ring flex shrink-0 items-center gap-2.5 rounded-sm text-[13px] font-medium text-navy transition-colors hover:text-unesco-deep"
                                           @if ($pass === 1) tabindex="-1" @endif>
                                            <span class="whitespace-nowrap">{{ $notice['title'] }}</span>
                                            @if (! empty($notice['date']))
                                                <span class="whitespace-nowrap text-[11px] text-navy/75 tabular-nums">
                                                    {{ \Illuminate\Support\Carbon::parse($notice['date'])->locale(app()->getLocale())->translatedFormat('j M') }}
                                                </span>
                                            @endif
                                        </a>
                                    @else
                                        <span class="flex shrink-0 items-center gap-2.5 text-[13px] font-medium text-navy">
                                            <span class="whitespace-nowrap">{{ $notice['title'] }}</span>
                                            @if (! empty($notice['date']))
                                                <span class="whitespace-nowrap text-[11px] text-navy/75 tabular-nums">
                                                    {{ \Illuminate\Support\Carbon::parse($notice['date'])->locale(app()->getLocale())->translatedFormat('j M') }}
                                                </span>
                                            @endif
                                        </span>
                                    @endif
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>

                @if ($href)
                    <a href="{{ $href }}"
                       class="focus-ring group/all hidden shrink-0 items-center gap-1.5 rounded-full text-[12px] font-semibold text-navy transition-colors hover:text-unesco-deep sm:flex">
                        {{ __($linkLabel) }}
                        <svg class="h-3.5 w-3.5 transition-transform group-hover/all:translate-x-0.5" fill="none"
                             stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 12h15M13 6l6 6-6 6"/>
                        </svg>
                    </a>
                @endif
            </div>
        </div>
    </div>
@endif
