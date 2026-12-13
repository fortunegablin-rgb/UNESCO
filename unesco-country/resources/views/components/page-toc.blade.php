@props(['blocks' => [], 'title' => __('On this page')])

@php
    $headings = collect($blocks)
        ->filter(fn ($block) => ! empty($block['heading']) && empty($block['callout']))
        ->map(fn ($block) => [
            'label' => $block['heading'],
            'anchor' => \Illuminate\Support\Str::slug($block['heading']),
        ])
        ->values();
@endphp

@if ($headings->count() > 1)
    <nav aria-label="{{ $title }}" {{ $attributes }}>
        <p class="eyebrow text-slate-ink/50">{{ $title }}</p>
        <span class="mt-3 mb-4 block h-px w-8 bg-gold" aria-hidden="true"></span>
        <ul class="space-y-2.5 border-l border-stone-deep">
            @foreach ($headings as $heading)
                <li>
                    <a href="#{{ $heading['anchor'] }}"
                       class="focus-ring -ml-px block border-l-2 border-transparent pl-4 text-[13.5px] leading-snug text-slate-ink/75 transition-colors hover:border-gold hover:font-medium hover:text-unesco-deep">
                        {{ $heading['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>
@endif
