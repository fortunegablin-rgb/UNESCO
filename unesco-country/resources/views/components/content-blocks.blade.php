@props(['blocks' => [], 'tone' => 'light'])

@php
    $headingColor = $tone === 'dark' ? 'text-white' : 'text-navy';
    $bodyColor = $tone === 'dark' ? 'text-white/75' : 'text-slate-ink';
@endphp

<div {{ $attributes->merge(['class' => 'space-y-12']) }}>
    @foreach ($blocks as $block)
        @php
            $type = $block['type'] ?? 'text';
            $heading = $block['heading'] ?? null;
            $anchor = $heading ? \Illuminate\Support\Str::slug($heading) : null;
        @endphp

        @if ($type === 'rich_text')
            <section class="prose-gov">{!! \Filament\Forms\Components\RichEditor\RichContentRenderer::make($block['html'] ?? '')->toHtml() !!}</section>
        @elseif ($type === 'text' && ! empty($block['body']))
            @if (! empty($block['callout']))
                <aside class="relative rounded-lg border-l-4 border-gold bg-gold-tint px-6 py-6 md:px-8" role="note">
                    @if ($heading)
                        <h3 class="font-serif text-lg font-semibold text-navy">{{ $heading }}</h3>
                    @endif
                    <div class="prose-gov mt-3 text-[15.5px]">
                        @foreach ($block['body'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </aside>
            @else
                <section @if ($anchor) id="{{ $anchor }}" @endif class="scroll-mt-28">
                    @if ($heading)
                        <h2 class="display flex items-baseline gap-3 text-[1.4rem] md:text-[1.6rem] {{ $headingColor }}">
                            <span class="hidden h-px w-6 shrink-0 bg-gold sm:block" aria-hidden="true"></span>
                            {{ $heading }}
                        </h2>
                    @endif

                    <div class="prose-gov mt-5 {{ $bodyColor }}">
                        @foreach ($block['body'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </section>
            @endif

        @elseif ($type === 'list' && ! empty($block['items']))
            <section @if ($anchor) id="{{ $anchor }}" @endif class="scroll-mt-28">
                @if ($heading)
                    <h2 class="display flex items-baseline gap-3 text-[1.4rem] md:text-[1.6rem] {{ $headingColor }}">
                        <span class="hidden h-px w-6 shrink-0 bg-gold sm:block" aria-hidden="true"></span>
                        {{ $heading }}
                    </h2>
                @endif

                @if (! empty($block['lead']))
                    <p class="mt-4 text-[15.5px] {{ $tone === 'dark' ? 'text-white/70' : 'text-slate-ink/85' }}">{{ $block['lead'] }}</p>
                @endif

                @php $twoColumn = count($block['items']) > 6; @endphp

                <ul class="mt-6 grid gap-x-10 gap-y-0 {{ $twoColumn ? 'sm:grid-cols-2' : '' }}">
                    @foreach ($block['items'] as $item)
                        <li class="flex items-start gap-3 border-b py-3 text-[15px] last:border-b-0 {{ $tone === 'dark' ? 'border-white/10 text-white/80' : 'border-stone-deep text-slate-ink' }}">
                            <span class="mt-[7px] h-1.5 w-1.5 shrink-0 rounded-full bg-gold" aria-hidden="true"></span>
                            <span class="pretty">{{ is_array($item) ? implode(' — ', array_filter($item)) : $item }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>

        @elseif ($type === 'image' && ! empty($block['src']))
            <figure @if ($anchor) id="{{ $anchor }}" @endif class="scroll-mt-28 overflow-hidden rounded-2xl border border-[#e3ddd3] bg-[#f3f1ec] shadow-[0_18px_42px_-26px_rgba(60,40,25,0.3)]">
                <img src="{{ \App\Support\Site::image($block['src']) }}"
                     alt="{{ $block['alt'] ?? $block['caption'] ?? '' }}"
                     class="max-h-[34rem] w-full object-cover"
                     loading="lazy" decoding="async">
                @if (! empty($block['caption']))
                    <figcaption class="border-t border-[#e3ddd3] px-5 py-3 text-[12px] leading-relaxed text-[#62584f]">
                        {{ $block['caption'] }}
                    </figcaption>
                @endif
            </figure>

        @elseif ($type === 'table' && ! empty($block['rows']))
            <section @if ($anchor) id="{{ $anchor }}" @endif class="scroll-mt-28">
                @if ($heading)
                    <h2 class="display text-[1.4rem] md:text-[1.6rem] {{ $headingColor }}">{{ $heading }}</h2>
                @endif
                @if (! empty($block['lead']))
                    <p class="mt-3 text-[15px] leading-relaxed text-slate-ink/80">{{ $block['lead'] }}</p>
                @endif
                <div class="mt-5 overflow-x-auto rounded-xl border border-[#e3ddd3]">
                    <table class="w-full border-collapse text-left">
                        @if (! empty($block['columns']))
                            <thead class="bg-[#e8f5fa] text-unesco-ink">
                                <tr>
                                    @foreach ($block['columns'] as $column)
                                        <th scope="col" class="px-4 py-3 text-[11px] font-bold tracking-[0.12em] uppercase sm:px-5">{{ $column }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                        @endif
                        <tbody class="divide-y divide-[#e8e3dc] bg-white">
                            @foreach ($block['rows'] as $row)
                                <tr class="odd:bg-white even:bg-[#faf8f4]">
                                    @foreach ($row as $cell)
                                        <td class="px-4 py-3.5 text-[14px] leading-relaxed text-slate-ink sm:px-5">{{ $cell }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

        @elseif ($type === 'facts' && ! empty($block['items']))
            <section @if ($anchor) id="{{ $anchor }}" @endif class="scroll-mt-28">
                @if ($heading)
                    <h2 class="display text-[1.4rem] {{ $headingColor }}">{{ $heading }}</h2>
                @endif
                <dl class="mt-5 divide-y divide-stone-deep border-y border-stone-deep">
                    @foreach ($block['items'] as $item)
                        <div class="flex flex-col gap-1 py-3.5 sm:flex-row sm:gap-8">
                            <dt class="eyebrow shrink-0 text-slate-ink/55 sm:w-52 sm:pt-1">{{ __($item['label']) }}</dt>
                            <dd class="text-[15.5px] font-medium text-navy">{{ $item['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </section>
        @endif
    @endforeach
</div>
