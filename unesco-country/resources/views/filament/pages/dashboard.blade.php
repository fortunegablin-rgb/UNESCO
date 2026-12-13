<x-filament-panels::page>
    <div class="desk-overview">{{ $this->content }}</div>
    @foreach ($this->modules() as $group => $modules)
        <section class="desk-section"><div class="desk-section-heading"><h2>{{ $group }}</h2><span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span></div>
            <div class="desk-modules">
                @foreach ($modules as [$title, $description, $icon, $url])
                    <a href="{{ $url }}" class="desk-module"><x-filament::icon :icon="$icon" class="desk-module-icon" /><div><h3>{{ $title }}</h3><p>{{ $description }}</p></div><span class="desk-module-arrow" aria-hidden="true">↗</span></a>
                @endforeach
            </div>
        </section>
    @endforeach
    <section class="desk-inbox"><div><h2>Enquiry inbox</h2><p>Read contact-form submissions and keep track of follow-up.</p></div><a href="{{ \App\Filament\Resources\ContactMessageResource::getUrl() }}">Open inbox <span aria-hidden="true">→</span></a></section>
    @livewire(\App\Filament\Widgets\RecentContent::class)
</x-filament-panels::page>
