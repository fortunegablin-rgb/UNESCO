@props([
    'items' => [],
    'variant' => 'default',
    'defaultTab' => 0,
])

@php
    /**
     * Tabs — shadcn/ui anatomy (`Tabs`, `TabsList`, `TabsTrigger`, `TabsContent`)
     * implemented with Alpine instead of Radix.
     *
     * Variants: default (muted pill track) · line (underline track)
     * $items: [['label' => string, 'body' => array<string>|null, 'content' => string|null, 'badge' => string|null], …]
     */
    $track = $variant === 'line'
        ? 'gap-1 bg-transparent'
        : 'gap-1 rounded-lg bg-muted p-[3px]';
@endphp

<div
    x-data="{ tab: {{ (int) $defaultTab }} }"
    {{ $attributes->merge(['class' => 'w-full']) }}>

    <div
        role="tablist"
        aria-orientation="horizontal"
        class="no-scrollbar mb-8 flex w-full items-center overflow-x-auto {{ $track }}">
        @foreach ($items as $i => $item)
            <button
                type="button"
                role="tab"
                id="tab-{{ $i }}"
                aria-controls="tabpanel-{{ $i }}"
                @click="tab = {{ $i }}"
                @keydown.arrow-right.prevent="tab = (tab + 1) % {{ count($items) }}; $nextTick(() => $el.parentElement.children[tab].focus())"
                @keydown.arrow-left.prevent="tab = (tab - 1 + {{ count($items) }}) % {{ count($items) }}; $nextTick(() => $el.parentElement.children[tab].focus())"
                :aria-selected="tab === {{ $i }} ? 'true' : 'false'"
                :tabindex="tab === {{ $i }} ? 0 : -1"
                class="focus-ring inline-flex flex-1 items-center justify-center gap-1.5 rounded-md border border-transparent px-3 py-2 text-sm font-medium whitespace-nowrap transition-all
                       {{ $variant === 'line'
                            ? 'border-b-2 border-b-transparent data-[active]:border-b-gold'
                            : '' }}"
                :class="tab === {{ $i }}
                    ? 'bg-background text-foreground shadow-xs {{ $variant === 'line' ? 'border-b-gold' : '' }}'
                    : 'text-muted-foreground hover:text-foreground'">
                {{ __($item['label']) }}
                @if (! empty($item['badge']))
                    <x-badge variant="secondary">{{ $item['badge'] }}</x-badge>
                @endif
            </button>
        @endforeach
    </div>

    @foreach ($items as $i => $item)
        <div
            role="tabpanel"
            id="tabpanel-{{ $i }}"
            aria-labelledby="tab-{{ $i }}"
            x-show="tab === {{ $i }}"
            x-cloak
            tabindex="0"
            class="focus-ring outline-none">
            @if (! empty($item['body']))
                <div class="prose-gov">
                    @foreach ($item['body'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            @elseif (! empty($item['content']))
                {!! $item['content'] !!}
            @endif
        </div>
    @endforeach
</div>
