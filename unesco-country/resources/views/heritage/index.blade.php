@extends('layouts.app')

@section('title', __('UNESCO in Zimbabwe — World Heritage, Biosphere Reserves and Living Heritage'))
@section('meta_description', __('Zimbabwe has five World Heritage properties, two biosphere reserves, three UNESCO Chairs and UNITWIN networks, two elements of intangible cultural heritage and one Memory of the World inscription.'))

@section('content')

    <x-page-hero
        :eyebrow="$heritage['eyebrow']"
        :title="__('UNESCO in Zimbabwe')"
        :lead="$heritage['lead']"
        :breadcrumbs="[['label' => __('UNESCO in Zimbabwe')]]" />

    <x-section-nav />

    {{-- Engraved stone surface --}}
    <div class="stone-engraved">

    {{-- Designation figures --}}
    <section class="bg-white/45 py-16 md:py-20">
        <div class="shell">
            <div class="grid gap-10 lg:grid-cols-12 lg:gap-16">
                <div class="lg:col-span-7">
                    <div class="prose-gov">
                        @foreach ($heritage['member_state_body'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </div>
                <div class="lg:col-span-5">
                    <p class="text-[15.5px] leading-relaxed text-slate-ink/85 pretty">{{ $heritage['body'] }}</p>
                </div>
            </div>

            <x-stat-grid :stats="$heritage['stats']" class="mt-12" columns="sm:grid-cols-2 lg:grid-cols-5" />
        </div>
    </section>

    {{-- Collections --}}
    @foreach ($collections as $collection)
        @continue (empty($collection['items']))
        @php $isEven = $loop->index % 2 === 0; @endphp

        <section class="border-t border-stone-deep {{ $isEven ? 'bg-white/30' : 'bg-white/45' }} py-16 md:py-20">
            <div class="shell">
                <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                    <x-section-heading
                        :eyebrow="count($collection['items']) . ' ' . \Illuminate\Support\Str::plural('entry', count($collection['items']))"
                        :title="$collection['label']"
                        :lead="$collection['summary']" />

                    <a href="{{ zim_url('heritage.collection', ['collection' => $collection['slug']]) }}"
                       class="focus-ring hidden shrink-0 items-center gap-2 pb-2 text-[14.5px] font-semibold text-unesco-deep hover:text-unesco md:inline-flex">
                        {{ __('View all') }}
                        <x-ico name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>

                <p class="mt-6 inline-flex items-center gap-2 rounded-full border border-stone-deep bg-white px-4 py-2 text-[13px] text-slate-ink/70">
                    <x-ico name="document" class="h-3.5 w-3.5 text-gold" />
                    {{ $collection['convention'] }}
                </p>

                <ul class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($collection['items'] as $item)
                        <li>
                            <x-card
                                :href="zim_url('heritage.show', ['collection' => $collection['slug'], 'slug' => $item['slug']])"
                                :title="$item['name']"
                                :eyebrow="$item['type']"
                                :description="$item['summary']"
                                :icon="$collection['icon']"
                                :badge="$item['inscribed']"
                                :meta="array_filter([$item['location'] ?? null])"
                                cta="View details" />
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endforeach

    {{-- Documentary heritage (no named inscription published) --}}
    @php $documentary = $collections['documentary-heritage'] ?? null; @endphp
    @if ($documentary)
        <section class="border-t border-stone-deep bg-white/45 py-16 md:py-20">
            <div class="shell">
                <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
                    <div class="lg:col-span-5">
                        <x-section-heading
                            eyebrow="1 inscription"
                            :title="$documentary['label']"
                            :lead="$documentary['summary']" />
                    </div>
                    <div class="lg:col-span-7">
                        <div class="rounded-xl border border-stone-deep bg-stone p-7">
                            <p class="eyebrow text-gold">{{ __('Inscription on the International Register') }}</p>
                            <p class="mt-4 text-[15.5px] leading-relaxed text-slate-ink/85">
                                {{ $documentary['convention'] }} {{ __('The Memory of the World Programme promotes the preservation and accessibility of documentary heritage — manuscripts, archives, audiovisual materials, books, photographs, recordings and other records of significant cultural or historical value.') }}
                            </p>
                            <a href="{{ zim_url('programmes.programme', ['sector' => 'communication-and-information', 'programme' => 'memory-of-the-world']) }}"
                               class="focus-ring mt-5 inline-flex items-center gap-2 text-[14px] font-semibold text-unesco-deep hover:text-unesco">
                                {{ __('About the Memory of the World Programme') }}
                                <x-ico name="arrow-right" class="h-4 w-4" />
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Conventions --}}
    <section class="relative isolate overflow-hidden border-t border-white/10 bg-navy-deep py-16 text-white md:py-20">
        <div class="grid-veil absolute inset-0 -z-10 opacity-40" aria-hidden="true"></div>

        <div class="shell">
            <div class="flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <x-section-heading
                        tone="dark"
                        :eyebrow="__('Normative framework')"
                        :title="__('UNESCO Conventions and Normative Instruments')"
                        :lead="__('Zimbabwe\'s engagement with UNESCO conventions and recommendations supports international cooperation and the strengthening of national systems.')" />
                </div>
                <a href="{{ zim_url('heritage.conventions') }}"
                   class="focus-ring inline-flex shrink-0 items-center gap-2 rounded-lg bg-white px-5 py-3 text-[14px] font-semibold text-navy transition-colors hover:bg-gold-tint">
                    {{ __('View instruments') }}
                    <x-ico name="arrow-right" class="h-4 w-4" />
                </a>
            </div>
        </div>
    </section>

    </div>

@endsection