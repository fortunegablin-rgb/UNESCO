@props(['links' => null, 'label' => __('Section navigation')])

@php
    /**
     * Animated section navigation.
     *
     * A horizontally scrollable pill track listing the siblings of the current
     * section. The most specific matching href wins, so a programme detail page
     * highlights its sector rather than the section root.
     */
    $links = array_values(array_filter($links ?? \App\Support\Site::sectionNav()));
    $url = request()->url();

    $activeHref = null;
    foreach ($links as $link) {
        if (! empty($link['href']) && str_starts_with($url, $link['href'])
            && ($activeHref === null || strlen($link['href']) > strlen($activeHref))) {
            $activeHref = $link['href'];
        }
    }
@endphp

@if (count($links) > 1)
    <div class="border-b border-border bg-background">
        <div class="shell">
            <nav class="no-scrollbar flex gap-1 overflow-x-auto py-2.5" aria-label="{{ $label }}">
                @foreach ($links as $link)
                    @php $active = $link['href'] === $activeHref; @endphp
                    <a href="{{ $link['href'] }}"
                       @if ($active) aria-current="page" @endif
                       class="focus-ring shrink-0 rounded-full px-3.5 py-1.5 text-[13px] font-medium transition-all duration-200 {{ $active ? 'bg-sky text-primary ring-1 ring-primary/20' : 'text-muted-foreground hover:bg-accent hover:text-foreground' }}">
                        {{ __($link['label']) }}
                    </a>
                @endforeach
            </nav>
        </div>
    </div>
@endif
