@extends('layouts.app')

@section('title', __('UNESCO Opportunities — Fellowships, Grants and Calls | ZIMNATCOM'))
@section('meta_description', __('UNESCO opportunities for individuals and institutions in Zimbabwe: fellowships, scholarships, grants, research programmes, training, calls for proposals and international networks.'))

@section('content')

    <x-page-hero
        :eyebrow="__('Take part')"
        :title="__('Opportunities')"
        :lead="$opportunities['lead']"
        :breadcrumbs="[['label' => __('Opportunities')]]" />

    <x-section-nav />

    {{-- Engraved stone surface --}}
    <div class="stone-engraved">

    <section class="bg-white/45 py-16 md:py-20">
        <div class="shell">
            <div class="grid gap-14 lg:grid-cols-12 lg:gap-16">

                <div class="lg:col-span-7">
                    <p class="text-[15.5px] leading-relaxed text-slate-ink/85 pretty">{{ $opportunities['body'] }}</p>

                    <div class="mt-10 rounded-xl border border-stone-deep bg-stone p-7">
                        <p class="eyebrow text-gold">{{ $opportunities['applying_heading'] }}</p>
                        <span class="mt-3 mb-5 block h-px w-10 bg-gold/50" aria-hidden="true"></span>
                        <ol class="space-y-4">
                            @foreach ($opportunities['applying'] as $step)
                                <li class="flex items-start gap-5">
                                    <span class="font-serif text-[1.25rem] leading-none font-semibold text-gold">
                                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <span class="text-[15px] leading-relaxed text-slate-ink pretty">{{ $step }}</span>
                                </li>
                            @endforeach
                        </ol>
                    </div>

                    <div class="mt-8 rounded-lg border-l-4 border-unesco bg-sky/50 px-6 py-5">
                        <p class="text-[14.5px] leading-relaxed text-slate-ink">
                            {{ __('Current openings are published through the Commission\'s official communication channels. Announcements issued by the Secretariat will also appear in the') }} <a href="{{ zim_url('news.index') }}" class="link-quiet">{{ __('News Centre') }}</a>.
                        </p>
                    </div>
                </div>

                <aside class="lg:col-span-5">
                    <div class="lg:sticky lg:top-28">
                        <div class="rounded-xl border border-stone-deep p-7">
                            <p class="eyebrow text-slate-ink/50">{{ $opportunities['types_heading'] }}</p>
                            <span class="mt-3 mb-4 block h-px w-10 bg-gold" aria-hidden="true"></span>
                            <ul class="grid grid-cols-1 gap-x-6 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2">
                                @foreach ($opportunities['types'] as $type)
                                    <li class="flex items-start gap-2.5 border-b border-stone-deep py-2.5 text-[13.5px] text-slate-ink last:border-b-0">
                                        <x-ico name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-unesco" />
                                        {{ $type }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="mt-6 rounded-xl border border-stone-deep bg-stone p-7">
                            <p class="eyebrow text-gold">{{ __('By programme area') }}</p>
                            <ul class="mt-4 space-y-2.5">
                                @foreach ($sectors as $sector)
                                    <li>
                                        <a href="{{ zim_url('programmes.sector', ['sector' => $sector['slug']]) }}"
                                           class="focus-ring group flex items-center justify-between gap-3 text-[14px] font-medium text-slate-ink transition-colors hover:text-unesco-deep">
                                            {{ $sector['name'] }}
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

        </div>

<x-cta-band
        :title="__('Applying through the National Commission')"
        :body="__('Where applications are required to pass through the National Commission, this is clearly indicated in the relevant announcement. Contact the Secretariat if you are unsure whether a call requires national nomination.')"
        :links="[
            ['label' => __('Contact the Secretariat'), 'href' => zim_url('contact')],
            ['label' => 'Read the news', 'href' => zim_url('news.index'), 'style' => 'secondary'],
        ]" />

@endsection