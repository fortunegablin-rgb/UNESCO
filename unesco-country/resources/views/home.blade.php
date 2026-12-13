@extends('layouts.app')

@section('title', __('Zimbabwe National Commission for UNESCO — Connecting Zimbabwe with UNESCO'))
@section('meta_description', __('The Zimbabwe National Commission for UNESCO (ZIMNATCOM) is the national link between the Government of Zimbabwe and UNESCO, coordinating programmes across education, sciences, social and human sciences, culture, and communication and information.'))
@section('og_title', __('Zimbabwe National Commission for UNESCO'))
@section('og_description', __('Connecting Zimbabwe with UNESCO — programmes, heritage, opportunities and resources.'))

@section('content')

    {{-- ============================================================
         HERO — "Indigo & Copper" showreel.

         The ground is a deep indigo→teal gradient (the cool pole), and every
         accent on top of it is warm: burnished copper rules, amber crest
         marks, lamplight-soft type. No blue glows, no cyan pills.
         ============================================================ --}}
    <section
        class="relative isolate mx-auto w-[calc(100%-2rem)] max-w-[82rem] overflow-hidden rounded-3xl bg-indigo-deep shadow-[0_34px_90px_-30px_rgba(16,26,43,0.8)] ring-1 ring-black/30 sm:w-[calc(100%-3rem)]"
        x-data="{
            i: 0,
            total: {{ count($heroClips) }},
            timer: null,
            reduced: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
            start() {
                this.stop();
                if (this.reduced || this.total < 2) return;
                this.timer = setInterval(() => { this.i = (this.i + 1) % this.total }, 9000);
            },
            stop() { if (this.timer) { clearInterval(this.timer); this.timer = null } },
            go(n) { this.i = n; this.start() },
            next() { this.go((this.i + 1) % this.total) },
            prev() { this.go((this.i - 1 + this.total) % this.total) },
        }"
        x-init="start()"
        @mouseenter="stop()"
        @mouseleave="start()"
        @focusin="stop()"
        @focusout="start()"
        role="region"
        aria-label="{{ __('ZIMNATCOM showreel') }}">

        {{-- Media layer --}}
        <div class="absolute inset-0 -z-20">
            <div class="absolute inset-0 opacity-50">
                @foreach ($heroClips as $n => $clip)
                    @if (($clip['type'] ?? 'video') === 'video')
                        <video
                            x-show="i === {{ $n }}"
                            @if ($n > 0) x-cloak @endif
                            x-ref="clip{{ $n }}"
                            x-effect="(i === {{ $n }} && ! reduced) ? $refs.clip{{ $n }}.play().catch(() => {}) : $refs.clip{{ $n }}.pause()"
                            x-transition:enter="transition ease-out duration-700"
                            x-transition:enter-start="opacity-0 scale-[1.03]"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-300"
                            x-transition:leave-start="opacity-100"
                            x-transition:leave-end="opacity-0"
                            class="absolute inset-0 h-full w-full object-cover"
                            src="{{ \App\Support\Site::image($clip['src']) }}"
                            @if (! empty($clip['poster'])) poster="{{ \App\Support\Site::image($clip['poster']) }}" @endif
                            muted loop playsinline preload="{{ $n === 0 ? 'metadata' : 'none' }}" aria-hidden="true"></video>
                    @else
                        <img x-show="i === {{ $n }}" @if ($n > 0) x-cloak @endif
                             x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0 scale-[1.03]" x-transition:enter-end="opacity-100 scale-100"
                             class="absolute inset-0 h-full w-full object-cover" src="{{ \App\Support\Site::image($clip['src']) }}" alt="{{ $clip['caption'] ?? '' }}" aria-hidden="true">
                    @endif
                @endforeach
            </div>

            {{-- Grounds: indigo to teal, plus one warm ember light so the
                 frame is not uniformly cold. --}}
            <div class="absolute inset-0 bg-gradient-to-t from-indigo-deep/42 via-indigo-deep/18 to-teal-deep/6" aria-hidden="true"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-indigo-deep/38 via-indigo-deep/12 to-transparent" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -top-28 -right-24 h-96 w-96 rounded-full bg-copper/20 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-32 left-1/3 h-80 w-80 rounded-full bg-teal-soft/20 blur-3xl" aria-hidden="true"></div>
        </div>

        {{-- Brass hairline across the crown --}}
        <div class="pointer-events-none absolute inset-x-0 top-0 z-10 h-px bg-gradient-to-r from-transparent via-copper/70 to-transparent" aria-hidden="true"></div>

        <div class="shell relative flex min-h-[540px] flex-col justify-end pt-28 md:min-h-[620px] lg:min-h-[700px]">
            <div class="grid items-end gap-10 pb-12 md:pb-16 lg:grid-cols-12 lg:gap-14">

                {{-- Left: editable hero copy --}}
                <div class="lg:col-span-7">
                    @if (! empty($content['home']['hero']['eyebrow']))
                        <p class="eyebrow text-amber-soft">{{ $content['home']['hero']['eyebrow'] }}</p>
                    @endif
                    <h1 class="display mt-5 text-[3.4rem] leading-[0.95] tracking-tight text-white sm:text-[4.5rem] md:text-[5.5rem] lg:text-[6.2rem]">
                        {{ $content['home']['hero']['banner'] ?? __('Heritage') }}
                    </h1>
                    @if (! empty($content['home']['hero']['title']))
                        <p class="mt-4 max-w-2xl font-serif text-xl font-semibold text-white sm:text-2xl">{{ $content['home']['hero']['title'] }}</p>
                    @endif
                    @if (! empty($content['home']['hero']['lead']))
                        <p class="mt-4 max-w-xl text-sm leading-relaxed text-white/85 sm:text-base">{{ $content['home']['hero']['lead'] }}</p>
                    @endif

                    <div class="mt-6 flex items-center gap-4" aria-hidden="true">
                        <span class="h-[2px] w-16 bg-gradient-to-r from-copper to-amber"></span>
                        <span class="h-1 w-1 rotate-45 bg-amber"></span>
                    </div>
                    @if (! empty($content['home']['hero']['supporting']))
                        <p class="mt-5 max-w-lg text-sm font-medium text-amber-soft">{{ $content['home']['hero']['supporting'] }}</p>
                    @endif
                </div>

                {{-- Right: a pale-stone notice register with quiet charcoal
                     detailing, for neutral contrast against the indigo banner. --}}
                @php $bannerNotices = collect($notices['items'] ?? [])->sortByDesc('date')->take(2); @endphp
                <div class="lg:col-span-5">
                    <div class="group relative overflow-hidden rounded-2xl border border-[#d3d0ca] bg-[#f3f1ec]/[0.97] shadow-[0_26px_60px_-22px_rgba(0,0,0,0.6)] backdrop-blur-xl transition-all duration-300 hover:-translate-y-1 hover:border-[#8d877d]/70">
                        <span class="absolute inset-x-0 top-0 h-[3px] bg-gradient-to-r from-[#57534e] via-[#a69b87] to-[#d0c5ae]" aria-hidden="true"></span>

                        <div class="p-6 sm:p-7">
                            <div class="flex items-center justify-between gap-3">
                                <p class="flex items-center gap-2.5 text-[11.5px] font-bold tracking-[0.18em] text-[#514c45] uppercase">
                                    <span class="inline-block h-1.5 w-1.5 rotate-45 bg-[#8b806d]" aria-hidden="true"></span>
                                    {{ $notices['heading'] ?? __('Notices') }}
                                </p>

                                @if ($bannerNotices->isNotEmpty())
                                    <span class="rounded-full border border-[#aaa396]/50 bg-[#e8e5de] px-2.5 py-0.5 text-[10.5px] font-bold tabular-nums text-[#514c45]">
                                        {{ str_pad((string) $bannerNotices->count(), 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                @endif
                            </div>

                            <span class="mt-3.5 block h-px w-full bg-[#8b806d]/25" aria-hidden="true"></span>

                            @if ($bannerNotices->isEmpty())
                                <p class="mt-4 text-[13.5px] leading-relaxed text-[#5b4a3c]">
                                    {{ $notices['empty'] ?? __('There are no notices at present.') }}
                                </p>
                            @else
                                <ul class="mt-1 divide-y divide-[#aaa396]/35">
                                    @foreach ($bannerNotices as $notice)
                                        <li class="py-3.5">
                                            <time datetime="{{ $notice['date'] }}"
                                                  class="block text-[10px] font-bold tracking-[0.16em] text-[#655c4f] uppercase">
                                                {{ \Illuminate\Support\Carbon::parse($notice['date'])->locale(app()->getLocale())->translatedFormat('j M Y') }}
                                            </time>
                                            <p class="mt-1.5 text-[13.5px] leading-[1.45] font-medium text-indigo-deep">
                                                {{ $notice['title'] }}
                                            </p>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                            <a href="{{ zim_url('notices.index') }}"
                               class="focus-ring mt-5 inline-flex items-center gap-2 rounded-full border border-[#aaa396]/60 bg-[#e8e5de] px-4 py-2 text-[12.5px] font-semibold text-[#514c45] transition-all duration-300 hover:border-[#57534e] hover:bg-[#57534e] hover:text-white">
                                {{ __('View notice board') }}
                                <x-ico name="arrow-right" class="h-3.5 w-3.5 text-[#766b5c] transition-transform duration-300 group-hover:translate-x-1" />
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Showreel controls --}}
            @if (count($heroClips) > 1)
                <div class="flex items-center justify-between gap-4 border-t border-white/12 py-5">
                    <p class="text-[11px] font-semibold tracking-[0.18em] text-white/55 uppercase">
                        {{ __('Showreel') }}
                        <span class="ml-2 tabular-nums text-amber-soft" x-text="String(i + 1).padStart(2, '0') + ' / {{ str_pad((string) count($heroClips), 2, '0', STR_PAD_LEFT) }}'"></span>
                    </p>

                    <div class="flex items-center gap-3">
                        <button type="button" @click="prev()"
                                class="focus-ring flex h-9 w-9 items-center justify-center rounded-full border border-white/25 bg-white/5 text-white backdrop-blur-sm transition-colors hover:border-amber/60 hover:bg-amber/15">
                            <span class="sr-only">{{ __('messages.ui.previous_slide') }}</span>
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 6l-6 6 6 6"/>
                            </svg>
                        </button>

                        <div class="flex items-center gap-1.5" role="tablist" aria-label="{{ __('Showreel clips') }}">
                            @foreach ($heroClips as $n => $clip)
                                <button type="button" role="tab" @click="go({{ $n }})"
                                        :aria-selected="i === {{ $n }} ? 'true' : 'false'"
                                        :class="i === {{ $n }} ? 'w-7 bg-amber' : 'w-2.5 bg-white/35 hover:bg-white/65'"
                                        class="h-1.5 rounded-full transition-all duration-300">
                                    <span class="sr-only">{{ (__('Clip') . ' ') }}{{ $n + 1 }}</span>
                                </button>
                            @endforeach
                        </div>

                        <button type="button" @click="next()"
                                class="focus-ring flex h-9 w-9 items-center justify-center rounded-full border border-white/25 bg-white/5 text-white backdrop-blur-sm transition-colors hover:border-amber/60 hover:bg-amber/15">
                            <span class="sr-only">{{ __('messages.ui.next_slide') }}</span>
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/>
                            </svg>
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- Notice ticker --}}
    <x-ticker :items="$notices['items'] ?? []"
              :label="$notices['heading'] ?? __('Notices')"
              :href="zim_url('notices.index')"
              :speed="$content['home']['ticker_speed'] ?? 46" />

    {{-- ============================================================
         01 · Gateway — a copper-ruled ledger on warm ivory.
         ============================================================ --}}
    <section class="bg-[#faf7f1] py-16 md:py-22">
        <div class="shell">
            <div class="flex flex-wrap items-end justify-between gap-x-8 gap-y-4">
                <div>
                    <p class="eyebrow text-copper-deep">{{ __('Current') }}</p>
                    <h2 class="display mt-2.5 text-[1.8rem] text-indigo-deep md:text-[2.15rem]">{{ __('Latest from the Commission') }}</h2>
                </div>
                <span class="hidden h-px flex-1 bg-gradient-to-r from-copper/35 to-transparent sm:block" aria-hidden="true"></span>
                <a href="{{ zim_url('news.index') }}" data-reveal
                   class="focus-ring group inline-flex items-center gap-2 rounded-full border border-copper/30 bg-white px-4 py-2 text-[12.5px] font-semibold text-copper-deep transition-colors hover:border-copper hover:bg-copper hover:text-white">
                    {{ __('All news') }}
                    <x-ico name="arrow-right" class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1" />
                </a>
            </div>

            <div class="mt-10 grid overflow-hidden rounded-2xl border border-[#e4dccf] bg-white shadow-[0_14px_40px_-26px_rgba(60,40,25,0.22)] sm:grid-cols-2">
                @foreach ([
                    ['title' => 'Latest News', 'href' => zim_url('news.index'),
                     'body' => 'Updates, announcements and stories from ZIMNATCOM and UNESCO.'],
                    ['title' => 'Publications', 'href' => zim_url('publications.index'),
                     'body' => 'Reports, guidelines, policies and UNESCO resources.'],
                    ['title' => 'Events Calendar', 'href' => zim_url('events.index'),
                     'body' => 'Workshops, conferences, international observances and missions.'],
                    ['title' => 'Opportunities', 'href' => zim_url('opportunities'),
                     'body' => 'Fellowships, grants, calls for participation and partnerships.'],
                ] as $i => $row)
                    <a href="{{ $row['href'] }}" data-reveal data-reveal-delay="{{ $i * 70 }}"
                       class="focus-ring group relative flex items-start gap-5 border-b border-[#e9e2d6] p-7 transition-all duration-300 hover:bg-copper-tint/60 sm:odd:border-r sm:[&:nth-last-child(-n+2)]:border-b-0 last:border-b-0">
                        <span class="font-serif text-[1.65rem] leading-none tabular-nums text-copper/55 transition-colors duration-300 group-hover:text-copper-deep"
                              aria-hidden="true">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-[13px] font-bold tracking-[0.12em] text-indigo-deep uppercase transition-colors group-hover:text-copper-deep">{{ __($row['title']) }}</span>
                            <span class="mt-2 block text-[13.5px] leading-relaxed text-[#5f6a78]">{{ __($row['body']) }}</span>
                        </span>
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-transparent text-copper/55 transition-all duration-300 group-hover:border-copper/30 group-hover:bg-white group-hover:text-copper-deep">
                            <x-ico name="arrow-right" class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-0.5" />
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============================================================
         02 · About — sage field, teal frame, parchment plate.
         ============================================================ --}}
    <section class="relative overflow-hidden border-y border-[#dae3d4] bg-[#eef2e9] py-16 md:py-22">
        <div class="pointer-events-none absolute -bottom-28 -left-24 h-96 w-96 rounded-full bg-amber/15 blur-3xl" aria-hidden="true"></div>

        <div class="shell relative">
            <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-16">
                <div class="lg:col-span-6" data-reveal>
                    <div class="relative">
                        <span class="absolute -top-4 -left-4 h-28 w-28 rounded-tl-2xl border-t-2 border-l-2 border-teal/45"
                              aria-hidden="true"></span>
                        <div class="relative overflow-hidden rounded-2xl shadow-[0_26px_55px_-22px_rgba(20,40,45,0.32)] ring-1 ring-teal/15">
                            <img src="{{ \App\Support\Site::image('images/great-zim-view.jpg') }}"
                                 alt="{{ __('The Great Zimbabwe stone enclosure') }}"
                                 class="aspect-[4/3] w-full object-cover transition-transform duration-[1200ms] ease-out hover:scale-[1.03]"
                                 loading="lazy" decoding="async">
                        </div>
                        <span class="absolute -right-4 -bottom-4 h-28 w-28 rounded-br-2xl border-r-2 border-b-2 border-copper/55"
                              aria-hidden="true"></span>
                    </div>
                </div>

                <div class="lg:col-span-6" data-reveal data-reveal-delay="140">
                    <p class="eyebrow text-teal">{{ $content['org']['abbreviation'] }}</p>
                    <h2 class="display mt-3 text-[1.8rem] leading-tight text-indigo-deep md:text-[2.2rem]">
                        {{ __('Zimbabwe National Commission for UNESCO') }}
                    </h2>
                    <div class="mt-5 flex items-center gap-3" aria-hidden="true">
                        <span class="h-[2px] w-14 bg-gradient-to-r from-teal to-amber"></span>
                        <span class="h-1 w-1 rotate-45 bg-copper"></span>
                    </div>

                    <p class="mt-5 text-[14.5px] leading-relaxed text-[#4c5a58]">{{ $content['home']['intro'][0] }}</p>
                    <p class="mt-3 text-[14.5px] leading-relaxed text-[#4c5a58]">{{ $content['home']['intro'][1] }}</p>

                    <dl class="mt-7 grid grid-cols-2 gap-4">
                        <div class="rounded-xl border border-teal/18 bg-white/90 px-5 py-4 shadow-sm backdrop-blur-sm">
                            <dt class="eyebrow text-teal">{{ __('Established') }}</dt>
                            <dd class="mt-1.5 font-serif text-[16px] font-semibold text-indigo-deep">{{ $content['org']['established'] }}</dd>
                        </div>
                        <div class="rounded-xl border border-teal/18 bg-white/90 px-5 py-4 shadow-sm backdrop-blur-sm">
                            <dt class="eyebrow text-teal">{{ __('UNESCO member since') }}</dt>
                            <dd class="mt-1.5 font-serif text-[16px] font-semibold text-indigo-deep">{{ $content['org']['member_state_since'] }}</dd>
                        </div>
                    </dl>

                    <a href="{{ zim_url('about') }}"
                       class="focus-ring group mt-8 inline-flex items-center gap-2.5 rounded-full bg-teal-deep px-6 py-3 text-[13px] font-semibold text-white shadow-[0_14px_30px_-14px_rgba(13,47,61,0.75)] transition-all duration-300 hover:-translate-y-0.5 hover:bg-teal">
                        {{ __('More About Us') }}
                        <x-ico name="arrow-right" class="h-4 w-4 transition-transform group-hover:translate-x-1" />
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
         03 · Services — an editorial directory, not another card grid.
         ============================================================ --}}
    <section class="relative isolate overflow-hidden border-y border-[#e4ddd3] bg-[#f7f5f0] py-16 text-walnut-deep md:py-24">
        <div class="pointer-events-none absolute -top-40 right-0 h-[30rem] w-[30rem] rounded-full bg-amber/10 blur-3xl" aria-hidden="true"></div>

        <div class="shell relative">
            <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
                <div class="lg:col-span-4 lg:pt-5" data-reveal>
                    <p class="eyebrow text-copper-deep">{{ __('messages.ui.what_we_do') }}</p>
                    <h2 class="display mt-4 text-[2.1rem] leading-[1.05] text-walnut-deep md:text-[2.7rem]">{{ __('Our Services') }}</h2>
                    <span class="mt-6 block h-[2px] w-14 bg-copper" aria-hidden="true"></span>
                    <p class="mt-6 max-w-sm text-[14.5px] leading-[1.8] text-[#62584f]">{{ __('messages.ui.services_lead') }}</p>

                    <a href="{{ zim_url('programmes.index') }}"
                       class="focus-ring group mt-8 inline-flex items-center gap-3 rounded-full bg-walnut-deep px-5 py-3 text-[13px] font-semibold text-white transition-all duration-300 hover:-translate-y-0.5 hover:bg-copper-deep">
                        {{ __('messages.ui.all_programmes') }}
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-white/15">
                            <x-ico name="arrow-right" class="h-3.5 w-3.5 transition-transform duration-200 group-hover:translate-x-0.5" />
                        </span>
                    </a>

                    <figure class="relative mt-9 aspect-[4/3] max-w-md overflow-hidden rounded-2xl border border-[#e3d7c8] bg-[#e7ddd0] shadow-[0_18px_40px_-24px_rgba(56,41,31,0.45)]">
                        <img src="{{ \App\Support\Site::image('images/news/science-partnership.jpg') }}"
                             alt="{{ __('Young Zimbabwean people collaborating around digital technology') }}"
                             class="h-full w-full object-cover transition-transform duration-700 hover:scale-[1.03]"
                             loading="lazy" decoding="async">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#17130f]/75 via-transparent to-transparent" aria-hidden="true"></div>
                        <figcaption class="absolute inset-x-0 bottom-0 p-5 text-white">
                            <span class="eyebrow text-amber-soft">{{ __('Knowledge in action') }}</span>
                            <span class="mt-1.5 block font-serif text-[1.15rem] font-semibold">{{ __('Building Zimbabwe’s future together') }}</span>
                        </figcaption>
                    </figure>
                </div>

                <div class="lg:col-span-8">
                    <div class="border-t border-[#d8cfc2]">
                        @php
                            $serviceImages = [
                                'education' => 'images/news/digital-education.jpg',
                                'sciences' => 'images/news/science-partnership.jpg',
                                'social-and-human-sciences' => 'images/programme-science.jpg',
                                'culture' => 'images/news/heritage-conference.jpg',
                                'communication-and-information' => 'images/news/digital-education.jpg',
                            ];
                        @endphp
                        @foreach ($sectors as $sector)
                            <a href="{{ zim_url('programmes.sector', ['sector' => $sector['slug']]) }}"
                               data-reveal data-reveal-delay="{{ $loop->index * 55 }}"
                               class="focus-ring group relative flex items-center gap-4 border-b border-[#d8cfc2] px-3 py-5 transition-colors duration-300 hover:bg-white/75 sm:gap-6 sm:px-5 sm:py-6">
                                <span class="w-8 shrink-0 font-serif text-[13px] tabular-nums tracking-wider text-copper/75 transition-colors group-hover:text-copper-deep" aria-hidden="true">
                                    {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <span class="h-12 w-12 shrink-0 overflow-hidden rounded-xl border border-white shadow-[0_3px_10px_-4px_rgba(36,27,23,0.35)] ring-1 ring-[#d8cfc2] transition-all duration-300 group-hover:scale-[1.04] group-hover:ring-copper/55 sm:h-14 sm:w-14">
                                    <img src="{{ \App\Support\Site::image($serviceImages[$sector['slug']] ?? 'images/news/digital-education.jpg') }}"
                                         alt=""
                                         class="h-full w-full object-cover"
                                         loading="lazy" decoding="async">
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block font-serif text-[1.05rem] font-semibold text-walnut-deep transition-transform duration-300 group-hover:translate-x-1 group-hover:text-copper-deep sm:text-[1.2rem]">
                                        {{ $sector['name'] }}
                                    </span>
                                    <span class="mt-1 block text-[12.5px] leading-relaxed text-[#62584f] sm:text-[13px]">
                                        {{ $sector['card'] }}
                                    </span>
                                </span>
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-copper-deep transition-all duration-300 group-hover:translate-x-1 group-hover:bg-copper-deep group-hover:text-white">
                                    <x-ico name="arrow-right" class="h-4 w-4" />
                                </span>
                            </a>
                        @endforeach
                    </div>
                    <p class="mt-5 text-right text-[11px] font-semibold tracking-[0.13em] text-[#81776b] uppercase">
                        {{ trans_choice('messages.ui.programme_count', count($sectors)) }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
         04 · In Focus — lilac-grey gallery, copper eyebrows.
         ============================================================ --}}
    <section class="relative isolate overflow-hidden bg-[#f6f4f1] py-16 md:py-22">
        <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-copper/45 to-transparent" aria-hidden="true"></div>

        <div class="shell">
            <x-section-heading
                align="center"
                eyebrow-color="text-copper-deep"
                :eyebrow="__('In Focus')"
                title="{{ $content['home']['featured']['heading'] }}"
                :lead="__('Selected UNESCO initiatives currently being implemented with Zimbabwean institutions and partners.')" />

            <div class="mt-11 grid gap-7 md:grid-cols-3">
                @foreach ($featured as $item)
                    <a href="{{ zim_href($item['route']) }}"
                       data-reveal data-reveal-delay="{{ $loop->index * 90 }}"
                       class="initiative-card focus-ring group relative block h-[420px] overflow-hidden rounded-2xl border border-[#e3ddd3] bg-[#e6dfd5] shadow-[0_14px_36px_-24px_rgba(60,40,25,0.24)] transition-all duration-300 hover:-translate-y-1.5 hover:border-copper/50 hover:shadow-[0_26px_52px_-24px_rgba(143,77,36,0.32)] sm:h-[450px]">
                        <div class="absolute inset-0 overflow-hidden">
                            <img src="{{ \App\Support\Site::image($item['image']) }}" alt=""
                                 class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.04]"
                                 loading="lazy" decoding="async">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#101a2b]/65 via-transparent to-transparent"
                                 aria-hidden="true"></div>
                        </div>

                        <div class="initiative-panel">
                            <div class="initiative-heading">
                            <p class="eyebrow text-copper-deep">{{ $item['kind'] }}</p>
                            <h3 class="mt-2 font-serif text-[1.25rem] font-semibold leading-snug text-indigo-deep">
                                {{ $item['name'] }}
                            </h3>
                            </div>
                            <div class="initiative-details">
                            <p class="mt-4 text-[13.5px] leading-relaxed text-[#5f6a78]">
                                {{ \Illuminate\Support\Str::limit($item['description'], 120) }}
                            </p>
                            <span class="mt-5 inline-flex items-center gap-2 text-[12.5px] font-semibold text-copper-deep">
                                {{ __('Read more') }}
                                <x-ico name="arrow-right" class="h-3.5 w-3.5 transition-transform duration-200 group-hover:translate-x-1" />
                            </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta-band
        :title="__('Work with the Commission')"
        :body="__('ZIMNATCOM works with Government institutions, universities, research organisations, cultural institutions, media organisations, civil society, communities, development partners and the private sector.')"
        image="images/cta-section.jpg"
        :links="[
            ['label' => __('Partnerships'), 'href' => zim_url('partnerships')],
            ['label' => __('Contact the Secretariat'), 'href' => zim_url('contact'), 'style' => 'secondary'],
        ]" />

@endsection
