<x-filament-panels::page>
    <div class="library-toolbar">
        <label class="library-search">Find a picture<input type="search" wire:model.live.debounce.300ms="search" placeholder="Search by name, e.g. leadership, heritage, logo…"></label>
        <form wire:submit="upload" class="library-upload"><label>Upload an image<input type="file" wire:model="newImage" accept="image/jpeg,image/png,image/webp,image/gif"></label><x-filament::button type="submit" wire:loading.attr="disabled">Upload</x-filament::button>@error('newImage')<span role="alert">{{ $message }}</span>@enderror</form>
    </div>
    <p class="library-count">{{ count($this->images()) }} pictures · Replacements apply across the website. Original files are kept.</p>
    <div class="library-grid">
        @forelse ($this->images() as $image)
            <article class="library-item" wire:key="image-{{ $image['key'] }}">
                <a class="library-preview" href="{{ $image['preview'] }}" target="_blank" rel="noopener"><img src="{{ $image['preview'] }}" alt="{{ $image['label'] }}" loading="lazy"></a>
                <div class="library-details"><span class="library-group">{{ $image['group'] }}</span><h2>{{ $image['label'] }}</h2>
                    @if ($image['replaced'])<p class="library-replaced">Replacement in use</p>@endif
                    <label class="library-file">Choose replacement<input type="file" wire:model="uploads.{{ $image['key'] }}" accept="image/jpeg,image/png,image/webp,image/gif"></label>
                    @error('uploads.'.$image['key'])<p role="alert" class="library-error">{{ $message }}</p>@enderror
                    <div class="library-actions">
                        @if (isset($uploads[$image['key']]))<button type="button" wire:click="replace(@js($image['path']))" wire:loading.attr="disabled" class="library-replace">Replace picture</button>@endif
                        @if ($image['replaced'])<button type="button" wire:click="restore(@js($image['path']))" wire:loading.attr="disabled">Restore original</button>@endif
                    </div>
                </div>
            </article>
        @empty
            <div class="library-empty">No pictures match this search.</div>
        @endforelse
    </div>
</x-filament-panels::page>
