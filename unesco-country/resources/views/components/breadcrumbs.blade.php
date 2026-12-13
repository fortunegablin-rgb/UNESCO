@props(['items' => [], 'tone' => 'light'])

@if (! empty($items))
    @php
        $base = $tone === 'dark' ? 'text-white/60' : 'text-slate-ink/60';
        $hover = $tone === 'dark' ? 'hover:text-white' : 'hover:text-unesco-deep';
        $current = $tone === 'dark' ? 'text-white/90' : 'text-navy';
    @endphp

    <nav aria-label="{{ __('Breadcrumb') }}" {{ $attributes }}>
        <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[12.5px] {{ $base }}">
            <li class="flex items-center gap-2">
                <a href="{{ route('home', ['language' => app()->getLocale()]) }}" class="focus-ring transition-colors {{ $hover }}">{{ __('Home') }}</a>
            </li>

            @foreach ($items as $item)
                <li class="flex items-center gap-2">
                    <svg class="h-3 w-3 shrink-0 opacity-50" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>

                    @if (! empty($item['href']) && ! $loop->last)
                        <a href="{{ $item['href'] }}" class="focus-ring transition-colors {{ $hover }}">{{ __($item['label']) }}</a>
                    @else
                        <span class="font-medium {{ $current }}" @if ($loop->last) aria-current="page" @endif>{{ __($item['label']) }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
