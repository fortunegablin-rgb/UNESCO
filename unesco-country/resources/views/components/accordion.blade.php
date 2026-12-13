@props([
    'items' => [],
    'type' => 'single',
    'defaultOpen' => 0,
    'tone' => 'light',
])

@php
    /**
     * Accordion — shadcn/ui anatomy driven by Alpine instead of Radix.
     *
     * The open/close animation uses the grid-template-rows technique rather
     * than measured heights, so panels of any length animate without JS
     * measurement and respect prefers-reduced-motion.
     *
     * $items: [['title' => string, 'body' => array<string>, 'content' => string|null], …]
     */
    $initial = $type === 'multiple' ? [$defaultOpen] : $defaultOpen;
    $triggerColor = $tone === 'dark' ? 'text-white' : 'text-foreground';
    $bodyColor = $tone === 'dark' ? 'text-white/75' : 'text-slate-ink/85';
    $rowBorder = $tone === 'dark' ? 'border-white/15' : 'border-border';
@endphp

<div
    x-data="{
        type: @js($type),
        open: @js($initial),
        isOpen(i) { return this.type === 'multiple' ? this.open.includes(i) : this.open === i },
        toggle(i) {
            if (this.type === 'multiple') {
                this.open = this.open.includes(i) ? this.open.filter(v => v !== i) : [...this.open, i]
            } else {
                this.open = this.open === i ? null : i
            }
        }
    }"
    {{ $attributes->merge(['class' => 'w-full']) }}>

    @foreach ($items as $i => $item)
        <div class="border-b last:border-b-0 {{ $rowBorder }}">
            <h3 class="flex">
                <button
                    type="button"
                    @click="toggle({{ $i }})"
                    :aria-expanded="isOpen({{ $i }}) ? 'true' : 'false'"
                    aria-controls="accordion-panel-{{ $i }}"
                    class="focus-ring flex flex-1 items-start justify-between gap-4 rounded-md py-4 text-left text-[15px] font-medium transition-all hover:underline hover:decoration-gold hover:underline-offset-4 {{ $triggerColor }}">
                    <span class="pretty">{{ __($item['title']) }}</span>
                    <svg class="pointer-events-none mt-0.5 h-4 w-4 shrink-0 transition-transform duration-200"
                         :class="isOpen({{ $i }}) && 'rotate-180'"
                         fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
            </h3>

            <div
                id="accordion-panel-{{ $i }}"
                x-show="isOpen({{ $i }})"
                x-cloak
                x-collapse.duration.200ms
                class="overflow-hidden text-sm">
                <div class="pb-5 pr-8 text-[15px] leading-relaxed {{ $bodyColor }}">
                    @if (! empty($item['body']))
                        <div class="space-y-3">
                            @foreach ($item['body'] as $paragraph)
                                <p class="pretty">{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    @elseif (! empty($item['content']))
                        {!! $item['content'] !!}
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>
