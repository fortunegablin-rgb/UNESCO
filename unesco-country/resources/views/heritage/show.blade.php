@extends('layouts.app')

@section('title', $item['name'] . ' — ' . $collection['label'] . (' ' . __('| UNESCO in Zimbabwe')))
@section('meta_description', \Illuminate\Support\Str::limit($item['summary'], 155))

@section('content')

    <x-page-hero
        :eyebrow="$collection['label'] . ' · ' . ($collection['meta_label'] ?? __('Inscribed')) . ' ' . $item['inscribed']"
        :title="$item['name']"
        :lead="$item['summary']"
        :breadcrumbs="[
            ['label' => __('UNESCO in Zimbabwe'), 'href' => zim_url('heritage.index')],
            ['label' => $collection['label'], 'href' => zim_url('heritage.collection', ['collection' => $collection['slug']])],
            ['label' => $item['short_name'] ?? $item['name']],
        ]"
        :meta="array_values(array_filter([
            ['label' => 'Type', 'value' => $item['type']],
            ['label' => $collection['meta_label'] ?? __('Inscribed'), 'value' => $item['inscribed']],
            ! empty($item['location']) ? ['label' => 'Location', 'value' => $item['location']] : null,
        ]))" />

    <x-section-nav />

    {{-- Engraved stone surface --}}
    <div class="stone-engraved">

    <section class="bg-white/45 py-16 md:py-20">
        <div class="shell">
            <div class="grid gap-14 lg:grid-cols-12 lg:gap-16">

                {{-- Sidebar --}}
                <aside class="lg:col-span-4">
                    <div class="space-y-6 lg:sticky lg:top-28">
                        <x-page-toc :blocks="$item['blocks']" />

                        <div class="rounded-xl border border-stone-deep bg-gradient-to-br from-navy-deep via-navy to-unesco-ink p-7 text-white">
                            <div class="grid-veil absolute h-full w-full opacity-0" aria-hidden="true"></div>
                            <span class="flex items-center gap-3">
                                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-gold-soft ring-1 ring-white/20">
                                    <x-ico :name="$collection['icon']" class="h-5 w-5" />
                                </span>
                                <span class="eyebrow text-gold-soft">{{ $collection['label'] }}</span>
                            </span>
                            <p class="mt-5 font-serif text-[2rem] leading-none font-semibold text-white">{{ $item['inscribed'] }}</p>
                            <p class="mt-2 text-[13.5px] text-white/70">{{ $collection['meta_label'] ?? __('Inscribed') }}</p>
                        </div>

                        @if (! empty($item['facts']))
                            <div class="rounded-xl border border-stone-deep p-6">
                                <p class="eyebrow text-slate-ink/50">{{ __('Key facts') }}</p>
                                <dl class="mt-4 divide-y divide-stone-deep">
                                    @foreach ($item['facts'] as $fact)
                                        <div class="py-3 first:pt-0 last:pb-0">
                                            <dt class="text-[12.5px] text-slate-ink/55">{{ $fact['label'] }}</dt>
                                            <dd class="mt-1 text-[14px] leading-snug font-medium text-navy">{{ $fact['value'] }}</dd>
                                        </div>
                                    @endforeach
                                </dl>
                            </div>
                        @endif

                        <div class="rounded-xl border border-stone-deep bg-stone p-6">
                            <p class="eyebrow text-slate-ink/50">{{ __('Framework') }}</p>
                            <p class="mt-3 text-[13.5px] leading-relaxed text-slate-ink/80">{{ $collection['convention'] }}</p>
                        </div>

                        <div class="rounded-xl border border-stone-deep p-6">
                            <p class="eyebrow text-slate-ink/50">{{ __('Explore more') }}</p>
                            <ul class="mt-4 space-y-2.5">
                                <li>
                                    <a href="{{ zim_url('heritage.collection', ['collection' => $collection['slug']]) }}"
                                       class="focus-ring group flex items-center justify-between gap-3 text-[14px] font-medium text-slate-ink transition-colors hover:text-unesco-deep">
                                        {{ __('All') }} {{ strtolower($collection['label']) }}
                                        <x-ico name="arrow-right" class="h-4 w-4 shrink-0 text-gold transition-transform group-hover:translate-x-1" />
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ zim_url('heritage.conventions') }}"
                                       class="focus-ring group flex items-center justify-between gap-3 text-[14px] font-medium text-slate-ink transition-colors hover:text-unesco-deep">
                                        {{ __('Conventions and instruments') }}
                                        <x-ico name="arrow-right" class="h-4 w-4 shrink-0 text-gold transition-transform group-hover:translate-x-1" />
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </aside>

                {{-- Content --}}
                <div class="lg:col-span-8">
                    <x-content-blocks :blocks="$item['blocks']" />
                </div>
            </div>
        </div>
    </section>

    {{-- Siblings --}}
    @if (! empty($siblings))
        <section class="border-t border-stone-deep bg-white/30 py-16 md:py-20">
            <div class="shell">
                <x-section-heading
                    :eyebrow="__('Continue exploring')"
                    :title="(__('More') . ' ') . strtolower($collection['label'])" />

                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach (array_slice($siblings, 0, 3) as $sibling)
                        <x-card
                            :href="zim_url('heritage.show', ['collection' => $collection['slug'], 'slug' => $sibling['slug']])"
                            :title="$sibling['name']"
                            :eyebrow="$sibling['type']"
                            :description="$sibling['summary']"
                            :icon="$collection['icon']"
                            :badge="$sibling['inscribed']"
                            cta="View details" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    </div>

@endsection