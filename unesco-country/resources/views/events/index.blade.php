@extends('layouts.app')

@section('title', __('Events Calendar — ZIMNATCOM for UNESCO'))
@section('meta_description', __('Upcoming meetings, workshops, conferences, commemorations and UNESCO international days coordinated through the Zimbabwe National Commission for UNESCO.'))

@php
    $eventsContent = zim_content('events');
    $activeType = request()->query('type');
    $types = [
        'conference' => __('Conferences'),
        'workshop' => __('Workshops'),
        'webinar' => __('Webinars'),
        'meeting' => __('Meetings'),
    ];
    $upcoming = $events->filter(fn ($e) => $e->event_date && ($e->event_end_date ?? $e->event_date)->greaterThanOrEqualTo(today()));
    $past = $events->reject(fn ($e) => $upcoming->contains($e));
@endphp

@section('content')

    <x-page-hero
        :eyebrow="__('Events Calendar')"
        :title="__('Events')"
        :lead="$eventsContent['lead']"
        :breadcrumbs="[['label' => __('Events')]]" />

    <x-section-nav />

    {{-- Engraved stone surface --}}
    <div class="stone-engraved">

    {{-- Listing requirements --}}
    <section class="bg-white/45 py-14 md:py-16">
        <div class="shell">
            <div class="grid gap-10 lg:grid-cols-12 lg:gap-16">
                <div class="lg:col-span-7">
                    <p class="eyebrow text-gold">{{ __('How events are listed') }}</p>
                    <span class="mt-3 mb-4 block h-px w-10 bg-gold/50" aria-hidden="true"></span>
                    <p class="text-[15.5px] leading-relaxed text-slate-ink/85">{{ $eventsContent['fields_heading'] }}:</p>
                    <ul class="mt-4 grid gap-x-8 sm:grid-cols-2">
                        @foreach ($eventsContent['fields'] as $field)
                            <li class="flex items-start gap-2.5 border-b border-stone-deep py-2.5 text-[14px] text-slate-ink">
                                <x-ico name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-unesco" />
                                {{ $field }}
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="lg:col-span-5">
                    <p class="eyebrow text-slate-ink/50">{{ __('Filter by type') }}</p>
                    <span class="mt-3 mb-4 block h-px w-10 bg-gold" aria-hidden="true"></span>
                    <nav class="flex flex-wrap gap-2" aria-label="{{ __('Event types') }}">
                        <a href="{{ zim_url('events.index') }}"
                           @if (! $activeType) aria-current="page" @endif
                           class="focus-ring rounded-full px-4 py-2 text-[13.5px] font-semibold transition-colors {{ ! $activeType ? 'bg-navy text-white' : 'border border-stone-deep bg-white text-slate-ink/80 hover:border-unesco/40 hover:text-unesco-deep' }}">
                            {{ __('All events') }}
                        </a>
                        @foreach ($types as $key => $label)
                            <a href="{{ zim_url('events.index', ['type' => $key]) }}"
                               @if ($activeType === $key) aria-current="page" @endif
                               class="focus-ring rounded-full px-4 py-2 text-[13.5px] font-semibold transition-colors {{ $activeType === $key ? 'bg-navy text-white' : 'border border-stone-deep bg-white text-slate-ink/80 hover:border-unesco/40 hover:text-unesco-deep' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </nav>
                </div>
            </div>
        </div>
    </section>

    {{-- Events --}}
    <section class="border-t border-stone-deep bg-white/45 py-16 md:py-20">
        <div class="shell">
            @if ($events->isNotEmpty())
                <div class="space-y-14">
                    {{-- Upcoming --}}
                    @if ($upcoming->isNotEmpty())
                        <div>
                            <x-section-heading :eyebrow="__('Events calendar')" :title="__('Current and upcoming events')" rule />
                            <ul class="mt-8 divide-y divide-stone-deep border-y border-stone-deep">
                                @foreach ($upcoming as $event)
                                    <li>
                                        <a href="{{ zim_url('events.show', ['slug' => $event->slug]) }}"
                                           class="focus-ring group grid gap-6 py-7 transition-colors hover:bg-stone/60 lg:grid-cols-12 lg:gap-10 lg:px-4">
                                            <div class="lg:col-span-2">
                                                <span class="flex w-20 flex-col items-center justify-center rounded-xl border border-stone-deep bg-stone py-3 text-center">
                                                    <span class="text-[11px] font-bold tracking-wider text-gold uppercase">{{ $event->event_date?->locale(app()->getLocale())->translatedFormat('M') }}</span>
                                                    <span class="font-serif text-2xl leading-none font-semibold text-navy">{{ $event->event_date?->locale(app()->getLocale())->translatedFormat('j') }}</span>
                                                    <span class="mt-1 text-[11px] text-slate-ink/55">{{ $event->event_date?->locale(app()->getLocale())->translatedFormat('Y') }}</span>
                                                </span>
                                            </div>

                                            <div class="lg:col-span-7">
                                                <span class="eyebrow text-gold">{{ ucfirst(__($event->event_type)) }}</span>
                                                <h3 class="mt-2 font-serif text-[1.2rem] leading-snug font-semibold text-navy group-hover:text-unesco">
                                                    {{ $event->title }}
                                                </h3>
                                                @if ($event->description)
                                                    <p class="mt-2.5 text-[14.5px] leading-relaxed text-slate-ink/80">
                                                        {{ \Illuminate\Support\Str::limit(strip_tags((string) $event->description), 180) }}
                                                    </p>
                                                @endif
                                            </div>

                                            <div class="lg:col-span-3">
                                                @if ($event->location)
                                                    <p class="flex items-center gap-2 text-[13.5px] text-slate-ink/70">
                                                        <x-ico name="pin" class="h-3.5 w-3.5 text-gold" />
                                                        {{ $event->location }}
                                                    </p>
                                                @endif
                                                @if ($event->event_end_date)
                                                    <p class="mt-2 flex items-center gap-2 text-[13.5px] text-slate-ink/70">
                                                        <x-ico name="calendar" class="h-3.5 w-3.5 text-gold" />
                                                        {{ __('Ends') }} {{ $event->event_end_date->locale(app()->getLocale())->translatedFormat('j F Y') }}
                                                    </p>
                                                @endif
                                                <span class="mt-4 inline-flex items-center gap-2 text-[13.5px] font-semibold text-unesco-deep">
                                                    {{ __('Event details') }}
                                                    <x-ico name="arrow-right" class="h-4 w-4 transition-transform group-hover:translate-x-1" />
                                                </span>
                                            </div>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Past --}}
                    @if ($past->isNotEmpty())
                        <div>
                            <x-section-heading :eyebrow="__('Archive')" :title="__('Past events')" rule />
                            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach ($past as $event)
                                    <x-card
                                        :href="zim_url('events.show', ['slug' => $event->slug])"
                                        :title="$event->title"
                                        :eyebrow="ucfirst(__($event->event_type))"
                                        :description="\Illuminate\Support\Str::limit(strip_tags((string) $event->description), 140)"
                                        :meta="array_filter([$event->event_date?->locale(app()->getLocale())->translatedFormat('j F Y'), $event->location])"
                                        cta="Event details" />
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="mt-12">{{ $events->links() }}</div>
            @else
                <x-empty-state
                    :title="__('No events are currently listed')"
                    :body="__('The ZIMNATCOM Events Calendar publishes upcoming meetings, workshops, conferences, commemorations and UNESCO international days as they are confirmed by the Secretariat.')"
                    icon="calendar">
                    <div class="mt-7 flex flex-wrap justify-center gap-3">
                        <a href="{{ zim_url('news.index') }}"
                           class="focus-ring inline-flex items-center gap-2 rounded-md bg-navy px-5 py-3 text-[14px] font-semibold text-white transition-colors hover:bg-unesco-deep">
                            {{ __('Visit the News Centre') }}
                            <x-ico name="arrow-right" class="h-4 w-4" />
                        </a>
                        <a href="{{ zim_url('programmes.index') }}"
                           class="focus-ring inline-flex items-center gap-2 rounded-xl border border-navy/20 px-5 py-3 text-[14px] font-semibold text-navy transition-colors hover:border-unesco hover:text-unesco-deep">
                            {{ __('Explore programmes') }}
                        </a>
                    </div>
                </x-empty-state>
            @endif
        </div>
    </section>

    </div>

@endsection