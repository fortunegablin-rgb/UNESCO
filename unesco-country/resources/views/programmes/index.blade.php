@extends('layouts.app')

@section('title', __('UNESCO Programmes — Areas of Competence | ZIMNATCOM'))
@section('meta_description', __('Explore UNESCO\'s programmes and areas of work in Zimbabwe across Education, Sciences, Social and Human Sciences, Culture, and Communication and Information.'))

@section('content')

    <x-page-hero
        :eyebrow="__('What we do')"
        :title="__('UNESCO Programmes')"
        :lead="__('UNESCO\'s programmes and areas of work in Zimbabwe are coordinated across five areas of competence. ZIMNATCOM facilitates national engagement with each of them.')"
        :breadcrumbs="[['label' => 'Programmes']]" />

    <x-section-nav />

    {{-- Image-led areas of competence --}}
    <div class="bg-[#f7f5f0]">
    <section class="py-16 md:py-20">
        <div class="shell">
            <div class="mb-10 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="eyebrow text-copper-deep">{{ __('Explore by area') }}</p>
                    <h2 class="display mt-3 text-[1.9rem] text-navy md:text-[2.25rem]">{{ __('Five areas of competence') }}</h2>
                </div>
                <p class="max-w-md text-[13.5px] leading-relaxed text-slate-ink/75">{{ __('Discover UNESCO’s work in Zimbabwe, from education and scientific cooperation to culture and access to information.') }}</p>
            </div>

            @php $areas = collect($sectors)->values(); @endphp

            @if ($areas->isNotEmpty())
                <div class="grid gap-6 lg:grid-cols-12">
                    {{-- Editorial image and introduction to the five connected areas --}}
                    <article class="group relative flex min-h-[430px] flex-col justify-end overflow-hidden rounded-[1.6rem] bg-[#101a2b] text-white shadow-[0_22px_60px_-28px_rgba(16,26,43,0.45)] ring-1 ring-black/5 lg:col-span-6 lg:min-h-[640px]">
                        <img src="{{ \App\Support\Site::image('images/news/science-partnership.jpg') }}" alt="{{ __('Zimbabwean students and educators working together on science and technology') }}" class="absolute inset-0 h-full w-full object-cover transition-transform duration-[1000ms] group-hover:scale-[1.035]" loading="lazy" decoding="async">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#101a2b]/95 via-[#101a2b]/35 to-[#101a2b]/10" aria-hidden="true"></div>
                        <div class="absolute inset-0 bg-gradient-to-br from-[#101a2b]/30 via-transparent to-transparent" aria-hidden="true"></div>

                        <span class="absolute top-6 left-6 rounded-full border border-white/30 bg-[#101a2b]/35 px-4 py-2 text-[10px] font-bold tracking-[0.16em] text-white uppercase backdrop-blur-md">
                            {{ __('UNESCO in Zimbabwe') }}
                        </span>
                        <span class="absolute top-5 right-6 font-serif text-[4rem] leading-none text-white/50" aria-hidden="true">05</span>

                        <div class="relative p-7 sm:p-9 lg:p-10">
                            <p class="text-[10px] font-bold tracking-[0.2em] text-amber-soft uppercase">{{ __('One mission · five areas of work') }}</p>
                            <h3 class="mt-3 max-w-lg font-serif text-[2rem] leading-[1.04] font-semibold sm:text-[2.65rem]">{{ __('Knowledge for a better future') }}</h3>
                            <p class="mt-4 max-w-lg text-[14px] leading-relaxed text-white/85">
                                {{ __('UNESCO works with Zimbabwe across education, the sciences, social and human sciences, culture, and communication and information—connecting knowledge, creativity and cooperation to build more inclusive, peaceful and sustainable communities.') }}
                            </p>
                            <div class="mt-6 flex flex-wrap gap-2">
                                @foreach (['Learn', 'Discover', 'Include', 'Preserve', 'Connect'] as $word)
                                    <span class="rounded-full border border-white/25 bg-white/10 px-3 py-1.5 text-[10px] font-medium text-white/90 backdrop-blur-sm">{{ __($word) }}</span>
                                @endforeach
                            </div>
                        </div>
                    </article>

                    {{-- All five areas in one editorial index --}}
                    <div class="flex flex-col overflow-hidden rounded-[1.6rem] border border-[#e3ddd3] bg-white shadow-[0_14px_38px_-26px_rgba(60,40,25,0.2)] lg:col-span-6">
                        <div class="flex items-center justify-between border-b border-[#e8e1d7] px-5 py-4 sm:px-6">
                            <span class="eyebrow text-copper-deep">{{ __('Explore all areas') }}</span>
                            <span class="text-[10px] font-semibold tracking-[0.12em] text-[#81776b] uppercase">{{ __('5 areas') }}</span>
                        </div>
                        <ul class="grid flex-1 divide-y divide-[#e8e1d7]">
                            @foreach ($areas as $sector)
                                <li class="min-h-[118px]">
                                    <a href="{{ zim_url('programmes.sector', ['sector' => $sector['slug']]) }}"
                                       class="focus-ring group relative flex h-full items-center gap-4 overflow-hidden px-5 py-4 transition-colors hover:bg-[#faf8f4] sm:gap-5 sm:px-6">
                                        <span class="font-serif text-[1.35rem] tabular-nums text-copper/70 transition-colors group-hover:text-copper-deep" aria-hidden="true">
                                            {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <span class="h-[76px] w-[92px] shrink-0 overflow-hidden rounded-xl bg-[#e6dfd5] sm:h-[82px] sm:w-[108px]">
                                            <img src="{{ \App\Support\Site::image($sector['image']) }}" alt="" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.07]" loading="lazy" decoding="async">
                                        </span>
                                        <span class="min-w-0 flex-1">
                                            <span class="block font-serif text-[1.1rem] font-semibold leading-snug text-navy transition-colors group-hover:text-unesco-deep sm:text-[1.2rem]">{{ $sector['name'] }}</span>
                                            <span class="mt-1.5 block line-clamp-2 text-[12px] leading-relaxed text-slate-ink/70">{{ $sector['card'] }}</span>
                                            <span class="mt-2 block text-[10px] font-semibold tracking-[0.1em] text-copper-deep uppercase">{{ count($sector['programmes']) }} programmes</span>
                                        </span>
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-[#e3ddd3] text-unesco-deep transition-all group-hover:translate-x-0.5 group-hover:border-unesco-deep group-hover:bg-unesco-deep group-hover:text-white">
                                            <x-ico name="arrow-right" class="h-3.5 w-3.5" />
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- How the Commission supports programmes --}}
    <section class="border-y border-stone-deep bg-white/30 py-16 md:py-20">
        <div class="shell">
            <x-section-heading
                :eyebrow="__('How we work')"
                :title="__('How ZIMNATCOM supports UNESCO programmes in Zimbabwe')"
                align="center" />

            <div class="mt-12 grid gap-6 md:grid-cols-3">
                @foreach ([
                    ['icon' => 'compass', 'title' => 'Facilitating engagement', 'body' => 'Connecting UNESCO with the national stakeholders working in each area of competence, and supporting participation in UNESCO programmes and activities.'],
                    ['icon' => 'globe', 'title' => 'Coordination and communication', 'body' => 'Disseminating UNESCO information, communicating opportunities to national stakeholders, and supporting coordination of UNESCO-related activities in Zimbabwe.'],
                    ['icon' => 'document', 'title' => 'Monitoring and reporting', 'body' => 'Supporting national engagement with UNESCO conventions and normative instruments, and monitoring and communicating Zimbabwe\'s engagement with UNESCO programmes.'],
                ] as $item)
                    <div class="rounded-xl border border-stone-deep bg-white p-7">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-navy text-gold-soft">
                            <x-ico :name="$item['icon']" class="h-5 w-5" />
                        </span>
                        <h3 class="mt-5 font-serif text-[1.1rem] font-semibold text-navy">{{ __($item['title']) }}</h3>
                        <p class="mt-3 text-[14.5px] leading-relaxed text-slate-ink/85">{{ __($item['body']) }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Beyond the sectors --}}
    <section class="bg-white/45 py-16 md:py-20">
        <div class="shell">
            <x-section-heading
                :eyebrow="__('Beyond the sectors')"
                :title="__('Zimbabwe\'s UNESCO designations and networks')"
                :lead="__('Alongside the programme sectors, Zimbabwe participates in UNESCO designations, networks and initiatives recognised nationally and internationally.')" />

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($collections as $collection)
                    <x-card
                        :href="($collection['items'] ?? [])
                            ? zim_url('heritage.collection', ['collection' => $collection['slug']])
                            : zim_url($collection['index_route'], $collection['index_params'] ?? [])"
                        :title="$collection['label']"
                        :description="$collection['summary']"
                        :icon="$collection['icon']"
                        :eyebrow="count($collection['items'] ?? []) ? count($collection['items']) . ' entries' : null"
                        cta="View" />
                @endforeach
            </div>
        </div>
    </section>

        </div>

<x-cta-band
        :title="__('Looking for an opportunity?')"
        :body="__('UNESCO provides opportunities for individuals and institutions to participate in international and national programmes, communicated through the Commission\'s official channels.')"
        :links="[
            ['label' => 'View opportunities', 'href' => zim_url('opportunities')],
            ['label' => 'Search the website', 'href' => zim_url('search'), 'style' => 'secondary'],
        ]" />

@endsection