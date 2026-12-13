@props([
    'slides' => [],
    'autoplay' => true,
    'interval' => 6000,
    'label' => 'Media carousel',
])

@php
    /**
     * Hero media carousel.
     *
     * Slides accept either a video or an image:
     *   ['type' => 'video', 'src' => 'videos/clip.mp4', 'poster' => 'images/poster.jpg', 'caption' => '…']
     *   ['type' => 'image', 'src' => 'images/photo.jpg',   'caption' => '…']
     *
     * Videos are muted + looped so they play without a user gesture; only the
     * active slide plays. Auto-advance stops on hover, on keyboard focus and
     * whenever the visitor prefers reduced motion.
     */
@endphp

@if (! empty($slides))
    <div
        x-data="{
            i: 0,
            total: {{ count($slides) }},
            timer: null,
            auto: false,
            next() { this.i = (this.i + 1) % this.total },
            prev() { this.i = (this.i - 1 + this.total) % this.total },
            go(n) { this.i = n; this.start() },
            start() {
                this.stop();
                if (! this.auto || this.total < 2) return;
                this.timer = setInterval(() => this.next(), {{ (int) $interval }});
            },
            stop() { if (this.timer) { clearInterval(this.timer); this.timer = null } },
        }"
        x-init="auto = {{ $autoplay ? 'true' : 'false' }} && ! window.matchMedia('(prefers-reduced-motion: reduce)').matches; start()"
        @mouseenter="stop()"
        @mouseleave="start()"
        @focusin="stop()"
        @focusout="start()"
        @keydown.arrow-right.window="next()"
        @keydown.arrow-left.window="prev()"
        role="region"
        aria-roledescription="carousel"
        aria-label="{{ __($label) }}"
        {{ $attributes->merge(['class' => 'relative isolate h-full w-full overflow-hidden bg-hero-navy']) }}>

        @foreach ($slides as $n => $slide)
            <div x-show="i === {{ $n }}" @if ($n > 0) x-cloak @endif
                 x-transition:enter="transition ease-out duration-700"
                 x-transition:enter-start="opacity-0 scale-[1.04]"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="absolute inset-0 h-full w-full"
                 role="group"
                 aria-roledescription="slide"
                 aria-label="{{ $n + 1 }} of {{ count($slides) }}">

                @if (($slide['type'] ?? 'image') === 'video')
                    <video x-ref="clip{{ $n }}"
                           x-effect="i === {{ $n }} ? $refs.clip{{ $n }}.play().catch(() => {}) : $refs.clip{{ $n }}.pause()"
                           class="h-full w-full object-cover"
                           muted loop playsinline preload="metadata"
                           @if (! empty($slide['poster'])) poster="{{ \App\Support\Site::image($slide['poster']) }}" @endif>
                        <source src="{{ \App\Support\Site::image($slide['src']) }}">
                    </video>
                @else
                    <img src="{{ \App\Support\Site::image($slide['src']) }}"
                         alt="{{ $slide['caption'] ?? '' }}"
                         class="h-full w-full object-cover"
                         loading="{{ $n === 0 ? 'eager' : 'lazy' }}"
                         decoding="async">
                @endif

                @if (! empty($slide['caption']))
                    <p class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/60 to-transparent px-5 pt-10 pb-4 text-[13px] font-medium text-white">
                        {{ $slide['caption'] }}
                    </p>
                @endif
            </div>
        @endforeach

        @if (count($slides) > 1)
            <div class="pointer-events-none absolute inset-x-0 bottom-0 z-10 flex items-end justify-between gap-3 p-4">
                <div class="pointer-events-auto flex items-center gap-2">
                    <button type="button" @click="prev()"
                            class="focus-ring flex h-8 w-8 items-center justify-center rounded-full border border-white/30 bg-black/25 text-white backdrop-blur-sm transition-colors hover:bg-black/45">
                        <span class="sr-only">{{ __('messages.ui.previous_slide') }}</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 6l-6 6 6 6"/>
                        </svg>
                    </button>
                    <button type="button" @click="next()"
                            class="focus-ring flex h-8 w-8 items-center justify-center rounded-full border border-white/30 bg-black/25 text-white backdrop-blur-sm transition-colors hover:bg-black/45">
                        <span class="sr-only">{{ __('messages.ui.next_slide') }}</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/>
                        </svg>
                    </button>
                </div>

                <div class="pointer-events-auto flex items-center gap-1.5" role="tablist" aria-label="{{ __($label) }}">
                    @foreach ($slides as $n => $slide)
                        <button type="button" role="tab"
                                @click="go({{ $n }})"
                                :aria-selected="i === {{ $n }} ? 'true' : 'false'"
                                :class="i === {{ $n }} ? 'w-6 bg-white' : 'w-2 bg-white/50 hover:bg-white/80'"
                                class="h-2 rounded-full transition-all duration-300">
                            <span class="sr-only">{{ $n + 1 }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endif
