@extends('layouts.app')

@section('title', __('Partnerships — Working with the Commission | ZIMNATCOM for UNESCO'))
@section('meta_description', __('ZIMNATCOM works with Government institutions, universities, research organisations, cultural institutions, media organisations, civil society, communities, development partners and the private sector.'))

@section('content')

    <x-page-hero
        :eyebrow="__('Working Together')"
        :title="__('Partnerships')"
        :lead="$partnerships['lead']"
        :breadcrumbs="[['label' => __('Partnerships')]]" />

    <x-section-nav />

    {{-- Engraved stone surface --}}
    <div class="stone-engraved">

    <section class="bg-white/45 py-16 md:py-20">
        <div class="shell">
            <div class="grid gap-14 lg:grid-cols-12 lg:gap-16">
                <div class="lg:col-span-7">
                    <div class="prose-gov">
                        @foreach ($partnerships['body'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <div class="mt-10 rounded-xl border border-stone-deep bg-stone p-7">
                        <p class="eyebrow text-gold">{{ $partnerships['areas_heading'] }}</p>
                        <p class="mt-3 text-[14.5px] text-slate-ink/80">{{ $partnerships['areas_lead'] }}</p>
                        <ul class="mt-5 grid gap-x-8 sm:grid-cols-2">
                            @foreach ($partnerships['areas'] as $area)
                                <li class="flex items-start gap-2.5 border-b border-stone-deep py-2.5 text-[14px] text-slate-ink">
                                    <x-ico name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-unesco" />
                                    {{ $area }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <aside class="lg:col-span-5">
                    <div class="lg:sticky lg:top-28">
                        <div class="rounded-xl border border-stone-deep bg-sky/50 p-7">
                            <p class="eyebrow text-unesco-deep">{{ __('Get in touch') }}</p>
                            <p class="mt-4 text-[15px] leading-relaxed text-slate-ink/85">{{ $partnerships['cta'] }}</p>
                            <a href="{{ zim_url('contact') }}"
                               class="focus-ring mt-6 inline-flex items-center gap-2 rounded-md bg-navy px-5 py-3 text-[14px] font-semibold text-white transition-colors hover:bg-unesco-deep">
                                {{ __('Contact the Secretariat') }}
                                <x-ico name="arrow-right" class="h-4 w-4" />
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- Who we work with --}}
    <section class="border-y border-stone-deep bg-white/30 py-16 md:py-20">
        <div class="shell">
            <x-section-heading
                :eyebrow="__('Our partners')"
                :title="$partnerships['partners_heading']"
                :lead="__('UNESCO\'s mandate can only be advanced through cooperation across Government, institutions, communities and development partners.')" />

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($partnerships['partners'] as $group)
                    <div class="rounded-xl border border-stone-deep bg-white p-7">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-navy text-gold-soft">
                            <x-ico name="users" class="h-5 w-5" />
                        </span>
                        <h3 class="mt-5 font-serif text-[1.1rem] font-semibold text-navy">{{ $group['group'] }}</h3>
                        <ul class="mt-4 space-y-2">
                            @foreach ($group['items'] as $item)
                                <li class="flex items-start gap-2.5 text-[14px] leading-snug text-slate-ink/85">
                                    <span class="mt-[7px] h-1.5 w-1.5 shrink-0 rounded-full bg-gold" aria-hidden="true"></span>
                                    {{ $item }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

        </div>

<x-cta-band
        :title="__('Propose a collaboration')"
        :body="__('Organisations interested in partnering with ZIMNATCOM can contact the Commission with information about their area of interest and proposed collaboration.')"
        :links="[
            ['label' => __('Contact the Secretariat'), 'href' => zim_url('contact')],
            ['label' => __('Explore programmes'), 'href' => zim_url('programmes.index'), 'style' => 'secondary'],
        ]" />

@endsection