<x-filament-panels::page>
    <div class="editor-context">
        <div class="editor-selectors">
            @if (method_exists($this, 'pageOptions'))
                <label>Page<select wire:model.live="selection">@foreach ($this->pageOptions() as $group => $pages)<optgroup label="{{ $group }}">@foreach ($pages as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach</optgroup>@endforeach</select></label>
            @endif
            <label>Language<select wire:model.live="locale"><option value="en">English</option><option value="fr">Français</option></select></label>
            <span class="editor-switch-hint">Save before switching.</span>
        </div>
        <a href="{{ $this->previewUrl() }}" target="_blank" rel="noopener" class="editor-preview">View on website <span aria-hidden="true">↗</span></a>
    </div>
    <form wire:submit="save" class="cms-editor-form">
        {{ $this->form }}
        <div class="editor-savebar">
            <div><span wire:dirty class="editor-dirty">Unsaved changes</span>@if ($savedAt)<span wire:dirty.remove class="editor-saved">Saved at {{ $savedAt }}</span>@endif<span class="editor-live-note">Changes appear on the website after saving.</span></div>
            <x-filament::button type="submit" wire:loading.attr="disabled" wire:target="save">Save changes</x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
