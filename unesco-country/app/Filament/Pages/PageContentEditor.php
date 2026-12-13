<?php

namespace App\Filament\Pages;

use App\Support\Site;
use App\Support\WebsiteCms;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Livewire\Attributes\Url;

class PageContentEditor extends WebsiteEditor
{
    protected static bool $isDiscovered = true;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static string|\UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 0;

    protected static ?string $navigationLabel = 'Pages & content';

    protected static ?string $title = 'Pages & content';

    protected ?string $subheading = 'Edit the text on your existing pages, including programme areas, heritage sites, contact details and the footer.';

    #[Url]
    public string $selection = 'about';

    public function updatedSelection(): void
    {
        $this->reloadEditor();
    }

    public function pageOptions(): array
    {
        $options = [];
        foreach (WebsiteCms::pages($this->locale) as $key => $page) {
            $options[$page['group']][$key] = $page['label'];
        }

        return $options;
    }

    protected function definitions(): array
    {
        $page = WebsiteCms::pages($this->locale)[$this->selection] ?? null;
        abort_unless($page, 404);
        $target = data_get(Site::content($this->locale), $page['path'], []);
        $target = array_diff_key($target, array_flip($page['except'] ?? []));

        return WebsiteCms::fields($target, $page['path']);
    }

    protected function editorData(): array
    {
        return ['values' => collect($this->definitions())->mapWithKeys(fn ($field) => [$field['id'] => $field['value']])->all()];
    }

    protected function editorFields(): array
    {
        $sections = [];
        foreach (collect($this->definitions())->groupBy('group') as $group => $fields) {
            $components = [];
            foreach ($fields as $field) {
                $input = $field['type'] === 'email' ? TextInput::make('values.'.$field['id'])->email() : Textarea::make('values.'.$field['id'])->rows($field['type'] === 'list' ? 5 : (mb_strlen($field['value']) > 160 ? 3 : 1))->autosize();
                $input->label($field['label'])->maxLength(20000);
                if ($field['type'] === 'list') {
                    $input->helperText('Separate paragraphs or list items with a blank line.');
                }
                $components[] = $input;
            }
            $sections[] = Section::make($group)->schema($components)->collapsible();
        }

        return $sections;
    }

    protected function saveEditor(array $data): void
    {
        $overrides = Site::contentOverrides($this->locale);
        foreach ($this->definitions() as $field) {
            $value = trim((string) ($data['values'][$field['id']] ?? ''));
            if ($field['type'] === 'list') {
                $value = array_values(array_filter(array_map('trim', preg_split('/\R\s*\R/', $value) ?: [])));
            }
            data_set($overrides, $field['path'], $value);
        }
        Site::saveContentOverrides($overrides, $this->locale);
    }

    public function previewUrl(): string
    {
        return url(WebsiteCms::pages($this->locale)[$this->selection]['url'] ?? '/'.$this->locale);
    }
}
