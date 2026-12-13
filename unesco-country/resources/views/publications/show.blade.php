@extends('layouts.app')

@php
    $cover = $publication->getFirstMediaUrl('cover_image')
        ?: ($publication->cover_image ? \App\Support\Site::image('storage/' . $publication->cover_image) : null);
    $file = $publication->getFirstMediaUrl('file')
        ?: ($publication->file_path ? asset('storage/' . $publication->file_path) : null);
@endphp

@section('title', $publication->title . (' ' . __('— Publications | ZIMNATCOM for UNESCO')))
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags((string) $publication->description), 155))

@section('content')

    <x-page-hero
        :eyebrow="ucfirst(__($publication->category)) . ($publication->publication_date ? ' · ' . $publication->publication_date->locale(app()->getLocale())->translatedFormat('F Y') : '')"
        :title="$publication->title"
        :lead="strip_tags((string) $publication->description)"
        :breadcrumbs="[
            ['label' => 'Publications', 'href' => zim_url('publications.index')],
            ['label' => \Illuminate\Support\Str::limit($publication->title, 48)],
        ]" />

    <x-section-nav />

    {{-- Engraved stone surface --}}
    <div class="stone-engraved">

    <section class="bg-white/45 py-16 md:py-20">
        <div class="shell">
            <div class="grid gap-14 lg:grid-cols-12 lg:gap-16">
                <article class="lg:col-span-8">
                    <div class="prose-gov text-[1.0625rem] md:text-[1.1rem]">
                        <p>{{ $publication->description }}</p>
                    </div>

                    @if ($file)
                        <div class="mt-10 flex flex-wrap items-center gap-3 border-t border-stone-deep pt-8">
                            <a href="{{ $file }}" target="_blank" rel="noopener"
                               class="focus-ring inline-flex items-center gap-2 rounded-md bg-navy px-5 py-3 text-[14px] font-semibold text-white transition-colors hover:bg-unesco-deep">
                                <x-ico name="download" class="h-4 w-4" />
                                {{ __('Download publication') }}
                            </a>
                            <a href="{{ zim_url('publications.index') }}"
                               class="focus-ring inline-flex items-center gap-2 rounded-xl border border-navy/20 px-5 py-3 text-[14px] font-semibold text-navy transition-colors hover:border-unesco hover:text-unesco-deep">
                                {{ __('All publications') }}
                            </a>
                        </div>
                    @else
                        <p class="mt-10 rounded-lg border-l-4 border-gold bg-gold-tint px-6 py-5 text-[14.5px] leading-relaxed text-slate-ink">
                            {{ __('A downloadable copy of this resource is not yet available. Contact the Secretariat to request access.') }}
                        </p>
                    @endif
                </article>

                <aside class="lg:col-span-4">
                    <div class="space-y-6 lg:sticky lg:top-28">
                        @if ($cover)
                            <img src="{{ \App\Support\Site::image($cover) }}" alt=""
                                 class="w-full rounded-xl border border-stone-deep object-cover" loading="lazy">
                        @endif

                        <div class="rounded-xl border border-stone-deep bg-stone p-6">
                            <p class="eyebrow text-slate-ink/50">{{ __('Resource details') }}</p>
                            <dl class="mt-4 divide-y divide-stone-deep">
                                <div class="py-3 first:pt-0">
                                    <dt class="text-[12.5px] text-slate-ink/55">{{ __('Category') }}</dt>
                                    <dd class="mt-1 text-[14px] font-medium text-navy">{{ ucfirst(__($publication->category)) }}</dd>
                                </div>
                                @if ($publication->author)
                                    <div class="py-3">
                                        <dt class="text-[12.5px] text-slate-ink/55">{{ __('Author') }}</dt>
                                        <dd class="mt-1 text-[14px] font-medium text-navy">{{ $publication->author }}</dd>
                                    </div>
                                @endif
                                @if ($publication->publication_date)
                                    <div class="py-3">
                                        <dt class="text-[12.5px] text-slate-ink/55">{{ __('Published') }}</dt>
                                        <dd class="mt-1 text-[14px] font-medium text-navy">{{ $publication->publication_date->locale(app()->getLocale())->translatedFormat('F Y') }}</dd>
                                    </div>
                                @endif
                                @if ($publication->pages)
                                    <div class="py-3">
                                        <dt class="text-[12.5px] text-slate-ink/55">{{ __('Extent') }}</dt>
                                        <dd class="mt-1 text-[14px] font-medium text-navy">{{ trans_choice(':count page|:count pages', $publication->pages, ['count' => $publication->pages]) }}</dd>
                                    </div>
                                @endif
                                @if ($publication->isbn)
                                    <div class="py-3 last:pb-0">
                                        <dt class="text-[12.5px] text-slate-ink/55">ISBN</dt>
                                        <dd class="mt-1 text-[14px] font-medium text-navy">{{ $publication->isbn }}</dd>
                                    </div>
                                @endif
                            </dl>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    @if ($relatedPublications->isNotEmpty())
        <section class="border-t border-stone-deep bg-white/30 py-16 md:py-20">
            <div class="shell">
                <x-section-heading :eyebrow="__('Continue reading')" :title="__('Related resources')" />
                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($relatedPublications as $related)
                        <x-card
                            :href="zim_url('publications.show', ['slug' => $related->slug])"
                            :title="$related->title"
                            :eyebrow="ucfirst(__($related->category))"
                            :description="\Illuminate\Support\Str::limit(strip_tags((string) $related->description), 140)"
                            :meta="array_filter([$related->publication_date?->locale(app()->getLocale())->translatedFormat('F Y'), $related->author])"
                            cta="View resource" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    </div>

@endsection
