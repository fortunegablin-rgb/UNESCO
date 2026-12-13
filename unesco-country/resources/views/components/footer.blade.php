@php
    use App\Support\Site;

    $content = Site::content();
    $org = $content['org'];
    $contact = $content['contact'];
    $links = Site::footerNavigation();
    $currentLanguage = app()->getLocale();
@endphp

<footer class="relative isolate overflow-hidden border-t border-[#8acbea]/60 bg-sky-deep text-navy nav-metal">
    {{-- Restrained copper rule echoes the site's heritage accent. --}}
    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-copper/70 to-transparent" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -top-36 right-[8%] h-80 w-80 rounded-full bg-white/35 blur-3xl" aria-hidden="true"></div>

    <div class="shell relative">
        <div class="grid gap-12 py-14 md:py-16 lg:grid-cols-12 lg:gap-10 lg:py-20">
            {{-- Identity --}}
            <div class="lg:col-span-5">
                <a href="{{ route('home', ['language' => $currentLanguage]) }}"
                   class="focus-ring inline-flex items-center gap-4 rounded-2xl">
                    <span class="flex h-[4.25rem] w-[4.25rem] shrink-0 items-center justify-center rounded-2xl bg-white p-2.5 shadow-[0_8px_24px_-14px_rgba(7,46,66,0.35)] ring-1 ring-white/80">
                        <img src="{{ \App\Support\Site::image('Logo_UNESCO_2021_blue.webp') }}"
                             alt="UNESCO" class="h-full w-full object-contain" width="3840" height="960" loading="lazy">
                    </span>
                    <span class="flex flex-col leading-tight">
                        <span class="max-w-xs font-serif text-[16px] font-semibold text-navy sm:text-[17px]">
                            {{ __('Zimbabwe National Commission for UNESCO') }}
                        </span>
                        <span class="mt-2 text-[10px] font-bold tracking-[0.17em] text-copper-deep uppercase">
                            {{ $org['abbreviation'] }} &middot; Zimbabwe
                        </span>
                    </span>
                </a>

                <p class="mt-6 max-w-sm text-[13.5px] leading-[1.8] text-[#26485b]">
                    {{ $org['tagline'] }}
                </p>
                <span class="mt-6 block h-px w-16 bg-gradient-to-r from-copper to-amber" aria-hidden="true"></span>
                <p class="mt-4 text-[11px] font-semibold tracking-[0.14em] text-[#496577] uppercase">{{ __('A national link. A global mission.') }}</p>
            </div>

            {{-- Explore links --}}
            <div class="lg:col-span-4">
                <h2 class="eyebrow text-copper-deep">{{ __('Explore') }}</h2>
                <nav class="mt-5 grid grid-cols-2 gap-x-5 gap-y-3" aria-label="{{ __('Footer navigation') }}">
                    @foreach ($links as $link)
                        <a href="{{ $link['href'] }}"
                           class="focus-ring group flex w-fit items-center gap-2 rounded-sm text-[13px] text-[#26485b] transition-colors hover:text-unesco-deep">
                            <span class="h-1 w-1 rotate-45 bg-copper/80 transition-colors group-hover:bg-copper-deep" aria-hidden="true"></span>
                            {{ __($link['label']) }}
                        </a>
                    @endforeach
                </nav>
            </div>

            {{-- Official location --}}
            <div class="lg:col-span-3">
                <h2 class="eyebrow text-copper-deep">{{ __('Visit the Commission') }}</h2>
                <address class="mt-5 not-italic text-[13px] leading-[1.8] text-[#26485b]">
                    @foreach ($contact['physical'] ?? [] as $line)
                        <span class="block">{{ $line }}</span>
                    @endforeach
                </address>
                <a href="{{ route('contact', ['language' => $currentLanguage]) }}"
                   class="focus-ring group mt-5 inline-flex items-center gap-2 rounded-full border border-navy/25 bg-white/45 px-4 py-2 text-[12px] font-semibold text-navy transition-all hover:border-navy/50 hover:bg-white/75">
                    {{ __('Contact the Secretariat') }}
                    <svg class="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                    </svg>
                </a>
            </div>
        </div>

        {{-- Legal / utility bar --}}
        <div class="flex flex-col gap-4 border-t border-navy/15 py-5 text-[11.5px] text-[#496577] sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} {{ $org['name'] }}. {{ __('messages.footer.rights') }}</p>

            <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
                <span>{{ $org['ministry'] }}</span>
                <a href="{{ route('search', ['language' => $currentLanguage]) }}"
                   class="focus-ring rounded-sm transition-colors hover:text-unesco-deep">{{ __('messages.ui.search') }}</a>
                <a href="#main-content"
                   class="focus-ring inline-flex items-center gap-1.5 rounded-sm transition-colors hover:text-unesco-deep">
                    {{ __('messages.footer.back_to_top') }}
                    <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5M6 11l6-6 6 6"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</footer>
