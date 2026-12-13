@extends('layouts.app')

@section('title', $query ? (__('Search:') . ' ') . $query . (' ' . __('— ZIMNATCOM for UNESCO')) : __('Search — ZIMNATCOM for UNESCO'))
@section('meta_description', __('Search the Zimbabwe National Commission for UNESCO website for programmes, UNESCO designations, opportunities, publications and institutional information.'))

@section('content')

    <x-page-hero
        :eyebrow="__('Search')"
        :title="__('Search this website')"
        :lead="__('Find programmes, UNESCO designations, conventions, opportunities, news and institutional information.')"
        :breadcrumbs="[['label' => __('Search')]]"
        size="compact">
        <form action="{{ zim_url('search') }}" method="GET" role="search" class="mt-8 max-w-2xl">
            <label for="search-input" class="sr-only">{{ __('Search this website') }}</label>
            <div class="flex flex-col gap-3 sm:flex-row">
                <div class="flex flex-1 items-center gap-3 rounded-xl border border-white/25 bg-white/10 px-4 backdrop-blur-sm">
                    <x-ico name="search" class="h-4 w-4 shrink-0 text-gold-soft" />

    {{-- Engraved stone surface --}}
    <div class="stone-engraved">
                    <input id="search-input" type="search" name="q" value="{{ $query }}" autofocus
                           placeholder="{{ __('Try “World Heritage”, “biosphere” or “O3 PLUS”') }}"
                           class="w-full border-0 bg-transparent py-3.5 text-[15px] text-white placeholder:text-white/45 focus:outline-none">
                </div>
                <button type="submit"
                        class="focus-ring shrink-0 rounded-lg bg-white px-6 py-3.5 text-[14.5px] font-semibold text-navy transition-colors hover:bg-gold-tint">
                    {{ __('Search') }}
                </button>
            </div>
        </form>
    </x-page-hero>

    <section class="bg-white/45 py-16 md:py-20">
        <div class="shell">
            @if ($query === '')
                {{-- Empty state with suggestions --}}
                <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
                    <div class="lg:col-span-5">
                        <x-section-heading
                            :eyebrow="__('Where to start')"
                            :title="__('Popular searches')"
                            :lead="__('Select a topic to see related pages, programmes and designations.')" />
                    </div>
                    <div class="lg:col-span-7">
                        <ul class="flex flex-wrap gap-2.5">
                            @foreach ($suggestions as $suggestion)
                                <li>
                                    <a href="{{ zim_url('search', ['q' => __($suggestion['query'])]) }}"
                                       class="focus-ring inline-flex items-center gap-2 rounded-full border border-stone-deep bg-stone px-4 py-2.5 text-[13.5px] font-medium text-slate-ink transition-colors hover:border-unesco/40 hover:text-unesco-deep">
                                        <x-ico name="search" class="h-3.5 w-3.5 text-gold" />
                                        {{ __($suggestion['label']) }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>

                        <div class="mt-10 grid gap-4 sm:grid-cols-2">
                            @foreach ([
                                ['label' => 'UNESCO Programmes', 'route' => 'programmes.index'],
                                ['label' => 'UNESCO in Zimbabwe', 'route' => 'heritage.index'],
                                ['label' => 'Opportunities', 'route' => 'opportunities'],
                                ['label' => 'Publications and Resources', 'route' => 'publications.index'],
                            ] as $link)
                                <a href="{{ zim_url($link['route']) }}"
                                   class="focus-ring group flex items-center justify-between gap-3 rounded-xl border border-stone-deep bg-white px-5 py-4 transition-colors hover:border-unesco/40">
                                    <span class="font-serif text-[15px] font-semibold text-navy group-hover:text-unesco">{{ __($link['label']) }}</span>
                                    <x-ico name="arrow-right" class="h-4 w-4 text-gold transition-transform group-hover:translate-x-1" />
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @else
                <div class="flex flex-col gap-3 border-b border-stone-deep pb-6 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="eyebrow text-gold">{{ __('Search results') }}</p>
                        <h2 class="mt-2 font-serif text-[1.6rem] font-semibold text-navy">
                            {{ trans_choice(':count result|:count results', $totalResults, ['count' => $totalResults]) }} {{ __('for') }} « {{ $query }} »
                        </h2>
                    </div>
                    <a href="{{ zim_url('search') }}" class="focus-ring link-quiet text-[14px]">{{ __('New search') }}</a>
                </div>

                @if ($totalResults === 0)
                    <x-empty-state
                        class="mt-10"
                        :title="__('No results found')"
                        :body="__('Try a shorter or more general keyword — for example “heritage”, “education” or “culture”. You can also browse the programme directory.')"
                        icon="search">
                        <div class="mt-7 flex flex-wrap justify-center gap-3">
                            <a href="{{ zim_url('programmes.index') }}"
                               class="focus-ring inline-flex items-center gap-2 rounded-md bg-navy px-5 py-3 text-[14px] font-semibold text-white transition-colors hover:bg-unesco-deep">
                                {{ __('Browse programmes') }}
                            </a>
                            <a href="{{ zim_url('contact') }}"
                               class="focus-ring inline-flex items-center gap-2 rounded-xl border border-navy/20 px-5 py-3 text-[14px] font-semibold text-navy transition-colors hover:border-unesco hover:text-unesco-deep">
                                {{ __('Ask the Secretariat') }}
                            </a>
                        </div>
                    </x-empty-state>
                @else
                    {{-- Institutional content --}}
                    @if (! empty($contentResults))
                        <div class="mt-10">
                            <p class="eyebrow text-slate-ink/50">{{ __('On this website') }}</p>
                            <span class="mt-3 mb-6 block h-px w-10 bg-gold" aria-hidden="true"></span>

                            <ul class="divide-y divide-stone-deep border-y border-stone-deep">
                                @foreach ($contentResults as $result)
                                    <li>
                                        <a href="{{ $result['href'] }}"
                                           class="focus-ring group grid gap-2 py-5 transition-colors hover:bg-stone/60 sm:grid-cols-12 sm:gap-6 sm:px-4">
                                            <span class="sm:col-span-3">
                                                <span class="eyebrow text-gold">{{ $result['kind'] }}</span>
                                            </span>
                                            <span class="sm:col-span-9">
                                                <span class="block font-serif text-[1.1rem] leading-snug font-semibold text-navy group-hover:text-unesco">
                                                    {{ $result['title'] }}
                                                </span>
                                                @if ($result['excerpt'])
                                                    <span class="mt-1.5 block text-[14px] leading-relaxed text-slate-ink/75">
                                                        {{ \Illuminate\Support\Str::limit($result['excerpt'], 190) }}
                                                    </span>
                                                @endif
                                                <span class="mt-2 flex items-center gap-2 text-[13px] font-semibold text-unesco-deep">
                                                    {{ __('Open page') }}
                                                    <x-ico name="arrow-right" class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1" />
                                                </span>
                                            </span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- News --}}
                    @if ($articles->isNotEmpty())
                        <div class="mt-14">
                            <p class="eyebrow text-slate-ink/50">{{ __('News') }}</p>
                            <span class="mt-3 mb-6 block h-px w-10 bg-gold" aria-hidden="true"></span>
                            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach ($articles as $article)
                                    <x-card
                                        :href="zim_url('news.show', ['slug' => $article->slug])"
                                        :title="$article->title"
                                        :eyebrow="ucfirst(__(str_replace('_', ' ', $article->category)))"
                                        :description="\Illuminate\Support\Str::limit(strip_tags((string) $article->excerpt), 140)"
                                        cta="Read the article" />
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Events --}}
                    @if ($events->isNotEmpty())
                        <div class="mt-14">
                            <p class="eyebrow text-slate-ink/50">{{ __('Events') }}</p>
                            <span class="mt-3 mb-6 block h-px w-10 bg-gold" aria-hidden="true"></span>
                            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach ($events as $event)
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

                    {{-- Publications --}}
                    @if ($publications->isNotEmpty())
                        <div class="mt-14">
                            <p class="eyebrow text-slate-ink/50">Publications</p>
                            <span class="mt-3 mb-6 block h-px w-10 bg-gold" aria-hidden="true"></span>
                            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach ($publications as $publication)
                                    <x-card
                                        :href="zim_url('publications.show', ['slug' => $publication->slug])"
                                        :title="$publication->title"
                                        :eyebrow="ucfirst(__($publication->category))"
                                        :description="\Illuminate\Support\Str::limit(strip_tags((string) $publication->description), 140)"
                                        cta="View resource" />
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endif
            @endif
        </div>
    </section>

    </div>

@endsection