@extends('layouts.app')

@section('title', __('Governance and Secretariat — ZIMNATCOM for UNESCO'))
@section('meta_description', __('How the Zimbabwe National Commission for UNESCO is organised within the national institutional framework, and how the ZIMNATCOM Secretariat supports the Commission\'s mandate.'))

@section('content')

    <x-page-hero
        :eyebrow="__('About the Commission')"
        :title="__('Governance and Secretariat')"
        :lead="$governance['lead']"
        :breadcrumbs="[
            ['label' => 'About', 'href' => zim_url('about')],
            ['label' => __('Governance and Secretariat')],
        ]" />

    <x-section-nav />

    {{-- ============================================================
         01 · Leadership — portraiture in formal oval frames with a quiet
         gold edge, paired with a clean typographic nameplate.
         ============================================================ --}}
    @if (! empty($leadership))
        <section class="relative isolate overflow-hidden border-b border-stone-deep bg-white py-16 md:py-24">
            <div class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-px bg-gradient-to-r from-transparent via-gold/40 to-transparent" aria-hidden="true"></div>

            <div class="shell">
                <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                    <div data-reveal>
                        <p class="eyebrow flex items-center gap-3 text-gold-ink">
                            <span class="h-px w-8 bg-gold/50" aria-hidden="true"></span>
                            {{ __('Leadership') }}
                        </p>
                        <h2 class="display mt-3 text-[1.85rem] text-navy md:text-[2.35rem]">{{ __('Commission Leadership') }}</h2>
                    </div>
                </div>

                <ul class="mt-12 grid gap-10 sm:grid-cols-2 lg:grid-cols-3 lg:gap-8">
                    @foreach ($leadership as $person)
                        <li class="group" data-reveal data-reveal-delay="{{ $loop->index * 90 }}">
                            <div class="relative mx-auto aspect-[4/5] w-full max-w-[280px] overflow-hidden rounded-[50%] border-2 border-[#085e86]/65 bg-parchment p-1 shadow-lift transition-all duration-300 group-hover:border-[#085e86] group-hover:shadow-[0_24px_50px_-24px_rgba(8,94,134,0.38)]">
                                <div class="h-full w-full overflow-hidden rounded-[50%] ring-1 ring-gold/20">
                                    <img src="{{ \App\Support\Site::image($person['photo']) }}"
                                         alt="{{ $person['name'] }}, {{ $person['role'] }}"
                                         class="h-full w-full object-cover transition-transform duration-[1000ms] ease-out group-hover:scale-[1.04]"
                                         style="object-position: {{ $person['focus'] ?? '50% 20%' }}"
                                         width="900" height="1125" loading="lazy" decoding="async">
                                </div>
                            </div>

                            <div class="mt-4 text-center">
                                <h3 class="font-serif text-[1.2rem] leading-snug font-semibold text-navy">{{ $person['name'] }}</h3>
                                <p class="mt-1.5 text-[10.5px] font-bold tracking-[0.16em] text-gold-ink uppercase">{{ $person['role'] }}</p>
                                @if (! empty($person['note']))
                                    <p class="mt-1.5 text-[13px] leading-relaxed text-slate-ink/75">{{ $person['note'] }}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- ============================================================
         02 · Framework — the mandate rail. Three institutions sit on a
         single gold line, left to right, so the hierarchy is read as a
         chain rather than three unrelated cards.
         ============================================================ --}}
    <section class="bg-white py-16 md:py-20">
        <div class="shell">
            <div class="max-w-3xl" data-reveal>
                <x-section-heading :eyebrow="__('Framework')" :title="__('Working within national structures')" rule />
                <div class="prose-gov mt-7">
                    @foreach ($governance['body'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>

            @php
                $rail = [
                    ['icon' => 'flag', 'title' => __('Government of Zimbabwe'), 'body' => __('Responsible ministries, departments and agencies, together with national institutions, provide the national policy and institutional context for Zimbabwe\'s engagement with UNESCO.')],
                    ['icon' => 'institution', 'title' => __('Zimbabwe National Commission for UNESCO'), 'body' => (__('The Commission operates as the national coordinating mechanism for UNESCO-related programmes and activities, situated under the') . ' ') . zim_content('org.ministry') . '.'],
                    ['icon' => 'globe', 'title' => __('UNESCO and other National Commissions'), 'body' => __('The Commission works with UNESCO and with National Commissions for UNESCO in other Member States to facilitate international cooperation and participation in UNESCO programmes and processes.')],
                ];
            @endphp

            <div class="relative mt-14">
                {{-- the rail --}}
                <div class="pointer-events-none absolute top-5 right-0 left-0 hidden h-px bg-gradient-to-r from-gold/15 via-gold/70 to-gold/15 md:block"
                     aria-hidden="true"></div>

                <ul class="grid gap-10 md:grid-cols-3 md:gap-8">
                    @foreach ($rail as $block)
                        <li class="relative" data-reveal data-reveal-delay="{{ $loop->index * 110 }}">
                            <span class="relative z-10 flex h-10 w-10 items-center justify-center rounded-full bg-navy text-gold-soft ring-4 ring-white">
                                <x-ico :name="$block['icon']" class="h-5 w-5" />
                            </span>

                            <span class="mt-5 block text-[10.5px] font-bold tracking-[0.18em] text-gold-ink uppercase tabular-nums">
                                {{ __('Step') }} {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <h3 class="mt-1.5 font-serif text-[1.1rem] leading-snug font-semibold text-navy">{{ $block['title'] }}</h3>
                            <p class="mt-2.5 text-[14px] leading-relaxed text-slate-ink/80">{{ $block['body'] }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- ============================================================
         03 · Secretariat — warm paper. The note is set as a pinned
         slip, and the programme areas as a ruled register.
         ============================================================ --}}
    <section class="border-y border-gold/25 bg-parchment py-16 md:py-20">
        <div class="shell">
            <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
                <div class="lg:col-span-5" data-reveal>
                    <x-section-heading :eyebrow="__('Day-to-day coordination')" :title="$secretariat['heading']" />
                    <div class="prose-gov mt-7">
                        @foreach ($secretariat['body'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <p class="relative mt-7 overflow-hidden rounded-lg bg-white/70 py-4 pr-5 pl-6 text-[14px] leading-relaxed text-slate-ink ring-1 ring-gold/25">
                        <span class="absolute inset-y-0 left-0 w-1 bg-gradient-to-b from-gold to-gold/30" aria-hidden="true"></span>
                        {{ $secretariat['note'] }}
                    </p>
                </div>

                <div class="lg:col-span-7" data-reveal data-reveal-delay="120">
                    <div class="overflow-hidden rounded-xl bg-white shadow-card ring-1 ring-stone-deep">
                        <div class="flex items-center justify-between gap-4 border-b border-gold/25 px-6 py-4">
                            <p class="text-[10.5px] font-bold tracking-[0.18em] text-navy uppercase">{{ __('Programme Areas') }}</p>
                            <span class="h-1.5 w-1.5 rotate-45 bg-gold" aria-hidden="true"></span>
                        </div>

                        <ul class="divide-y divide-stone-deep/70">
                            @foreach ($secretariat['areas'] as $area)
                                @php
                                    $slug = match ($area) {
                                        __('Education') => 'education',
                                        'Sciences' => 'sciences',
                                        __('Social and Human Sciences') => 'social-and-human-sciences',
                                        'Culture' => 'culture',
                                        __('Communication and Information') => 'communication-and-information',
                                        default => null,
                                    };
                                @endphp
                                <li>
                                    @if ($slug)
                                        <a href="{{ zim_url('programmes.sector', ['sector' => $slug]) }}"
                                           class="focus-ring group flex items-center gap-4 px-6 py-4 transition-colors hover:bg-gold-tint/50">
                                            <span class="font-serif text-[13px] tabular-nums text-gold-ink">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                            <span class="min-w-0 flex-1 font-serif text-[1rem] font-semibold text-navy">{{ $area }}</span>
                                            <x-ico name="arrow-right" class="h-4 w-4 shrink-0 text-gold opacity-0 transition-all duration-300 group-hover:translate-x-0.5 group-hover:opacity-100" />
                                        </a>
                                    @else
                                        <div class="flex items-center gap-4 px-6 py-4">
                                            <span class="font-serif text-[13px] tabular-nums text-gold-ink">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                            <span class="font-serif text-[1rem] font-semibold text-navy">{{ $area }}</span>
                                        </div>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
         04 · Legal status — a charter panel: ink ground, serif prose,
         the founding year struck large as a watermark.
         ============================================================ --}}
    <section class="bg-white py-16 md:py-20">
        <div class="shell">
            <div class="relative isolate overflow-hidden rounded-2xl bg-parchment-deep px-7 py-10 ring-1 ring-gold/30 md:px-12 md:py-14" data-reveal>
                <span class="pointer-events-none absolute -top-6 right-4 font-serif text-[9rem] leading-none text-navy/[0.06] select-none md:text-[12rem]"
                      aria-hidden="true">{{ zim_content('org.established_year') }}</span>

                <div class="relative grid gap-10 lg:grid-cols-12 lg:gap-16">
                    <div class="lg:col-span-4">
                        <p class="eyebrow text-gold-ink">{{ __('Establishment') }}</p>
                        <h2 class="display mt-3 text-[1.6rem] text-navy md:text-[1.9rem]">{{ $legal['heading'] }}</h2>
                        <span class="mt-5 block h-px w-12 bg-gold" aria-hidden="true"></span>
                    </div>

                    <div class="lg:col-span-8">
                        <div class="prose-gov">
                            @foreach ($legal['body'] as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>

                        <div class="mt-8 flex flex-wrap gap-3">
                            <a href="{{ zim_url('about') }}"
                               class="focus-ring inline-flex items-center gap-2 rounded-md border border-navy/25 px-5 py-3 text-[14px] font-semibold text-navy transition-colors hover:border-navy/60 hover:bg-white/60">
                                {{ __('About the Commission') }}
                            </a>
                            <a href="{{ zim_url('contact') }}"
                               class="focus-ring group inline-flex items-center gap-2 rounded-md bg-navy px-5 py-3 text-[14px] font-semibold text-white transition-colors hover:bg-unesco-deep">
                                {{ __('Contact the Secretariat') }}
                                <x-ico name="arrow-right" class="h-4 w-4 transition-transform group-hover:translate-x-1" />
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
