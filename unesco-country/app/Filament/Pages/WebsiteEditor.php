<?php

namespace App\Filament\Pages;

use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Livewire\Attributes\Url;

abstract class WebsiteEditor extends Page
{
    protected static bool $isDiscovered = false;

    protected string $view = 'filament.pages.website-editor';

    #[Url]
    public string $locale = 'en';

    public array $data = [];

    public ?string $savedAt = null;

    public function mount(): void
    {
        $this->reloadEditor();
    }

    public function updatedLocale(): void
    {
        $this->reloadEditor();
    }

    protected function reloadEditor(): void
    {
        abort_unless(in_array($this->locale, ['en', 'fr'], true), 422);
        $this->resetValidation();
        $this->form->fill($this->editorData());
        $this->savedAt = null;
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components($this->editorFields())->statePath('data');
    }

    public function saveHint(): string
    {
        return 'Changes appear on the website after saving.';
    }

    public function save(): void
    {
        abort_unless(in_array($this->locale, ['en', 'fr'], true), 422);
        $this->saveEditor($this->form->getState());
        $this->reloadEditor();
        $this->savedAt = now()->format('H:i');
        Notification::make()->title('Changes saved')->body('The website has been updated.')->success()->send();
    }

    abstract protected function editorData(): array;

    abstract protected function editorFields(): array;

    abstract protected function saveEditor(array $data): void;

    abstract public function previewUrl(): string;
}
