@extends('layouts.app')

@section('title', __('About ZIMNATCOM — Zimbabwe National Commission for UNESCO'))
@section('meta_description', __('The Zimbabwe National Commission for UNESCO (ZIMNATCOM) is the national link between the Government of Zimbabwe and UNESCO. Established by Presidential Decree on 3 March 1987.'))
@section('og_title', __('About the Zimbabwe National Commission for UNESCO'))

@section('content')

    {{-- Great Zimbabwe photographic backdrop, About page only. Set inline so the
         URL resolves against the app host: the stylesheet is served by Vite in
         development, where a root-relative /images path would 404. --}}
    <div class="antique-page" style="background-image: url('{{ \App\Support\Site::image('images/great-zimbabwe.jpg') }}')">

    <x-page-hero
        :eyebrow="__('About Us')"
        :title="__('The Zimbabwe National Commission for UNESCO')"
        :lead="$about['lead']"
        :breadcrumbs="[['label' => 'About']]" />

    <x-section-nav />



    {{-- Body and institutional facts --}}
    <section class="bg-white/80 py-16 md:py-20">
        <div class="shell">
            <div class="grid gap-14 lg:grid-cols-12 lg:gap-16">
                <div class="lg:col-span-7">
                    <div class="prose-gov">
                        @foreach ($about['body'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <div class="mt-10 rounded-xl border border-stone-deep bg-stone p-7">
                        <p class="eyebrow text-gold">{{ __('Our Mandate') }}</p>
                        <p class="mt-4 font-serif text-[1.15rem] leading-relaxed text-navy">
                            {{ $about['mandate'] }}
                        </p>
                    </div>
                </div>

                <aside class="lg:col-span-5">
                    <div class="lg:sticky lg:top-28">
                        <p class="eyebrow text-slate-ink/50">{{ __('Institutional Record') }}</p>
                        <span class="mt-3 mb-5 block h-px w-10 bg-gold" aria-hidden="true"></span>

                        <dl class="divide-y divide-stone-deep border-y border-stone-deep">
                            @foreach ($about['legal']['facts'] as $fact)
                                <div class="py-4">
                                    <dt class="eyebrow text-slate-ink/55">{{ $fact['label'] }}</dt>
                                    <dd class="mt-1.5 text-[14.5px] leading-relaxed font-medium text-navy">{{ $fact['value'] }}</dd>
                                </div>
                            @endforeach
                        </dl>

                        <div class="mt-6 rounded-xl border border-stone-deep p-6">
                            <p class="eyebrow text-gold">{{ __('On this section') }}</p>
                            <ul class="mt-4 space-y-2.5">
                                @foreach ([
                                    ['label' => 'Message from the Chairperson', 'route' => 'about.secretary-general'],
                                    ['label' => 'Governance and Secretariat', 'route' => 'about.governance'],
                                    ['label' => 'UNESCO in Zimbabwe', 'route' => 'heritage.index'],
                                ] as $link)
                                    <li>
                                        <a href="{{ zim_url($link['route']) }}"
                                           class="focus-ring group flex items-center justify-between gap-3 text-[14px] font-medium text-slate-ink transition-colors hover:text-unesco-deep">
                                            {{ __($link['label']) }}
                                            <x-ico name="arrow-right" class="h-4 w-4 shrink-0 text-gold transition-transform group-hover:translate-x-1" />
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- Vision and mission --}}
    <section class="border-y border-stone-deep bg-white/75 py-16 md:py-20">
        <div class="shell">
            <x-section-heading :eyebrow="__('Direction')" :title="__('Vision and Mission')" align="center" />

            <div class="mt-14 flex flex-col items-center justify-center gap-10 lg:flex-row lg:gap-0">

                    {{-- Vision disc — its text is nudged left, clear of the intersection --}}
                    <div class="relative flex aspect-square w-full max-w-[24rem] items-center justify-center overflow-hidden rounded-full bg-navy text-white shadow-lift lg:max-w-[26rem]">
                        <div class="grid-veil absolute inset-0 opacity-50" aria-hidden="true"></div>
                        <div class="relative mx-auto max-w-[15rem] text-center lg:max-w-[13.5rem] lg:-translate-x-7">
                            <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-gold-soft ring-1 ring-white/20">
                                <x-ico name="globe" class="h-5 w-5" />
                            </span>
                            <h3 class="eyebrow mt-5 text-gold-soft">{{ __('Our Vision') }}</h3>
                            <p class="mt-3 font-serif text-[1rem] leading-relaxed">
                                {{ $org['vision'] }}
                            </p>
                        </div>
                    </div>

                    {{-- Mission disc — overlaps, and is translucent so the shared
                         area reads as a distinct lens rather than a stacking. --}}
                    <div class="relative -mt-10 flex aspect-square w-full max-w-[24rem] items-center justify-center overflow-hidden rounded-full border border-primary/25 bg-white/85 shadow-lift backdrop-blur-sm lg:-ml-24 lg:mt-0 lg:max-w-[26rem]">
                        <div class="relative mx-auto max-w-[15rem] text-center lg:max-w-[13.5rem] lg:translate-x-7">
                            <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-sky text-primary ring-1 ring-primary/15">
                                <x-ico name="compass" class="h-5 w-5" />
                            </span>
                            <h3 class="eyebrow mt-5 text-gold">{{ __('Our Mission') }}</h3>
                            <p class="mt-3 font-serif text-[1rem] leading-relaxed text-navy">
                                {{ $org['mission'] }}
                            </p>
                        </div>
                    </div>
                </div>
        </div>
    </section>

    {{-- Legal status --}}
    <section class="bg-white/80 py-16 md:py-20">
        <div class="shell">
            <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
                <div class="lg:col-span-5">
                    <x-section-heading
                        :eyebrow="__('Establishment')"
                        :title="$about['legal']['heading']" />
                </div>
                <div class="lg:col-span-7">
                    <div class="prose-gov">
                        @foreach ($about['legal']['body'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <dl class="mt-8 grid gap-px overflow-hidden rounded-xl border border-stone-deep bg-stone-deep sm:grid-cols-2">
                        <div class="bg-white px-6 py-5">
                            <dt class="eyebrow text-slate-ink/55">{{ __('Established') }}</dt>
                            <dd class="mt-2 font-serif text-xl font-semibold text-navy">{{ $org['established'] }}</dd>
                        </div>
                        <div class="bg-white px-6 py-5">
                            <dt class="eyebrow text-slate-ink/55">Instrument</dt>
                            <dd class="mt-2 font-serif text-xl font-semibold text-navy">{{ $org['established_by'] }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    {{-- Functions --}}
    <section class="border-t border-stone-deep bg-white/75 py-16 md:py-20">
        <div class="shell">
            <x-section-heading
                :eyebrow="__('What the Commission does')"
                :title="__('Our Functions')"
                :lead="__('The Commission\'s functions include:')" />

            <ol class="mt-12 grid gap-x-10 gap-y-0 md:grid-cols-2">
                @foreach ($about['functions'] as $function)
                    <li class="flex items-start gap-5 border-b border-stone-deep py-5 last:border-b-0">
                        <span class="font-serif text-[1.35rem] leading-none font-semibold text-gold">
                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <span class="text-[15px] leading-relaxed text-slate-ink pretty">{{ $function }}</span>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

        </div>

<x-cta-band
        :title="__('Governance of the Commission')"
        :body="__('See how ZIMNATCOM is organised within the national institutional framework, and how the Secretariat supports the Commission\'s mandate.')"
        :links="[
            ['label' => __('Governance and Secretariat'), 'href' => zim_url('about.governance')],
            ['label' => __('Message from the Chairperson'), 'href' => zim_url('about.secretary-general'), 'style' => 'secondary'],
        ]" />

@endsection