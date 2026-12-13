@extends('layouts.app')

@section('title', __('UNESCO Conventions and Normative Instruments — Zimbabwe'))
@section('meta_description', __('UNESCO conventions, recommendations and other normative instruments relevant to Zimbabwe, and how ZIMNATCOM supports national engagement with them.'))

@section('content')

    <x-page-hero
        :eyebrow="__('Normative framework')"
        :title="__('UNESCO Conventions and Normative Instruments')"
        :lead="$conventions['lead']"
        :breadcrumbs="[
            ['label' => __('UNESCO in Zimbabwe'), 'href' => zim_url('heritage.index')],
            ['label' => 'Conventions and Normative Instruments'],
        ]" />

    <x-section-nav />

    {{-- Engraved stone surface --}}
    <div class="stone-engraved">

    <section class="bg-white/45 py-16 md:py-20">
        <div class="shell">
            <p class="max-w-3xl text-[15.5px] leading-relaxed text-slate-ink/85 pretty">
                {{ $conventions['body'] }}
            </p>

            <div class="mt-12">
                <p class="eyebrow text-gold">{{ __('Key Areas') }}</p>
                <span class="mt-3 mb-8 block h-px w-10 bg-gold" aria-hidden="true"></span>

                @php
    // The instruments read better as an expandable list than a card grid: one
    // row each, with the related programme linked from inside the panel.
    $instrumentItems = [];
    foreach ($conventions['areas'] as $area) {
        $panel = '<p class="text-[15px] leading-relaxed text-slate-ink/85">' . e($area['description']) . '</p>';

        if (! empty($area['route'])) {
            $panel .= '<a href="' . zim_href($area['route']) . '" class="focus-ring mt-3 inline-flex items-center gap-2 text-[13.5px] font-semibold text-primary hover:underline hover:decoration-gold hover:underline-offset-4">'
                . e(__('messages.ui.related_programme'))
                . '<svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h14M13 6.5l5.5 5.5L13 17.5"/></svg></a>';
        }

        $instrumentItems[] = ['title' => $area['name'], 'content' => $panel];
    }
@endphp

<x-accordion :items="$instrumentItems" :default-open="0" class="rounded-xl border border-border bg-card px-6 py-2 shadow-xs" />
            </div>

            <div class="mt-12 grid gap-6 lg:grid-cols-2">
                <div class="rounded-xl border border-stone-deep bg-sky/50 p-7">
                    <p class="eyebrow text-unesco-deep">{{ $conventions['engagement_heading'] }}</p>
                    <p class="mt-4 text-[15px] leading-relaxed text-slate-ink/85">{{ $conventions['engagement'] }}</p>
                </div>

                <div class="rounded-xl border border-stone-deep p-7">
                    <p class="eyebrow text-slate-ink/50">{{ __('Note') }}</p>
                    <p class="mt-4 text-[15px] leading-relaxed text-slate-ink/85">{{ $conventions['note'] }}</p>
                </div>
            </div>
        </div>
    </section>

        </div>

<x-cta-band
        :title="__('Questions about a UNESCO instrument?')"
        :body="__('The Secretariat can advise national institutions on Zimbabwe\'s engagement with UNESCO conventions, recommendations and other normative instruments.')"
        :links="[
            ['label' => __('Contact the Secretariat'), 'href' => zim_url('contact')],
            ['label' => __('UNESCO in Zimbabwe'), 'href' => zim_url('heritage.index'), 'style' => 'secondary'],
        ]" />

@endsection