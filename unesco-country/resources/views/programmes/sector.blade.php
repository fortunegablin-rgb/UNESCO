@extends('layouts.app')

@section('title', $sector['name'] . (' ' . __('— UNESCO Programmes | ZIMNATCOM')))
@section('meta_description', \Illuminate\Support\Str::limit($sector['card'], 155))

@section('content')

    <x-page-hero
        :eyebrow="$sector['eyebrow']"
        :title="$sector['name']"
        :lead="$sector['card']"
        :image="$sector['image']"
        :breadcrumbs="[
            ['label' => 'Programmes', 'href' => zim_url('programmes.index')],
            ['label' => $sector['name']],
        ]" />

    <x-section-nav />

    {{-- Soft neutral canvas --}}
    <div class="bg-[#f7f5f0]">

    {{-- Introduction --}}
    <section class="bg-white/55 py-12 md:py-14">
        <div class="shell">
            <div class="grid items-start gap-10 lg:grid-cols-12 lg:gap-16">
                <div class="lg:col-span-7">
                    <x-section-heading :eyebrow="__('Overview')" title="UNESCO and {{ $sector['name'] }}" rule />
                    <div class="prose-gov mt-5">
                        @foreach ($sector['intro'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </div>

                <aside class="lg:col-span-5">
                    <div class="rounded-2xl border border-[#e3ddd3] bg-white p-6 shadow-[0_14px_34px_-24px_rgba(60,40,25,0.22)]">
                        <p class="eyebrow text-copper-deep">{{ __('Priority Areas') }}</p>
                        <span class="mt-3 mb-3 block h-px w-10 bg-copper/60" aria-hidden="true"></span>
                        <ul class="space-y-0">
                            @foreach ($sector['priority_areas'] as $area)
                                <li class="flex items-start gap-3 border-b border-stone-deep py-1.5 text-[13px] leading-snug text-slate-ink last:border-b-0">
                                    <span class="mt-[6px] h-1.5 w-1.5 shrink-0 rounded-full bg-gold" aria-hidden="true"></span>
                                    <span class="pretty">{{ $area }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- Programmes in this sector — a bento arrangement: one filled feature
         tile carrying the lead programme, then a tighter grid of the rest.
         Each area of competence supplies its own accent colour. --}}
    @php
        $accent = match ($sector['slug']) {
            'education' => '#8f5606',
            'sciences' => '#0f766e',
            'social-and-human-sciences' => '#8b3a62',
            'culture' => '#9a3412',
            'communication-and-information' => '#4338ca',
            default => '#8a6a1f',
        };

        // Some sectors key their programmes by slug rather than by position,
        // so reindex before picking the feature — an integer lookup against a
        // slug-keyed list returns nothing and the tile silently disappears.
        $programmes = collect($sector['programmes'])->values();

        $featureIndex = $programmes->search(fn ($p) => ! empty($p['featured']));
        $featureIndex = $featureIndex === false ? 0 : $featureIndex;

        $feature = $programmes->get($featureIndex);
        $programmeCards = $programmes;
        $programmePhotos = match ($sector['slug']) {
            'education' => ['images/news/digital-education.jpg', 'images/programme-education.jpg', 'images/news/science-partnership.jpg'],
            'sciences' => ['images/news/science-partnership.jpg', 'images/programme-science.jpg', 'images/news/digital-education.jpg'],
            'social-and-human-sciences' => ['images/programme-science.jpg', 'images/news/digital-education.jpg', 'images/news/science-partnership.jpg'],
            'culture' => ['images/news/heritage-conference.jpg', 'images/programme-culture.jpg', 'images/great-zimbabwe.jpg'],
            'communication-and-information' => ['images/news/digital-education.jpg', 'images/programme-communication.jpg', 'images/news/science-partnership.jpg'],
            default => [$sector['image']],
        };
    @endphp

    <section class="accent-tint border-y border-[#e3ddd3] py-16 md:py-20" style="--accent: {{ $accent }}">
        <div class="shell">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div>
                    <p class="eyebrow accent-text">Programmes</p>
                    <h2 class="display mt-3 text-[1.8rem] text-navy md:text-[2.1rem]">{{ $sector['name'] }} programmes</h2>
                    <span class="accent-bg mt-5 block h-0.5 w-12" aria-hidden="true"></span>
                </div>
                <p class="max-w-sm text-[13.5px] leading-relaxed text-slate-ink/70">
                    {{ __('Explore the programmes coordinated under this area of competence.') }}
                </p>
            </div>

            @if ($programmeCards->isNotEmpty())
                {{-- Programme catalogue: an editorial register, not card tiles. --}}
                <div class="mt-10 overflow-hidden rounded-[1.5rem] border border-[#e3ddd3] bg-[#fbfaf7] shadow-[0_18px_48px_-34px_rgba(60,40,25,0.28)]">
                    <div class="flex flex-wrap items-end justify-between gap-4 border-b border-[#e3ddd3] bg-white/70 px-5 py-5 sm:px-7">
                        <div>
                            <p class="eyebrow accent-text">{{ $sector['name'] }} portfolio</p>
                            <h3 class="mt-1.5 font-serif text-[1.25rem] font-semibold text-navy">{{ __('Programmes and initiatives') }}</h3>
                        </div>
                        <span class="text-[10px] font-bold tracking-[0.14em] text-slate-ink/55 uppercase">{{ $programmeCards->count() }} initiatives</span>
                    </div>

                    <ol class="divide-y divide-[#e3ddd3]">
                        @foreach ($programmeCards as $programme)
                            @php
                                $registerImage = $programmePhotos[$loop->index % count($programmePhotos)];
                                $isFeature = $programme['slug'] === ($feature['slug'] ?? null);
                            @endphp
                            <li>
                                <a href="{{ zim_url('programmes.programme', ['sector' => $sector['slug'], 'programme' => $programme['slug']]) }}"
                                   class="focus-ring group relative grid items-center gap-4 px-5 py-5 transition-colors hover:bg-white sm:grid-cols-[3rem_7rem_minmax(0,1fr)_2.5rem] sm:gap-5 sm:px-7 sm:py-6">
                                    <span class="font-serif text-[1.45rem] tabular-nums text-copper/65 transition-colors group-hover:text-copper-deep" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="relative hidden h-[76px] w-28 overflow-hidden rounded-lg bg-[#e6dfd5] sm:block">
                                        <img src="{{ \App\Support\Site::image($registerImage) }}" alt="" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy" decoding="async">
                                        <span class="absolute inset-0 bg-gradient-to-t from-[#101a2b]/20 to-transparent" aria-hidden="true"></span>
                                    </span>
                                    <span class="min-w-0">
                                        <span class="flex flex-wrap items-center gap-x-3 gap-y-1">
                                            <span class="text-[9px] font-bold tracking-[0.15em] text-copper-deep uppercase">{{ $programme['kind'] ?? 'Programme' }}</span>
                                            @if ($isFeature)
                                                <span class="rounded-full bg-[#f4e7d4] px-2 py-0.5 text-[8px] font-bold tracking-[0.1em] text-[#75440a] uppercase">{{ __('Featured') }}</span>
                                            @endif
                                        </span>
                                        <span class="mt-1 block font-serif text-[1.08rem] font-semibold leading-snug text-navy transition-colors group-hover:text-unesco-deep sm:text-[1.2rem]">{{ $programme['name'] }}</span>
                                        <span class="mt-1.5 block max-w-3xl text-[12px] leading-relaxed text-slate-ink/70 sm:text-[13px]">{{ $programme['summary'] }}</span>
                                    </span>
                                    <span class="hidden h-9 w-9 items-center justify-center rounded-full border border-[#ddd5ca] text-unesco-deep transition-all group-hover:translate-x-0.5 group-hover:border-unesco-deep group-hover:bg-unesco-deep group-hover:text-white sm:flex">
                                        <x-ico name="arrow-right" class="h-4 w-4" />
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ol>
                </div>
            @else
            @if ($feature)
                {{-- Featured programme — a cinematic editorial banner. --}}
                <a href="{{ zim_url('programmes.programme', ['sector' => $sector['slug'], 'programme' => $feature['slug']]) }}"
                   class="focus-ring group relative mt-10 block min-h-[290px] overflow-hidden rounded-[1.5rem] bg-[#101a2b] text-white shadow-[0_24px_60px_-30px_rgba(16,26,43,0.58)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_32px_70px_-30px_rgba(16,26,43,0.7)] md:min-h-[340px]">
                    <img src="{{ \App\Support\Site::image($sector['image']) }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-65 transition-transform duration-700 group-hover:scale-[1.035]" loading="lazy" decoding="async" aria-hidden="true">
                    <span class="absolute inset-0 bg-gradient-to-r from-[#101a2b]/95 via-[#101a2b]/75 to-[#101a2b]/15" aria-hidden="true"></span>
                    <span class="absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r from-white/75 via-white/25 to-transparent" aria-hidden="true"></span>

                    <div class="relative flex min-h-[290px] flex-col justify-between gap-8 p-7 sm:p-9 md:min-h-[340px] md:flex-row md:items-end md:p-11">
                        <div class="max-w-2xl">
                            <p class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-3 py-1.5 text-[10px] font-bold tracking-[0.16em] text-white/90 uppercase backdrop-blur-sm">
                                <span class="h-1.5 w-1.5 rounded-full bg-amber-soft" aria-hidden="true"></span>
                                {{ $feature['kind'] ?? 'Programme' }}
                            </p>
                            @if (! empty($feature['featured']))
                                <p class="mt-5 text-[10px] font-bold tracking-[0.2em] text-amber-soft uppercase">{{ __('Featured initiative') }}</p>
                            @endif
                            <h3 class="mt-2 font-serif text-[1.8rem] leading-tight font-semibold sm:text-[2.2rem] md:text-[2.65rem]">{{ $feature['name'] }}</h3>
                            <p class="mt-3 max-w-xl text-[14px] leading-relaxed text-white/80 md:text-[15px]">{{ $feature['summary'] }}</p>
                        </div>

                        <span class="inline-flex w-fit shrink-0 items-center gap-3 rounded-full bg-white px-5 py-3 text-[12.5px] font-semibold text-navy shadow-lg transition-all group-hover:bg-[#e8f5fa]">
                            {{ __('Discover programme') }}
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-navy text-white transition-transform group-hover:translate-x-0.5">
                                <x-ico name="arrow-right" class="h-3.5 w-3.5" />
                            </span>
                        </span>
                    </div>
                </a>
            @endif

            @if ($programmeCards->isNotEmpty())
                <ul class="mt-8 grid items-stretch gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
                    @foreach ($programmeCards as $programme)
                        @php
                            $cardImage = $programmePhotos[$loop->index % count($programmePhotos)];
                            $isFeature = $programme['slug'] === ($feature['slug'] ?? null);
                        @endphp
                        <li class="programme-card group relative h-[390px] min-w-0 overflow-hidden rounded-[1.5rem] bg-[#101a2b] shadow-[0_18px_42px_-24px_rgba(16,26,43,0.45)] ring-1 ring-black/5 transition-all duration-500 ease-out hover:-translate-y-1.5 hover:shadow-[0_30px_62px_-26px_rgba(16,26,43,0.52)] sm:h-[420px]">
                            <img src="{{ \App\Support\Site::image($cardImage) }}" alt="" class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.07]" loading="lazy" decoding="async" aria-hidden="true">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#101a2b]/55 via-[#101a2b]/5 to-[#101a2b]/15 transition-opacity duration-500 group-hover:opacity-70" aria-hidden="true"></div>
                            <span class="absolute inset-x-0 top-0 h-1 accent-bg" aria-hidden="true"></span>

                            <span class="absolute top-5 left-5 z-10 rounded-full border border-white/35 bg-[#101a2b]/40 px-3 py-1.5 text-[9px] font-bold tracking-[0.15em] text-white/95 uppercase backdrop-blur-md">
                                {{ $programme['kind'] ?? 'Programme' }}
                            </span>
                            <span class="absolute top-4 right-5 z-10 font-serif text-[2.4rem] leading-none text-white/65 drop-shadow" aria-hidden="true">
                                {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>

                            <div class="programme-card-copy">
                                @if ($isFeature)
                                    <p class="mb-2 text-[9px] font-bold tracking-[0.18em] text-copper-deep uppercase">{{ __('Featured initiative') }}</p>
                                @elseif (! empty($programme['abbr']))
                                    <p class="mb-2 text-[10px] font-bold tracking-[0.18em] text-copper-deep uppercase">{{ $programme['abbr'] }}</p>
                                @endif
                                <h3 class="font-serif text-[1.3rem] leading-snug font-semibold text-navy sm:text-[1.45rem]">
                                    {{ $programme['name'] }}
                                </h3>
                                <div class="programme-card-details">
                                    <p class="mt-4 line-clamp-4 text-[13px] leading-relaxed text-[#5f6a78]">{{ $programme['summary'] }}</p>
                                    <span class="mt-5 inline-flex items-center gap-2 border-t border-[#e3ddd3] pt-4 text-[12px] font-semibold text-copper-deep">
                                        {{ __('Explore initiative') }}
                                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-navy text-white transition-transform group-hover:translate-x-1">
                                            <x-ico name="arrow-right" class="h-3.5 w-3.5" />
                                        </span>
                                    </span>
                                </div>
                            </div>

                            <a href="{{ zim_url('programmes.programme', ['sector' => $sector['slug'], 'programme' => $programme['slug']]) }}"
                               aria-label="Explore {{ $programme['name'] }}"
                               class="focus-ring absolute inset-0 z-20 rounded-2xl"></a>
                        </li>
                    @endforeach
                </ul>
            @endif

            @endif

            @if ($programmes->isEmpty())
                <p class="mt-12 rounded-lg border border-dashed border-stone-deep bg-white/60 p-8 text-[14px] text-slate-ink/70">
                    {{ __('Programmes for this area are being published. Please check back, or contact the Secretariat for current activity.') }}
                </p>
            @endif
        </div>
    </section>

<x-cta-band
        :title="__('Engage with the :area programme', ['area' => $sector['name']])"
        :body="__('Institutions, researchers, educators, practitioners and partners working in this area can engage with the Commission.')"
        :links="[
            ['label' => __('Contact the Secretariat'), 'href' => zim_url('contact')],
            ['label' => 'All programmes', 'href' => zim_url('programmes.index'), 'style' => 'secondary'],
        ]" />

@endsection