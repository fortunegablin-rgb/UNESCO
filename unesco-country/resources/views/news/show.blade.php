@extends('layouts.app')

@php
    $image = $article->getFirstMediaUrl('featured_image')
        ?: ($article->featured_image ? \App\Support\Site::image('storage/' . $article->featured_image) : null);
    $published = $article->published_at ?? $article->created_at;
@endphp

@section('title', $article->title . (' ' . __('— News | ZIMNATCOM for UNESCO')))
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags((string) $article->excerpt), 155))
@section('og_title', $article->title)
@section('og_description', \Illuminate\Support\Str::limit(strip_tags((string) $article->excerpt), 155))
@if ($image)
    @section('og_image', $image)
@endif

@section('content')

    <x-page-hero
        :eyebrow="ucfirst(__(str_replace('_', ' ', $article->category))) . ' · ' . $published->locale(app()->getLocale())->translatedFormat('j F Y')"
        :title="$article->title"
        :lead="strip_tags((string) $article->excerpt)"
        :image="$image ? str_replace(asset(''), '', $image) : null"
        :breadcrumbs="[
            ['label' => __('News'), 'href' => zim_url('news.index')],
            ['label' => \Illuminate\Support\Str::limit($article->title, 48)],
        ]" />

    <x-section-nav />

    {{-- Engraved stone surface --}}
    <div class="stone-engraved">

    <section class="bg-white/45 py-16 md:py-20">
        <div class="shell">
            <div class="grid gap-14 lg:grid-cols-12 lg:gap-16">
                <article class="lg:col-span-8">
                    @if ($image)
                        <img src="{{ \App\Support\Site::image($image) }}" alt=""
                             class="mb-10 aspect-[16/9] w-full rounded-xl border border-stone-deep object-cover" loading="lazy">
                    @endif

                    <div class="prose-gov text-[1.0625rem] md:text-[1.1rem]">
                        @if ($article->content)
                            @foreach (preg_split('/\n\s*\n/', trim(strip_tags((string) $article->content, '<p><br><strong><em><ul><ol><li><a><h2><h3><blockquote>'))) as $paragraph)
                                @continue (trim($paragraph) === '')
                                {!! str_starts_with(trim($paragraph), '<') ? $paragraph : '<p>' . e($paragraph) . '</p>' !!}
                            @endforeach
                        @else
                            <p>{{ $article->excerpt }}</p>
                        @endif
                    </div>

                    <div class="mt-12 flex flex-wrap items-center gap-3 border-t border-stone-deep pt-8">
                        <a href="{{ zim_url('news.index') }}"
                           class="focus-ring inline-flex items-center gap-2 rounded-xl border border-navy/20 px-5 py-3 text-[14px] font-semibold text-navy transition-colors hover:border-unesco hover:text-unesco-deep">
                            <x-ico name="arrow-right" class="h-4 w-4 rotate-180" />
                            {{ __('All news') }}
                        </a>
                        <a href="{{ zim_url('news.index', ['category' => $article->category]) }}"
                           class="focus-ring inline-flex items-center gap-2 rounded-md bg-navy px-5 py-3 text-[14px] font-semibold text-white transition-colors hover:bg-unesco-deep">
                            {{ __('More') }} {{ str_replace('_', ' ', $article->category) }}
                        </a>
                    </div>
                </article>

                <aside class="lg:col-span-4">
                    <div class="lg:sticky lg:top-28">
                        <div class="rounded-xl border border-stone-deep bg-stone p-6">
                            <p class="eyebrow text-slate-ink/50">{{ __('Article details') }}</p>
                            <dl class="mt-4 divide-y divide-stone-deep">
                                <div class="py-3 first:pt-0">
                                    <dt class="text-[12.5px] text-slate-ink/55">{{ __('Category') }}</dt>
                                    <dd class="mt-1 text-[14px] font-medium text-navy">{{ ucfirst(__(str_replace('_', ' ', $article->category))) }}</dd>
                                </div>
                                <div class="py-3">
                                    <dt class="text-[12.5px] text-slate-ink/55">{{ __('Published') }}</dt>
                                    <dd class="mt-1 text-[14px] font-medium text-navy">{{ $published->locale(app()->getLocale())->translatedFormat('j F Y') }}</dd>
                                </div>
                                @if (! empty($article->sdg_alignment))
                                    <div class="py-3 last:pb-0">
                                        <dt class="text-[12.5px] text-slate-ink/55">{{ __('SDG alignment') }}</dt>
                                        <dd class="mt-2 flex flex-wrap gap-1.5">
                                            @foreach ($article->sdg_alignment as $sdg)
                                                <span class="rounded-full bg-sky px-2.5 py-1 text-[11.5px] font-semibold text-unesco-deep">{{ $sdg }}</span>
                                            @endforeach
                                        </dd>
                                    </div>
                                @endif
                            </dl>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    @if ($relatedArticles->isNotEmpty())
        <section class="border-t border-stone-deep bg-white/30 py-16 md:py-20">
            <div class="shell">
                <x-section-heading :eyebrow="__('Continue reading')" :title="__('Related updates')" />
                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($relatedArticles as $related)
                        <x-card
                            :href="zim_url('news.show', ['slug' => $related->slug])"
                            :title="$related->title"
                            :eyebrow="ucfirst(__(str_replace('_', ' ', $related->category)))"
                            :description="\Illuminate\Support\Str::limit(strip_tags((string) $related->excerpt), 140)"
                            :meta="[($related->published_at ?? $related->created_at)->locale(app()->getLocale())->translatedFormat('j F Y')]"
                            cta="Read the article" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    </div>

@endsection
