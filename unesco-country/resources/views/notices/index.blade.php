@extends('layouts.app')

@section('title', __('Notices — ZIMNATCOM for UNESCO'))
@section('meta_description', __('Official notices, calls and public announcements issued by the Zimbabwe National Commission for UNESCO.'))

@section('content')

    <x-page-hero
        :eyebrow="__('Public information')"
        :title="__('Notices')"
        :lead="$notices['lead'] ?? ''"
        :breadcrumbs="[['label' => __('Notices')]]" />

    <x-section-nav />

    <section class="bg-white py-16 md:py-20">
        <div class="shell">
            <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">

                <div class="lg:col-span-4">
                    <x-section-heading :eyebrow="__('Notice board')" :title="__('Official notices')" />
                    <p class="mt-5 text-[14.5px] leading-relaxed text-slate-ink/80">
                        {{ __('Announcements are listed newest first. For enquiries about a notice, please use the') }}
                        <a href="{{ zim_url('contact') }}" class="link-quiet">official contact channels</a>.
                    </p>
                </div>

                <div class="lg:col-span-8">
                    @php $items = collect($notices['items'] ?? [])->values(); @endphp

                    @if ($items->isEmpty())
                        <div class="rounded-xl border border-stone-deep bg-stone p-8">
                            <p class="font-serif text-[1.05rem] text-navy">{{ $notices['empty'] ?? __('There are no notices at present.') }}</p>
                        </div>
                    @else
                        <ul class="grid gap-4">
                            @foreach ($items as $notice)
                                <li id="{{ \App\Support\WebsiteCms::noticeAnchor($notice) }}" class="scroll-mt-28 rounded-xl border border-stone-deep bg-white p-6 shadow-xs">
                                    <div class="flex flex-wrap items-center gap-3">
                                        @if (! empty($notice['date']))<time datetime="{{ $notice['date'] }}"
                                              class="text-[12px] font-semibold tracking-wide text-unesco-deep uppercase">
                                            {{ \Illuminate\Support\Carbon::parse($notice['date'])->locale(app()->getLocale())->translatedFormat('j F Y') }}
                                        </time>@endif
                                        @if (! empty($notice['draft']))
                                            <span class="ui-badge ui-badge-gold">{{ __('Draft') }}</span>
                                        @endif
                                    </div>

                                    <h2 class="mt-2 font-serif text-[1.15rem] font-semibold leading-snug text-navy">
                                        @if (! empty($notice['url']))<a href="{{ $notice['url'] }}" class="hover:underline">{{ $notice['title'] }}</a>@else{{ $notice['title'] }}@endif
                                    </h2>

                                    @if (! empty($notice['body']))
                                        <p class="mt-2 text-[14.5px] leading-relaxed text-slate-ink/85">{{ $notice['body'] }}</p>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </section>

@endsection
