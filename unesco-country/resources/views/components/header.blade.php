@php
    use App\Support\Site;

    $nav = Site::navigation();
    $currentLanguage = app()->getLocale();

    $primaryNav = array_values(array_filter($nav, fn ($item) => empty($item['secondary'])));
    $heritageLink = route('heritage.index', ['language' => $currentLanguage]);
    $socialLinks = config('zimnatcom.regional_social', []);

    $currentRoute = request()->route();
    $routeName = $currentRoute?->getName();
    $routeParams = collect($currentRoute?->parameters() ?? [])->except('language')->all();
    $switchLanguageUrl = function (string $locale) use ($routeName, $routeParams): string {
        $url = $routeName ? route($routeName, array_merge($routeParams, ['language' => $locale])) : url('/' . $locale);
        $query = request()->query();
        return $url . ($query ? '?' . http_build_query($query) : '');
    };


    $isActive = function (array $item) use ($routeName, $currentLanguage) {
        if (isset($item['active_prefixes'])) {
            return \Illuminate\Support\Str::startsWith($routeName ?? '', $item['active_prefixes']);
        }

        $href = $item['href'] ?? '';
        if ($href && $href !== '#' && str_starts_with(request()->url(), $href) && $href !== url('/' . $currentLanguage)) {
            return true;
        }
        if (($item['label'] ?? '') === __('messages.nav.home') && $routeName === 'home') {
            return true;
        }
        return false;
    };
@endphp

{{--
    Header — shadcnspace `navbar-01` pattern:
      · nav is an inline pill track that floats on a blurred, rounded-full
        surface once the page scrolls
      · items are rounded-full with an outline that appears on hover
      · primary action is a pill button carrying a rotating arrow badge
      · mobile navigation uses a right-hand sheet with an overlay
    Adapted for institutional use: utility strip, mega panels and a gold
    accent rule retained.
--}}
<div
    {{-- `contents` takes this wrapper out of the layout box tree. Without it the
         masthead's sticky containing block is this element — which is only as
         tall as the header itself — so `sticky top-0` had nowhere to travel and
         the header scrolled away. Alpine state and the delegated mouseleave /
         focusout handlers still work, since the wrapper stays in the DOM. --}}
    class="contents"
    x-data="{
        open: null,
        mobileOpen: false,
        mobileSection: null,
        scrolled: window.scrollY > 24,
        close() { this.open = null },
    }"
    x-init="scrolled = window.scrollY > 24; window.addEventListener('load', () => { scrolled = window.scrollY > 24 })"
    @scroll.window="scrolled = window.scrollY > 24"
    @keydown.escape.window="open = null; mobileOpen = false"
    @focusout="if (!$el.contains($event.relatedTarget)) { open = null }">

    {{-- ============================================================
         Masthead
         The band is only a surface for the pill at rest: once the page
         scrolls, the header goes transparent and only the rounded shell
         (logo + menu) stays pinned over the content.
         ============================================================ --}}
    {{-- The resting surface is in the static class list, not only in the
         binding: Alpine hydrates a beat after first paint, and a header whose
         background exists only inside :class renders as a transparent strip
         until it does. --}}
    <header class="sticky top-0 z-50 bg-sky transition-colors duration-300"
            :data-scrolled="scrolled ? 'true' : 'false'">
        <div class="shell">
            <div class="hidden items-center justify-end gap-3 pt-2 text-xs font-semibold text-navy lg:flex">
                <a href="{{ $heritageLink }}" class="focus-ring rounded-md px-2 py-1.5 hover:underline">{{ __('messages.nav.unesco_in_zimbabwe') }}</a>
                <a href="{{ route('search', ['language' => $currentLanguage]) }}" class="focus-ring rounded-md p-1.5 hover:bg-white/60" aria-label="{{ __('messages.ui.search_website') }}" title="{{ __('messages.ui.search_website') }}">
                    <x-ico name="search" class="size-4" />
                </a>
                <div class="flex items-center gap-1 border-s border-primary/20 ps-3" aria-label="{{ __('Language') }}">
                    @foreach (['en' => 'EN', 'fr' => 'FR'] as $locale => $label)
                        <a href="{{ $switchLanguageUrl($locale) }}" hreflang="{{ $locale }}" lang="{{ $locale }}"
                           @if ($currentLanguage === $locale) aria-current="true" @endif
                           class="focus-ring rounded-md px-2 py-1.5 hover:bg-white/60 aria-current:bg-white/80">{{ $label }}</a>
                    @endforeach
                </div>
                @include('components.header-social', ['class' => 'border-s border-primary/20 ps-3'])
            </div>
            <div class="masthead-pad pt-4 pb-3 transition-all duration-500 md:pt-6 lg:pt-2">

              <div class="flex items-center gap-3">

                {{-- National flag, small, in the corner between the top of the
                     page and the banner — clear of the rounded shell. Fades out
                     once the masthead is pinned so only the pill remains. --}}
                <span data-flag-tile class="relative hidden h-11 w-20 shrink-0 transition-opacity duration-300 sm:block lg:hidden xl:block"
                      :class="scrolled ? 'opacity-0' : 'opacity-100'">
                    {{-- No frame: the clip is multiplied into the band and its
                         edges are masked away, so the flag blooms out of the
                         existing background instead of sitting in a box. --}}
                    <video class="h-full w-full object-cover mix-blend-multiply motion-reduce:hidden"
                           style="mask-image: radial-gradient(closest-side, #000 45%, transparent 100%); -webkit-mask-image: radial-gradient(closest-side, #000 45%, transparent 100%);"
                           data-video-autoplay muted loop playsinline preload="none" aria-hidden="true">
                        <source src="{{ \App\Support\Site::image(\App\Support\Site::content()['media']['flag_video'] ?? 'videos/zim-flag-wash.mp4') }}" type="video/mp4">
                    </video>
                </span>

                <nav
                    class="relative isolate flex w-full min-w-0 flex-1 items-center justify-between gap-3 rounded-full border border-primary/20 bg-sky-deep nav-metal px-2.5 py-2 shadow-nav transition-all duration-500 xl:gap-4"
                    aria-label="{{ __('Primary') }}"
                    @click.outside="open = null; mobileOpen = false">

                    {{-- Identity --}}
                    <a href="{{ route('home', ['language' => $currentLanguage]) }}"
                       class="focus-ring group flex shrink-0 items-center gap-2.5 rounded-full">
                        <img src="{{ \App\Support\Site::image('Logo_UNESCO_2021_blue.webp') }}"
                             alt="UNESCO"
                             class="h-8 w-auto shrink-0 lg:h-9" width="3840" height="960" loading="eager">
                        <span class="hidden h-8 w-px bg-border 2xl:block" aria-hidden="true"></span>
                        <span class="hidden flex-col leading-[1.1] 2xl:flex">
                            <span class="text-[11px] font-bold tracking-[0.1em] text-unesco-deep uppercase lg:text-[12px]">
                                {{ __('Zimbabwe National Commission') }}
                            </span>
                            <span class="text-[9px] font-semibold tracking-[0.18em] text-unesco-deep uppercase lg:text-[10px]">
                                {{ __('for UNESCO') }}
                            </span>
                        </span>
                    </a>

                    {{-- Desktop nav — pill track --}}
                    <div class="hidden min-w-0 lg:block">
                        <div class="flex items-center gap-0 rounded-full bg-sky-deeper p-0.5 ring-1 ring-primary/20">
                            @foreach ($primaryNav as $i => $item)
                                @php
                                    $active = $isActive($item);
                                    $hasMenu = ! empty($item['columns']) || ! empty($item['children']);
                                    // Right-hand items open leftwards so a dropdown never
                                    // runs off the edge of the viewport.
                                    $align = $i <= 2 ? 'left-0' : 'right-0';
                                @endphp

                                <div class="relative flex">
                                    @if ($hasMenu)
                                        <button type="button"
                                                @click="open = open === {{ $i }} ? null : {{ $i }}"
                                                :aria-expanded="open === {{ $i }} ? 'true' : 'false'"
                                                aria-haspopup="true"
                                                aria-controls="menu-panel-{{ $i }}"
                                                class="focus-ring flex items-center gap-1 whitespace-nowrap rounded-full px-2.5 py-2 text-[13px] xl:px-3 xl:text-sm font-semibold transition-all hover:bg-background hover:text-primary hover:shadow-xs {{ $active ? 'bg-background text-primary shadow-xs ring-1 ring-primary/20' : 'text-navy' }}">
                                            {{ __($item['label']) }}
                                            <svg class="h-3 w-3 transition-transform duration-200" :class="open === {{ $i }} && 'rotate-180'"
                                                 fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </button>

                                        <div id="menu-panel-{{ $i }}" x-show="open === {{ $i }}" x-cloak
                                             x-transition:enter="transition ease-out duration-150"
                                             x-transition:enter-start="opacity-0 -translate-y-1"
                                             x-transition:enter-end="opacity-100 translate-y-0"
                                             x-transition:leave="transition ease-in duration-100"
                                             x-transition:leave-start="opacity-100 translate-y-0"
                                             x-transition:leave-end="opacity-0 -translate-y-1"
                                             class="absolute {{ $align }} top-full z-50 mt-2 w-64 overflow-hidden rounded-xl border border-border border-t-2 border-t-gold/60 bg-popover p-1.5 text-popover-foreground shadow-lift">
                                            @foreach (array_merge($item['columns'] ?? [], $item['children'] ?? []) as $child)
                                                <a href="{{ $child['href'] }}"
                                                   class="focus-ring flex items-center justify-between gap-3 rounded-lg px-3 py-2 text-[13.5px] font-medium text-foreground transition-colors hover:bg-sky/70 hover:text-primary">
                                                    {{ $child['label'] }}
                                                    @if (! empty($child['meta']))
                                                        <span class="text-[11px] font-normal text-muted-foreground">{{ $child['meta'] }}</span>
                                                    @endif
                                                </a>
                                            @endforeach

                                            @if (! empty($item['columns']) && ! empty($item['href']))
                                                <div class="my-1.5 h-px bg-border" role="presentation"></div>
                                                <a href="{{ $item['href'] }}"
                                                   class="focus-ring flex items-center gap-1.5 rounded-lg px-3 py-2 text-[13px] font-semibold text-primary transition-colors hover:bg-sky/70">
                                                    {{ __('messages.ui.browse_all') }}
                                                    <x-ico name="arrow-right" class="h-3.5 w-3.5" />
                                                </a>
                                            @endif
                                        </div>
                                    @else
                                        <a href="{{ $item['href'] }}"
                                           @if ($active) aria-current="page" @endif
                                           class="focus-ring flex whitespace-nowrap rounded-full px-2.5 py-2 text-[13px] xl:px-3 xl:text-sm font-semibold transition-all hover:bg-background hover:text-primary hover:shadow-xs {{ $active ? 'bg-background text-primary shadow-xs ring-1 ring-primary/20' : 'text-navy' }}">
                                            {{ __($item['label']) }}
                                        </a>
                                    @endif
                                </div>
                            @endforeach

                        </div>
                    </div>

                    <div class="relative z-[60] shrink-0 lg:hidden">
                        {{-- Overflow menu — compact dropdown, not a full-height drawer --}}
                        <div class="relative" @click.outside="mobileOpen = false">
                            <button type="button"
                                    @click="mobileOpen = !mobileOpen"
                                    :aria-expanded="mobileOpen ? 'true' : 'false'"
                                    aria-controls="mobile-navigation"
                                    class="focus-ring flex h-9 w-9 items-center justify-center rounded-full border border-border bg-background text-foreground transition-colors hover:bg-accent">
                                <span class="sr-only">{{ __('messages.ui.menu') }}</span>
                                <svg x-show="!mobileOpen" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16"/>
                                </svg>
                                <svg x-show="mobileOpen" x-cloak class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>

                            <div id="mobile-navigation" x-show="mobileOpen" x-cloak
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 -translate-y-1"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-100"
                                 x-transition:leave-start="opacity-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 -translate-y-1"
                                 class="absolute right-0 top-full z-50 mt-2 max-h-[70vh] w-[min(22rem,calc(100vw-2rem))] overflow-y-auto rounded-xl border border-border border-t-2 border-t-gold/60 bg-popover p-2 text-popover-foreground shadow-lift">

                                <form action="{{ route('search', ['language' => $currentLanguage]) }}" method="GET" role="search" class="mb-2">
                                    <label for="mobile-search-input" class="sr-only">{{ __('messages.ui.search_website') }}</label>
                                    <div class="flex items-center gap-2 rounded-lg border border-input bg-background px-2.5 shadow-xs">
                                        <x-ico name="search" class="h-3.5 w-3.5 shrink-0 text-muted-foreground" />
                                        <input id="mobile-search-input" type="search" name="q"
                                               placeholder="{{ __('messages.ui.search_short_placeholder') }}"
                                               class="w-full border-0 bg-transparent py-2 text-[13px] text-foreground placeholder:text-muted-foreground focus:outline-none">
                                    </div>
                                </form>

                                <ul class="flex flex-col">
                                    @foreach ($nav as $i => $item)
                                        @php $hasMenu = ! empty($item['columns']) || ! empty($item['children']); @endphp
                                        <li>
                                            @if ($hasMenu)
                                                <button type="button"
                                                        @click="mobileSection = mobileSection === {{ $i }} ? null : {{ $i }}"
                                                        :aria-expanded="mobileSection === {{ $i }} ? 'true' : 'false'"
                                                        class="focus-ring flex w-full items-center justify-between gap-3 rounded-lg px-3 py-2 text-left text-[13.5px] font-medium text-foreground transition-colors hover:bg-accent">
                                                    {{ __($item['label']) }}
                                                    <svg class="h-3.5 w-3.5 shrink-0 text-muted-foreground transition-transform duration-200" :class="mobileSection === {{ $i }} && 'rotate-180'"
                                                         fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                                    </svg>
                                                </button>
                                                <div x-show="mobileSection === {{ $i }}" x-cloak x-collapse.duration.150ms>
                                                    <div class="mb-1 ml-3 border-l border-border pl-2">
                                                        @foreach (array_merge($item['columns'] ?? [], $item['children'] ?? []) as $child)
                                                            <a href="{{ $child['href'] }}"
                                                               class="focus-ring flex items-center justify-between gap-2 rounded-md px-2.5 py-1.5 text-[13px] text-muted-foreground transition-colors hover:bg-accent hover:text-accent-foreground">
                                                                {{ $child['label'] }}
                                                                @if (! empty($child['meta']))
                                                                    <span class="text-[11px]">{{ $child['meta'] }}</span>
                                                                @endif
                                                            </a>
                                                        @endforeach
                                                        @if (! empty($item['columns']) && ! empty($item['href']))
                                                            <a href="{{ $item['href'] }}"
                                                               class="focus-ring flex items-center gap-1.5 rounded-md px-2.5 py-1.5 text-[12.5px] font-semibold text-primary transition-colors hover:bg-accent">
                                                                {{ __('messages.ui.browse_all') }}
                                                                <x-ico name="arrow-right" class="h-3 w-3" />
                                                            </a>
                                                        @endif
                                                    </div>
                                                </div>
                                            @else
                                                <a href="{{ $item['href'] }}"
                                                   class="focus-ring block rounded-lg px-3 py-2 text-[13.5px] font-medium text-foreground transition-colors hover:bg-accent">
                                                    {{ __($item['label']) }}
                                                </a>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>

                                <div class="mt-2 flex items-center justify-between gap-3 border-t border-border px-3 py-2" aria-label="{{ __('Language') }}">
                                    <span class="text-[12px] text-muted-foreground">{{ $currentLanguage === 'fr' ? 'Langue' : __('Language') }}</span>
                                    <div class="flex items-center gap-3">
                                        @foreach (['en' => 'English', 'fr' => 'Français'] as $locale => $label)
                                            <a href="{{ $switchLanguageUrl($locale) }}" hreflang="{{ $locale }}" lang="{{ $locale }}"
                                               @if ($currentLanguage === $locale) aria-current="true" @endif
                                               class="focus-ring rounded px-1 py-1 text-[12px] font-semibold text-primary hover:underline">{{ $label }}</a>
                                        @endforeach
                                    </div>
                                </div>
                                @include('components.header-social', ['class' => 'border-t border-border px-3 pt-2'])
                                <div class="mt-2 border-t border-border pt-2">
                                    <x-button href="{{ route('contact', ['language' => $currentLanguage]) }}" size="sm" icon-trailing="arrow-right" class="w-full">
                                        {{ __('messages.ui.contact_secretariat') }}
                                    </x-button>
                                </div>
                            </div>
                        </div>
                    </div>
                </nav>
              </div>
            </div>
        </div>

        {{-- Flag-red hairline: a hair thin, held to the content column rather
             than the window, and inset from the banner by a band of paper.
             Fades out with the band when the shell pins. --}}
        <span class="masthead-rule mx-auto block h-px w-[calc(100%-2rem)] max-w-[82rem] bg-rule-gold transition-opacity duration-300"
              aria-hidden="true"></span>
        <div class="h-3" aria-hidden="true"></div>
    </header>
</div>
