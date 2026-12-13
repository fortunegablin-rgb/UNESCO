@extends('layouts.app')

@section('title', $event->title . (' ' . __('— Events | ZIMNATCOM for UNESCO')))
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags((string) $event->description), 155))

@section('content')

    <x-page-hero
        :eyebrow="ucfirst(__($event->event_type)) . ($event->event_date ? ' · ' . $event->event_date->locale(app()->getLocale())->translatedFormat('j F Y') : '')"
        :title="$event->title"
        :lead="strip_tags((string) $event->description)"
        :breadcrumbs="[
            ['label' => __('Events'), 'href' => zim_url('events.index')],
            ['label' => \Illuminate\Support\Str::limit($event->title, 48)],
        ]"
        :meta="array_values(array_filter([
            $event->event_date ? ['label' => 'Date', 'value' => $event->event_date->locale(app()->getLocale())->translatedFormat('j F Y') . ($event->event_end_date ? ' – ' . $event->event_end_date->locale(app()->getLocale())->translatedFormat('j F Y') : '')] : null,
            $event->location ? ['label' => __('Venue'), 'value' => $event->location] : null,
            ['label' => 'Type', 'value' => ucfirst(__($event->event_type))],
        ]))" />

    <x-section-nav />

    {{-- Engraved stone surface --}}
    <div class="stone-engraved">

    <section class="bg-white/45 py-16 md:py-20">
        <div class="shell">
            <div class="grid gap-14 lg:grid-cols-12 lg:gap-16">
                <article class="lg:col-span-8">
                    <div class="prose-gov text-[1.0625rem] md:text-[1.1rem]">
                        @if ($event->content)
                            {!! $event->content !!}
                        @else
                            <p>{{ $event->description }}</p>
                        @endif
                    </div>

                    <div class="mt-12 flex flex-wrap items-center gap-3 border-t border-stone-deep pt-8">
                        <a href="{{ zim_url('events.index') }}"
                           class="focus-ring inline-flex items-center gap-2 rounded-xl border border-navy/20 px-5 py-3 text-[14px] font-semibold text-navy transition-colors hover:border-unesco hover:text-unesco-deep">
                            <x-ico name="arrow-right" class="h-4 w-4 rotate-180" />
                            {{ __('All events') }}
                        </a>
                        @if ($event->registration_url)
                            <a href="{{ $event->registration_url }}" target="_blank" rel="noopener noreferrer"
                               class="focus-ring inline-flex items-center gap-2 rounded-md bg-navy px-5 py-3 text-[14px] font-semibold text-white transition-colors hover:bg-unesco-deep">
                                {{ __('Registration information') }}
                                <x-ico name="arrow-up-right" class="h-4 w-4" />
                            </a>
                        @endif
                    </div>
                </article>

                <aside class="lg:col-span-4">
                    <div class="space-y-6 lg:sticky lg:top-28">
                        <div class="rounded-xl border border-stone-deep bg-stone p-6">
                            <p class="eyebrow text-slate-ink/50">{{ __('Event details') }}</p>
                            <dl class="mt-4 divide-y divide-stone-deep">
                                @if ($event->event_date)
                                    <div class="py-3 first:pt-0">
                                        <dt class="text-[12.5px] text-slate-ink/55">Date</dt>
                                        <dd class="mt-1 text-[14px] font-medium text-navy">
                                            {{ $event->event_date->locale(app()->getLocale())->translatedFormat('l, j F Y') }}
                                            @if ($event->event_end_date)
                                                <span class="block text-[13px] text-slate-ink/70">to {{ $event->event_end_date->locale(app()->getLocale())->translatedFormat('j F Y') }}</span>
                                            @endif
                                        </dd>
                                    </div>
                                @endif
                                @if ($event->location)
                                    <div class="py-3">
                                        <dt class="text-[12.5px] text-slate-ink/55">{{ __('Venue') }}</dt>
                                        <dd class="mt-1 text-[14px] font-medium text-navy">{{ $event->location }}</dd>
                                    </div>
                                @endif
                                <div class="py-3">
                                    <dt class="text-[12.5px] text-slate-ink/55">Type</dt>
                                    <dd class="mt-1 text-[14px] font-medium text-navy">{{ ucfirst(__($event->event_type)) }}</dd>
                                </div>
                                <div class="py-3 last:pb-0">
                                    <dt class="text-[12.5px] text-slate-ink/55">{{ __('Status') }}</dt>
                                    <dd class="mt-1 text-[14px] font-medium text-navy">{{ ucfirst(__($event->status)) }}</dd>
                                </div>
                            </dl>
                        </div>

                        <div class="rounded-xl border border-stone-deep bg-sky/50 p-6">
                            <p class="eyebrow text-unesco-deep">{{ __('Enquiries') }}</p>
                            <p class="mt-3 text-[14px] leading-relaxed text-slate-ink/85">
                                {{ __('For information about this event, contact the ZIMNATCOM Secretariat.') }}
                            </p>
                            <a href="{{ zim_url('contact') }}"
                               class="focus-ring mt-4 inline-flex items-center gap-2 text-[13.5px] font-semibold text-unesco-deep hover:text-unesco">
                                {{ __('Contact the Secretariat') }}
                                <x-ico name="arrow-right" class="h-4 w-4" />
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    @if ($relatedEvents->isNotEmpty())
        <section class="border-t border-stone-deep bg-white/30 py-16 md:py-20">
            <div class="shell">
                <x-section-heading :eyebrow="__('Also scheduled')" :title="__('Other events')" />
                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($relatedEvents as $related)
                        <x-card
                            :href="zim_url('events.show', ['slug' => $related->slug])"
                            :title="$related->title"
                            :eyebrow="ucfirst(__($related->event_type))"
                            :description="\Illuminate\Support\Str::limit(strip_tags((string) $related->description), 140)"
                            :meta="array_filter([$related->event_date?->locale(app()->getLocale())->translatedFormat('j F Y'), $related->location])"
                            cta="Event details" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    </div>

@endsection
