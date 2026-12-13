@extends('layouts.app')

@section('title', $collection['label'] . (' ' . __('in Zimbabwe — UNESCO Designations')))
@section('meta_description', \Illuminate\Support\Str::limit($collection['summary'], 155))

@section('content')

    <x-page-hero
        :eyebrow="count($collection['items']) . ' ' . \Illuminate\Support\Str::plural('inscription', count($collection['items']))"
        :title="$collection['label'] . ' in Zimbabwe'"
        :lead="$collection['summary']"
        :breadcrumbs="[
            ['label' => __('UNESCO in Zimbabwe'), 'href' => zim_url('heritage.index')],
            ['label' => $collection['label']],
        ]" />

    <x-section-nav />

    {{-- Engraved stone surface --}}
    <div class="stone-engraved">

    <section class="bg-white/45 py-14 md:py-16">
        <div class="shell">
            <p class="inline-flex items-center gap-2.5 rounded-xl border border-stone-deep bg-stone px-5 py-3 text-[13.5px] text-slate-ink/80">
                <x-ico name="document" class="h-4 w-4 text-gold" />
                {{ $collection['convention'] }}
            </p>
        </div>
    </section>

    <section class="border-t border-stone-deep bg-white/45 pb-16 md:pb-20">
        <div class="shell">
            <ul class="grid gap-8 lg:grid-cols-2">
                @foreach ($collection['items'] as $item)
                    <li>
                        <article class="group flex h-full flex-col overflow-hidden rounded-xl border border-stone-deep bg-white shadow-card transition-all duration-200 hover:-translate-y-0.5 hover:border-unesco/40 hover:shadow-lift">
                            {{-- Designation band --}}
                            <div class="relative flex items-center justify-between gap-4 bg-gradient-to-br from-navy-deep via-navy to-unesco-ink px-7 py-6">
                                <div class="grid-veil absolute inset-0 opacity-60" aria-hidden="true"></div>
                                <div class="relative flex items-center gap-4">
                                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-gold-soft ring-1 ring-white/20">
                                        <x-ico :name="$collection['icon']" class="h-5 w-5" />
                                    </span>
                                    <div>
                                        <p class="eyebrow text-gold-soft">{{ $collection['meta_label'] }} {{ $item['inscribed'] }}</p>
                                        <p class="mt-1 text-[13px] text-white/70">{{ $item['type'] }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-1 flex-col p-7">
                                <h2 class="font-serif text-[1.3rem] leading-snug font-semibold text-navy group-hover:text-unesco">
                                    {{ $item['name'] }}
                                </h2>

                                @if (! empty($item['location']))
                                    <p class="mt-2 flex items-center gap-2 text-[13px] text-slate-ink/60">
                                        <x-ico name="pin" class="h-3.5 w-3.5 text-gold" />
                                        {{ $item['location'] }}
                                    </p>
                                @endif

                                <p class="mt-4 text-[14.5px] leading-relaxed text-slate-ink/85 pretty">
                                    {{ $item['summary'] }}
                                </p>

                                @if (! empty($item['facts']))
                                    <dl class="mt-5 grid gap-x-6 gap-y-0 sm:grid-cols-2">
                                        @foreach (array_slice($item['facts'], 0, 4) as $fact)
                                            <div class="border-b border-stone-deep py-2.5">
                                                <dt class="text-[12px] text-slate-ink/55">{{ $fact['label'] }}</dt>
                                                <dd class="mt-0.5 text-[13.5px] font-medium text-navy">{{ $fact['value'] }}</dd>
                                            </div>
                                        @endforeach
                                    </dl>
                                @endif

                                <a href="{{ zim_url('heritage.show', ['collection' => $collection['slug'], 'slug' => $item['slug']]) }}"
                                   class="focus-ring mt-auto flex items-center gap-2 pt-6 text-[13.5px] font-semibold text-unesco-deep">
                                    {{ __('View details') }}
                                    <x-ico name="arrow-right" class="h-4 w-4 transition-transform group-hover:translate-x-1" />
                                </a>
                            </div>
                        </article>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

        </div>

<x-cta-band
        :title="__('Explore Zimbabwe\'s other UNESCO designations')"
        :body="__('World Heritage properties, biosphere reserves, living heritage and documentary heritage together reflect Zimbabwe\'s engagement with UNESCO.')"
        :links="[
            ['label' => 'All designations', 'href' => zim_url('heritage.index')],
            ['label' => __('Conventions and instruments'), 'href' => zim_url('heritage.conventions'), 'style' => 'secondary'],
        ]" />

@endsection