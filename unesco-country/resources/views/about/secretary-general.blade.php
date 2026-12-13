@extends('layouts.app')

@section('title', __('Message from the Chairperson — ZIMNATCOM for UNESCO'))
@section('meta_description', __('A welcome message from the Chairperson of the Zimbabwe National Commission for UNESCO on the Commission\'s role in connecting Zimbabwe with UNESCO.'))

@section('content')

    <x-page-hero
        :eyebrow="__('About the Commission')"
        :title="__('Message from the Chairperson')"
        :lead="$message['title']"
        :breadcrumbs="[
            ['label' => 'About', 'href' => zim_url('about')],
            ['label' => __('Message from the Chairperson')],
        ]" />

    <x-section-nav />

    <section class="bg-white py-16 md:py-20">
        <div class="shell">
            <div class="grid gap-14 lg:grid-cols-12 lg:gap-16">

                {{-- Leadership panel --}}
                <aside class="lg:col-span-4">
                    <div class="lg:sticky lg:top-28">
                        @php
                            $chairPhoto = $chairperson['photo'] ?? null;
                            $chairHasPhoto = $chairPhoto && file_exists(public_path($chairPhoto));
                        @endphp
                        <div class="rounded-xl border border-stone-deep bg-stone p-7">
                            @if ($chairHasPhoto)
                                {{-- Portrait of the Chairperson --}}
                                <div class="overflow-hidden rounded-xl border border-stone-deep">
                                    <img src="{{ \App\Support\Site::image($chairPhoto) }}"
                                         alt="{{ $chairperson['name'] }}, {{ $chairperson['role'] }}"
                                         class="aspect-[4/5] w-full object-cover object-center"
                                         loading="lazy" decoding="async">
                                </div>
                            @else
                                <div class="flex aspect-[4/5] items-center justify-center rounded-xl bg-gradient-to-br from-navy-deep via-navy to-unesco-ink">
                                    <div class="grid-veil absolute h-full w-full opacity-0" aria-hidden="true"></div>
                                    <div class="text-center">
                                        <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-white/10 text-gold-soft ring-1 ring-white/20">
                                            <x-ico name="institution" class="h-7 w-7" />
                                        </span>
                                        <p class="mt-4 px-6 font-serif text-[15px] font-semibold text-white">
                                            {{ __('Zimbabwe National Commission for UNESCO') }}
                                        </p>
                                    </div>
                                </div>
                            @endif

                            <p class="mt-6 eyebrow text-gold">{{ $chairperson['role'] }}</p>
                            <p class="mt-2 font-serif text-[16px] leading-snug font-semibold text-navy">{{ $chairperson['name'] }}</p>
                            <p class="mt-1 text-[13.5px] leading-relaxed text-slate-ink/75">{{ __('Zimbabwe National Commission for UNESCO') }}</p>
                        </div>
                    </div>
                </aside>

                {{-- Message --}}
                <div class="lg:col-span-8">
                    <div class="prose-gov text-[1.0625rem] md:text-[1.125rem]">
                        @foreach ($message['body'] as $paragraph)
                            @if ($loop->first)
                                <p class="font-serif text-[1.3rem] leading-relaxed text-navy md:text-[1.4rem]">{{ $paragraph }}</p>
                            @elseif ($loop->index === 2)
                                <blockquote class="my-8 border-l-4 border-gold bg-gold-tint px-6 py-6 md:px-8">
                                    <p class="m-0 font-serif text-[1.15rem] leading-relaxed text-navy md:text-[1.25rem]">
                                        &ldquo;{{ $paragraph }}&rdquo;
                                    </p>
                                </blockquote>
                            @else
                                <p>{{ $paragraph }}</p>
                            @endif
                        @endforeach
                    </div>


                    <div class="mt-10 grid gap-4 sm:grid-cols-2">
                        <a href="{{ zim_url('programmes.index') }}"
                           class="focus-ring group flex items-center justify-between gap-4 rounded-xl border border-stone-deep bg-white px-5 py-4 transition-colors hover:border-unesco/40">
                            <span>
                                <span class="eyebrow text-gold">{{ __('Explore') }}</span>
                                <span class="mt-1 block font-serif text-[15.5px] font-semibold text-navy group-hover:text-unesco">{{ __('UNESCO Programmes') }}</span>
                            </span>
                            <x-ico name="arrow-right" class="h-4 w-4 text-gold transition-transform group-hover:translate-x-1" />
                        </a>
                        <a href="{{ zim_url('opportunities') }}"
                           class="focus-ring group flex items-center justify-between gap-4 rounded-xl border border-stone-deep bg-white px-5 py-4 transition-colors hover:border-unesco/40">
                            <span>
                                <span class="eyebrow text-gold">{{ __('Take part') }}</span>
                                <span class="mt-1 block font-serif text-[15.5px] font-semibold text-navy group-hover:text-unesco">{{ __('Opportunities') }}</span>
                            </span>
                            <x-ico name="arrow-right" class="h-4 w-4 text-gold transition-transform group-hover:translate-x-1" />
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection