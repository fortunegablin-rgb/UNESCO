@extends('layouts.app')

@section('title', __('Publications and Resources — ZIMNATCOM for UNESCO'))
@section('meta_description', __('Reports, strategic plans, policy documents, guidelines, UNESCO publications and other resources from the Zimbabwe National Commission for UNESCO.'))

@php
    $pubs = zim_content('publications');
    $categories = [
        'report' => __('Reports'),
        'newsletter' => __('Newsletters'),
        'handbook' => __('Handbooks'),
        'policy' => __('Policy documents'),
    ];
    $activeCategory = request()->query('category');
    $search = request()->query('search');
@endphp

@section('content')

    <x-page-hero
        :eyebrow="__('Resources')"
        :title="__('Publications and Resources')"
        :lead="$pubs['lead']"
        :breadcrumbs="[['label' => 'Publications']]" />

    <x-section-nav />

    {{-- Engraved stone surface --}}
    <div class="stone-engraved">

    {{-- What we publish --}}
    <section class="bg-white/45 py-14 md:py-16">
        <div class="shell">
            <div class="grid gap-10 lg:grid-cols-12 lg:gap-16">
                <div class="lg:col-span-7">
                    <p class="eyebrow text-gold">{{ $pubs['types_heading'] }}</p>
                    <span class="mt-3 mb-4 block h-px w-10 bg-gold/50" aria-hidden="true"></span>
                    <ul class="grid gap-x-8 sm:grid-cols-2">
                        @foreach ($pubs['types'] as $type)
                            <li class="flex items-start gap-2.5 border-b border-stone-deep py-2.5 text-[14px] text-slate-ink">
                                <x-ico name="document" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-unesco" />
                                {{ $type }}
                            </li>
                        @endforeach
                    </ul>
                    <p class="mt-4 text-[13.5px] text-slate-ink/65">{{ $pubs['note'] }}</p>
                </div>

                <div class="lg:col-span-5">
                    {{-- Search and filter --}}
                    <form action="{{ zim_url('publications.index') }}" method="GET" role="search" class="rounded-xl border border-stone-deep bg-stone p-6">
                        <label for="publication-search" class="eyebrow text-slate-ink/50">{{ __('Search resources') }}</label>
                        <div class="mt-3 flex items-center gap-2 rounded-xl border border-stone-deep bg-white px-3">
                            <x-ico name="search" class="h-4 w-4 text-slate-ink/40" />
                            <input id="publication-search" type="search" name="search" value="{{ $search }}"
                                   placeholder="{{ __('Title, author or subject…') }}"
                                   class="focus-ring w-full border-0 bg-transparent py-3 text-[14px] text-navy placeholder:text-slate-ink/40 focus:outline-none">
                        </div>

                        @if ($activeCategory)
                            <input type="hidden" name="category" value="{{ $activeCategory }}">
                        @endif

                        <button type="submit"
                                class="focus-ring mt-4 w-full rounded-md bg-navy px-5 py-3 text-[14px] font-semibold text-white transition-colors hover:bg-unesco-deep">
                            {{ __('Search resources') }}
                        </button>
                    </form>

                    @if ($search)
                        <p class="mt-4 text-[13.5px] text-slate-ink/70">
                            {{ __('Showing results for') }} <strong class="text-navy">“{{ $search }}”</strong>.
                            <a href="{{ zim_url('publications.index') }}" class="link-quiet">{{ __('Clear') }}</a>
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Filters --}}
    <section class="border-y border-stone-deep bg-white/30">
        <div class="shell">
            <nav class="flex flex-wrap items-center gap-2 py-4" aria-label="{{ __('Publication categories') }}">
                <a href="{{ $search ? zim_url('publications.index', ['search' => $search]) : zim_url('publications.index') }}"
                   @if (! $activeCategory) aria-current="page" @endif
                   class="focus-ring rounded-full px-4 py-2 text-[13.5px] font-semibold transition-colors {{ ! $activeCategory ? 'bg-navy text-white' : 'border border-stone-deep bg-white text-slate-ink/80 hover:border-unesco/40 hover:text-unesco-deep' }}">
                    {{ __('All resources') }}
                </a>
                @foreach ($categories as $key => $label)
                    @php
                        $params = array_filter(['category' => $key, 'search' => $search]);
                    @endphp
                    <a href="{{ zim_url('publications.index', $params) }}"
                       @if ($activeCategory === $key) aria-current="page" @endif
                       class="focus-ring rounded-full px-4 py-2 text-[13.5px] font-semibold transition-colors {{ $activeCategory === $key ? 'bg-navy text-white' : 'border border-stone-deep bg-white text-slate-ink/80 hover:border-unesco/40 hover:text-unesco-deep' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </div>
    </section>

    {{-- Publications --}}
    <section class="bg-white/45 py-16 md:py-20">
        <div class="shell">
            @if ($publications->isNotEmpty())
                <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($publications as $publication)
                        @php
                            $cover = $publication->getFirstMediaUrl('cover_image')
                                ?: ($publication->cover_image ? \App\Support\Site::image('storage/' . $publication->cover_image) : null);
                            $file = $publication->getFirstMediaUrl('file') ?: ($publication->file_path ? asset('storage/' . $publication->file_path) : null);
                        @endphp

                        <x-card
                            :href="zim_url('publications.show', ['slug' => $publication->slug])"
                            :title="$publication->title"
                            :eyebrow="ucfirst(__($publication->category))"
                            :description="\Illuminate\Support\Str::limit(strip_tags((string) $publication->description), 150)"
                            :image="$cover"
                            :meta="array_filter([
                                $publication->publication_date?->locale(app()->getLocale())->translatedFormat('F Y'),
                                $publication->author,
                                $publication->pages ? trans_choice(':count page|:count pages', $publication->pages, ['count' => $publication->pages]) : null,
                            ])"
                            cta="View resource">
                            @if ($file)
                                <span class="mt-4 inline-flex items-center gap-2 self-start text-[13px] font-semibold text-unesco-deep">
                                    <x-ico name="download" class="h-3.5 w-3.5" />
                                    {{ __('Download available') }}
                                </span>
                            @endif
                        </x-card>
                    @endforeach
                </div>

                <div class="mt-12">{{ $publications->links() }}</div>
            @else
                <x-empty-state
                    title="{{ $search || $activeCategory ? __('No resources match your search') : __('No resources have been published yet') }}"
                    body="{{ $search || $activeCategory
                        ? __('Try a different keyword or clear the filters to see every resource held in the centre.')
                        : __('Reports, strategic plans, policy documents, guidelines and UNESCO publications are published here by the ZIMNATCOM Secretariat.') }}"
                    icon="library">
                    <div class="mt-7 flex flex-wrap justify-center gap-3">
                        @if ($search || $activeCategory)
                            <a href="{{ zim_url('publications.index') }}"
                               class="focus-ring inline-flex items-center gap-2 rounded-md bg-navy px-5 py-3 text-[14px] font-semibold text-white transition-colors hover:bg-unesco-deep">
                                {{ __('Clear filters') }}
                            </a>
                        @endif
                        <a href="{{ zim_url('media') }}"
                           class="focus-ring inline-flex items-center gap-2 rounded-xl border border-navy/20 px-5 py-3 text-[14px] font-semibold text-navy transition-colors hover:border-unesco hover:text-unesco-deep">
                            {{ __('Visit the Media Centre') }}
                        </a>
                    </div>
                </x-empty-state>
            @endif
        </div>
    </section>

    </div>

@endsection