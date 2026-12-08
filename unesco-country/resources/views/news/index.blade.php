@extends('layouts.app')

@section('title', 'News Centre — ZIMNATCOM for UNESCO')
@section('meta_description', 'Updates from the Zimbabwe National Commission for UNESCO: Commission activities, UNESCO programmes, stakeholder engagements, missions, workshops and heritage initiatives.')

@php
    $news = zim_content('news');
    $categories = [
        'all' => 'All updates',
        'news' => 'News',
        'story' => 'Stories',
        'press_release' => 'Press releases',
    ];
    $activeCategory = request()->query('category', 'all');
@endphp

@section('content')

    <x-page-hero
        eyebrow="News Centre"
        title="News"
        :lead="$news['lead']"
        :breadcrumbs="[['label' => 'News']]" />

    <x-section-nav />

    {{-- Engraved stone surface --}}
    <div class="stone-engraved">

    {{-- Coverage and categories --}}
    <section class="bg-white/45 py-14 md:py-16">
        <div class="shell">
            <div class="grid gap-10 lg:grid-cols-12 lg:gap-16">
                <div class="lg:col-span-7">
                    <p class="text-[15.5px] leading-relaxed text-slate-ink/85 pretty">{{ $news['body'] }}</p>
                </div>

                <div class="lg:col-span-5">
                    <p class="eyebrow text-gold">{{ $news['categories_heading'] }}</p>
                    <span class="mt-3 mb-4 block h-px w-10 bg-gold/50" aria-hidden="true"></span>
                    <ul class="flex flex-wrap gap-2">
                        @foreach ($news['categories'] as $category)
                            <li class="rounded-full border border-stone-deep bg-stone px-3 py-1.5 text-[12.5px] text-slate-ink/75">
                                {{ $category }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- Filters --}}
    <section class="border-y border-stone-deep bg-white/30">
        <div class="shell">
            <nav class="flex flex-wrap items-center gap-2 py-4" aria-label="News categories">
                @foreach ($categories as $key => $label)
                    @php
                        $isActive = $activeCategory === $key;
                        $url = $key === 'all'
                            ? zim_url('news.index')
                            : zim_url('news.index', ['category' => $key]);
                    @endphp
                    <a href="{{ $url }}"
                       @if ($isActive) aria-current="page" @endif
                       class="focus-ring rounded-full px-4 py-2 text-[13.5px] font-semibold transition-colors {{ $isActive ? 'bg-navy text-white' : 'border border-stone-deep bg-white text-slate-ink/80 hover:border-unesco/40 hover:text-unesco-deep' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </div>
    </section>

    {{-- Articles --}}
    <section class="bg-white/45 py-16 md:py-20">
        <div class="shell">
            @if ($articles->isNotEmpty())
                <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($articles as $article)
                        @php
                            $image = $article->getFirstMediaUrl('featured_image')
                                ?: ($article->featured_image ? asset('storage/' . $article->featured_image) : null);
                        @endphp

                        <x-card
                            :href="zim_url('news.show', ['slug' => $article->slug])"
                            :title="$article->title"
                            :eyebrow="ucfirst(str_replace('_', ' ', $article->category))"
                            :description="\Illuminate\Support\Str::limit(strip_tags((string) $article->excerpt), 160)"
                            :image="$image"
                            :meta="[$article->published_at?->format('j F Y') ?? $article->created_at->format('j F Y')]"
                            cta="Read the article" />
                    @endforeach
                </div>

                <div class="mt-12">
                    {{ $articles->links() }}
                </div>
            @else
                <x-empty-state
                    title="No updates have been published yet"
                    body="Announcements, stories and press releases are published here by the ZIMNATCOM Secretariat. In the meantime, you can explore the Commission's programmes and Zimbabwe's UNESCO designations."
                    icon="news">
                    <div class="mt-7 flex flex-wrap justify-center gap-3">
                        <a href="{{ zim_url('programmes.index') }}"
                           class="focus-ring inline-flex items-center gap-2 rounded-md bg-navy px-5 py-3 text-[14px] font-semibold text-white transition-colors hover:bg-unesco-deep">
                            Explore programmes
                            <x-ico name="arrow-right" class="h-4 w-4" />
                        </a>
                        <a href="{{ zim_url('heritage.index') }}"
                           class="focus-ring inline-flex items-center gap-2 rounded-xl border border-navy/20 px-5 py-3 text-[14px] font-semibold text-navy transition-colors hover:border-unesco hover:text-unesco-deep">
                            UNESCO in Zimbabwe
                        </a>
                    </div>
                </x-empty-state>
            @endif
        </div>
    </section>

        </div>

<x-cta-band
        title="Stay informed"
        body="Follow ZIMNATCOM through its official communication platforms for news, opportunities, events and updates."
        :links="[
            ['label' => 'Events calendar', 'href' => zim_url('events.index')],
            ['label' => 'Opportunities', 'href' => zim_url('opportunities'), 'style' => 'secondary'],
        ]" />

@endsection