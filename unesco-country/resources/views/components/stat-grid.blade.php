@props(['stats' => [], 'tone' => 'light', 'columns' => null])

@php
    $count = count($stats);
    $grid = $columns ?? match (true) {
        $count <= 2 => 'sm:grid-cols-2',
        $count === 3 => 'sm:grid-cols-3',
        $count === 4 => 'sm:grid-cols-2 lg:grid-cols-4',
        default => 'sm:grid-cols-2 lg:grid-cols-5',
    };
@endphp

@if ($count)
    <dl {{ $attributes->merge(['class' => 'grid grid-cols-1 gap-px overflow-hidden rounded-xl border ' . $grid . ' ' . ($tone === 'dark' ? 'border-white/15 bg-white/15' : 'border-stone-deep bg-stone-deep')]) }}>
        @foreach ($stats as $stat)
            <div class="flex flex-col px-6 py-7 {{ $tone === 'dark' ? 'bg-navy' : 'bg-white' }}">
                <dd class="display text-[2.5rem] leading-none {{ $tone === 'dark' ? 'text-white' : 'text-navy' }}">
                    {{ $stat['value'] }}
                </dd>
                <dt class="mt-3 text-[13.5px] leading-snug font-semibold {{ $tone === 'dark' ? 'text-gold-soft' : 'text-unesco-deep' }}">
                    {{ $stat['label'] }}
                </dt>
                @if (! empty($stat['detail']))
                    <p class="mt-1.5 text-[12.5px] leading-relaxed {{ $tone === 'dark' ? 'text-white/60' : 'text-slate-ink/65' }}">
                        {{ $stat['detail'] }}
                    </p>
                @endif
            </div>
        @endforeach
    </dl>
@endif
