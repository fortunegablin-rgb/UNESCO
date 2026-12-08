<x-filament-widgets::widget>
    <x-filament::section heading="Create something new" description="Choose a content type to get started.">
        <div class="admin-shortcuts">
            @foreach ([
                [\App\Filament\Resources\ArticleResource::class, 'New article', 'News, stories and press releases', 'heroicon-o-newspaper'],
                [\App\Filament\Resources\EventResource::class, 'New event', 'Workshops, meetings and conferences', 'heroicon-o-calendar-days'],
                [\App\Filament\Resources\PublicationResource::class, 'New publication', 'Reports, documents and resources', 'heroicon-o-book-open'],
                [\App\Filament\Resources\ProgrammeResource::class, 'New programme', 'Initiatives and areas of work', 'heroicon-o-academic-cap'],
            ] as [$resource, $label, $description, $icon])
                <a class="admin-shortcut" href="{{ $resource::getUrl('create') }}">
                    <span class="admin-shortcut-icon"><x-filament::icon :icon="$icon" class="h-6 w-6" /></span>
                    <span><strong>{{ $label }}</strong><small>{{ $description }}</small></span>
                    <x-filament::icon icon="heroicon-m-arrow-up-right" class="admin-shortcut-arrow h-4 w-4" />
                </a>
            @endforeach
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
