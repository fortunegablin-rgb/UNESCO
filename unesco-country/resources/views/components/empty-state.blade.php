@props([
    'title' => 'Nothing published yet',
    'body' => null,
    'icon' => 'document',
    'tone' => 'light',
])

<div {{ $attributes->merge(['class' => 'rounded-xl border border-dashed px-8 py-14 text-center ' . ($tone === 'dark' ? 'border-white/20 bg-white/5' : 'border-stone-deep bg-stone/60')]) }}>
    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full {{ $tone === 'dark' ? 'bg-white/10 text-gold-soft' : 'bg-white text-unesco-deep ring-1 ring-stone-deep' }}">
        <x-ico :name="$icon" class="h-5 w-5" />
    </span>

    <p class="mt-5 font-serif text-lg font-semibold {{ $tone === 'dark' ? 'text-white' : 'text-navy' }}">{{ __($title) }}</p>

    @if ($body)
        <p class="mx-auto mt-2.5 max-w-xl text-[14.5px] leading-relaxed {{ $tone === 'dark' ? 'text-white/65' : 'text-slate-ink/75' }}">
            {{ $body }}
        </p>
    @endif

    {{ $slot }}
</div>
