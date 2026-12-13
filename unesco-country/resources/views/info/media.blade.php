@extends('layouts.app')

@section('title', __('Media Centre — Photographs, Videos and Press Materials | ZIMNATCOM'))
@section('meta_description', __('The ZIMNATCOM Media Centre provides access to official photographs, videos, speeches, press releases and other communication materials from the Zimbabwe National Commission for UNESCO.'))

@section('content')

    <x-page-hero
        :eyebrow="__('Resources')"
        :title="__('Media Centre')"
        :lead="$media['lead']"
        :breadcrumbs="[['label' => __('Media Centre')]]" />

    <x-section-nav />

    {{-- Engraved stone surface --}}
    <div class="stone-engraved">

    <section class="bg-white/45 py-16 md:py-20">
        <div class="shell">
            <div class="grid gap-6 lg:grid-cols-2">

                {{-- Photo gallery --}}
                <div class="rounded-xl border border-stone-deep bg-white p-8">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-sky text-unesco-deep ring-1 ring-sky-deep">
                        <x-ico name="globe" class="h-5 w-5" />
                    </span>
                    <h2 class="mt-5 font-serif text-[1.3rem] font-semibold text-navy">{{ $media['photo_heading'] }}</h2>
                    <p class="mt-2 text-[14.5px] text-slate-ink/75">{{ $media['photo_lead'] }}</p>

                    <ul class="mt-5 grid gap-x-6 sm:grid-cols-2">
                        @foreach ($media['photo_categories'] as $category)
                            <li class="flex items-start gap-2.5 border-b border-stone-deep py-2.5 text-[13.5px] text-slate-ink">
                                <x-ico name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-unesco" />
                                {{ $category }}
                            </li>
                        @endforeach
                    </ul>

                    @if (! empty($media['gallery_photos']))
                        <div class="mt-6 grid gap-3 sm:grid-cols-2">
                            @foreach ($media['gallery_photos'] as $photo)
                                <figure class="overflow-hidden rounded-xl border border-stone-deep bg-stone/60">
                                    <img src="{{ \App\Support\Site::image($photo['src']) }}" alt="{{ $photo['alt'] ?? $photo['title'] ?? '' }}" class="aspect-[16/10] w-full object-cover" loading="lazy" decoding="async">
                                    @if (! empty($photo['caption']) || ! empty($photo['title']))<figcaption class="p-3 text-xs text-slate-ink/75">{{ ($photo['caption'] ?? null) ?: $photo['title'] }}</figcaption>@endif
                                </figure>
                            @endforeach
                        </div>
                    @else
                        <div class="mt-6 aspect-[16/9] rounded-xl border border-dashed border-stone-deep bg-stone/60 p-6">
                            <div class="flex h-full flex-col items-center justify-center text-center">
                                <x-ico name="document" class="h-6 w-6 text-slate-ink/35" />
                                <p class="mt-3 text-[13.5px] font-medium text-slate-ink/70">{{ __('Gallery items are published by the Secretariat') }}</p>
                                <p class="mt-1 max-w-sm text-[12.5px] text-slate-ink/55">{{ __('Official photographs will appear here as they are released.') }}</p>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Video gallery --}}
                <div class="rounded-xl border border-stone-deep bg-white p-8">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-sky text-unesco-deep ring-1 ring-sky-deep">
                        <x-ico name="communication" class="h-5 w-5" />
                    </span>
                    <h2 class="mt-5 font-serif text-[1.3rem] font-semibold text-navy">{{ $media['video_heading'] }}</h2>
                    <p class="mt-2 text-[14.5px] text-slate-ink/75">{{ $media['video_lead'] }}</p>

                    <ul class="mt-5 grid gap-x-6 sm:grid-cols-2">
                        @foreach ($media['video_categories'] as $category)
                            <li class="flex items-start gap-2.5 border-b border-stone-deep py-2.5 text-[13.5px] text-slate-ink">
                                <x-ico name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-unesco" />
                                {{ $category }}
                            </li>
                        @endforeach
                    </ul>

                    @if (! empty($media['gallery_videos']))
                        <div class="mt-6 grid gap-3">
                            @foreach ($media['gallery_videos'] as $video)
                                <figure class="overflow-hidden rounded-xl border border-stone-deep bg-stone/60">
                                    @if (str_contains($video['src'] ?? '', 'youtube.com') || str_contains($video['src'] ?? '', 'youtu.be'))
                                        <a href="{{ $video['src'] }}" target="_blank" rel="noopener noreferrer" class="flex aspect-video items-center justify-center bg-navy text-white"><span class="rounded-full border border-white/40 px-5 py-3">{{ __('Play video') }}</span></a>
                                    @else
                                        <video controls preload="metadata" class="aspect-video w-full bg-navy"><source src="{{ \App\Support\Site::image($video['src']) }}"></video>
                                    @endif
                                    @if (! empty($video['caption']) || ! empty($video['title']))<figcaption class="p-3 text-xs text-slate-ink/75">{{ ($video['caption'] ?? null) ?: $video['title'] }}</figcaption>@endif
                                </figure>
                            @endforeach
                        </div>
                    @else
                        <div class="mt-6 aspect-[16/9] rounded-xl border border-dashed border-stone-deep bg-stone/60 p-6">
                            <div class="flex h-full flex-col items-center justify-center text-center">
                                <x-ico name="communication" class="h-6 w-6 text-slate-ink/35" />
                                <p class="mt-3 text-[13.5px] font-medium text-slate-ink/70">{{ __('Video features are published by the Secretariat') }}</p>
                                <p class="mt-1 max-w-sm text-[12.5px] text-slate-ink/55">{{ __('Programme features and event highlights will appear here.') }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <p class="mt-8 rounded-lg border-l-4 border-gold bg-gold-tint px-6 py-5 text-[14.5px] leading-relaxed text-slate-ink">
                {{ $media['note'] }}
            </p>
        </div>
    </section>

        </div>

<x-cta-band
        :title="__('Media enquiries')"
        :body="__('Journalists and media organisations seeking information, interviews, official statements or assets from the Commission can submit an enquiry to the Secretariat.')"
        :links="[
            ['label' => 'Submit a media enquiry', 'href' => zim_url('contact')],
            ['label' => 'Press releases in the news centre', 'href' => zim_url('news.index', ['category' => 'press_release']), 'style' => 'secondary'],
        ]" />

@endsection