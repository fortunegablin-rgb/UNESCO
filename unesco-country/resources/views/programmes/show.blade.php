@extends('layouts.app')

@section('title', $programme['name'] . ' — ' . $sector['name'] . (' ' . __('| ZIMNATCOM for UNESCO')))
@section('meta_description', \Illuminate\Support\Str::limit($programme['summary'], 155))

@section('content')

    <x-page-hero
        :eyebrow="$sector['name'] . ' · ' . ($programme['kind'] ?? 'Programme')"
        :title="$programme['name']"
        :lead="$programme['summary']"
        :image="$sector['image']"
        :breadcrumbs="[
            ['label' => 'Programmes', 'href' => zim_url('programmes.index')],
            ['label' => $sector['name'], 'href' => zim_url('programmes.sector', ['sector' => $sector['slug']])],
            ['label' => $programme['abbr'] ?? $programme['name']],
        ]"
        :meta="collect($programme['facts'] ?? [])->take(3)->map(fn ($f) => ['label' => $f['label'], 'value' => $f['value']])->all()" />

    <x-section-nav />

    {{-- Quiet editorial canvas --}}
    <div class="bg-[#f7f5f0]">

    <section class="bg-white/55 py-16 md:py-20">
        <div class="shell">
            <div class="grid gap-14 lg:grid-cols-12 lg:gap-16">

                {{-- Sidebar --}}
                <aside class="lg:col-span-4">
                    <div class="space-y-6 lg:sticky lg:top-28">
                        <x-page-toc :blocks="$programme['blocks']" />

                        <div class="rounded-2xl border border-[#e3ddd3] bg-white p-6 shadow-[0_14px_34px_-24px_rgba(60,40,25,0.22)]">
                            <p class="eyebrow text-copper-deep">{{ __('Programme area') }}</p>
                            <a href="{{ zim_url('programmes.sector', ['sector' => $sector['slug']]) }}"
                               class="focus-ring group mt-3 flex items-center justify-between gap-3">
                                <span class="font-serif text-[15.5px] font-semibold text-navy group-hover:text-unesco">{{ $sector['name'] }}</span>
                                <x-ico :name="$sector['icon']" class="h-4 w-4 shrink-0 text-gold" />
                            </a>
                            <p class="mt-3 text-[13.5px] leading-relaxed text-slate-ink/70">{{ $sector['card'] }}</p>
                        </div>

                        @if (! empty($programme['facts']))
                            <div class="overflow-hidden rounded-2xl border border-[#d9e5ea] bg-white shadow-[0_14px_34px_-24px_rgba(7,46,66,0.24)]">
                                <div class="flex items-center justify-between bg-[#e8f5fa] px-5 py-4">
                                    <div>
                                        <p class="eyebrow text-unesco-deep">{{ __('Programme at a glance') }}</p>
                                        <h2 class="mt-1 font-serif text-[1.05rem] font-semibold text-navy">{{ __('Key facts') }}</h2>
                                    </div>
                                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-unesco-deep ring-1 ring-[#c7dfea]">
                                        <x-ico name="document" class="h-4 w-4" />
                                    </span>
                                </div>
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left">
                                        <caption class="sr-only">{{ (__('Key facts about') . ' ') }}{{ $programme['name'] }}</caption>
                                        <tbody class="divide-y divide-[#e8e3dc]">
                                            @foreach ($programme['facts'] as $fact)
                                                <tr class="transition-colors hover:bg-[#faf8f4]">
                                                    <th scope="row" class="w-[56%] px-5 py-3.5 text-[12px] leading-snug font-medium text-[#62584f]">{{ $fact['label'] }}</th>
                                                    <td class="px-5 py-3.5 text-right font-serif text-[1.1rem] font-semibold text-navy">{{ $fact['value'] }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif

                        @if (! empty($programme['related']))
                            <div class="rounded-2xl border border-[#e3ddd3] bg-white p-6">
                                <p class="eyebrow text-copper-deep">{{ $programme['related_heading'] ?? __('Related') }}</p>
                                <ul class="mt-4 space-y-2.5">
                                    @foreach ($programme['related'] as $link)
                                        <li>
                                            <a href="{{ zim_href($link['route']) }}"
                                               class="focus-ring group flex items-center justify-between gap-3 text-[14px] font-medium text-slate-ink transition-colors hover:text-unesco-deep">
                                                {{ __($link['label']) }}
                                                <x-ico name="arrow-right" class="h-4 w-4 shrink-0 text-gold transition-transform group-hover:translate-x-1" />
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="rounded-2xl border border-[#c7dfea] bg-[#e8f5fa] p-6">
                            <p class="eyebrow text-unesco-deep">{{ __('Engage') }}</p>
                            <p class="mt-3 text-[14px] leading-relaxed text-slate-ink/85">
                                {{ __('Institutions and individuals interested in this programme can contact the Commission.') }}
                            </p>
                            <a href="{{ zim_url('contact') }}"
                               class="focus-ring mt-4 inline-flex items-center gap-2 text-[13.5px] font-semibold text-unesco-deep hover:text-unesco">
                                {{ __('Contact the Secretariat') }}
                                <x-ico name="arrow-right" class="h-4 w-4" />
                            </a>
                        </div>
                    </div>
                </aside>

                {{-- Main content --}}
                <div class="lg:col-span-8">
                    <div class="rounded-2xl border border-[#e3ddd3] bg-white p-6 shadow-[0_14px_40px_-28px_rgba(60,40,25,0.2)] sm:p-9 lg:p-11">
                        <x-content-blocks :blocks="$programme['blocks']" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Related programmes --}}
    @if (! empty($related))
        <section class="border-y border-[#e3ddd3] bg-white/45 py-16 md:py-20">
            <div class="shell">
                <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                    <x-section-heading
                        :eyebrow="__('Continue exploring')"
                        title="More in {{ $sector['name'] }}" />
                    <a href="{{ zim_url('programmes.sector', ['sector' => $sector['slug']]) }}"
                       class="focus-ring link-quiet hidden shrink-0 items-center gap-2 pb-2 text-[14.5px] md:inline-flex">
                        {{ __('All') }} {{ $sector['name'] }} programmes
                        <x-ico name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>

                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $item)
                        <x-card
                            :href="zim_url('programmes.programme', ['sector' => $sector['slug'], 'programme' => $item['slug']])"
                            :title="$item['name']"
                            :eyebrow="$item['kind'] ?? null"
                            :description="$item['summary']"
                            :image="$sector['image']"
                            cta="Read more" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Related news --}}
    @if ($relatedArticles->isNotEmpty())
        <section class="bg-white/55 py-16 md:py-20">
            <div class="shell">
                <x-section-heading :eyebrow="__('News Centre')" :title="__('Related news')" />
                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($relatedArticles as $article)
                        <x-card
                            :href="zim_url('news.show', ['slug' => $article->slug])"
                            :title="$article->title"
                            :description="\Illuminate\Support\Str::limit(strip_tags((string) $article->excerpt), 140)"
                            :eyebrow="ucfirst(__(str_replace('_', ' ', $article->category)))"
                            :meta="[$article->published_at?->locale(app()->getLocale())->translatedFormat('j F Y') ?? $article->created_at->locale(app()->getLocale())->translatedFormat('j F Y')]"
                            cta="Read the article" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    </div>

@endsection