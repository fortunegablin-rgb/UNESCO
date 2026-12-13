<?php

namespace App\Filament\Pages;

use App\Support\Site;
use App\Support\WebsiteCms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;

class GalleryEditor extends WebsiteEditor
{
    protected static bool $isDiscovered = true;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-squares-2x2';

    protected static string|\UnitEnum|null $navigationGroup = 'Media';

    protected static ?int $navigationSort = 1;

    protected static ?string $title = 'Gallery';

    protected ?string $subheading = 'Arrange the photographs and videos shown in the media centre.';

    protected function editorData(): array
    {
        $media = Site::content($this->locale)['media'];
        $items = [];
        foreach (['image' => 'gallery_photos', 'video' => 'gallery_videos'] as $type => $key) {
            foreach ($media[$key] ?? [] as $item) {
                $items[] = array_merge($item, ['type' => $type, 'published' => ! ($item['draft'] ?? false), 'src' => str_starts_with($item['src'] ?? '', 'https://') ? null : ($item['src'] ?? null), 'external_url' => str_starts_with($item['src'] ?? '', 'https://') ? $item['src'] : null]);
            }
        }

        return ['items' => $items];
    }

    protected function editorFields(): array
    {
        return [Section::make('Gallery items')->description('Upload media or choose an existing file. Drag items to reorder them.')->schema([
            Repeater::make('items')->label('Photos & videos')->schema([
                TextInput::make('title')->required()->maxLength(180), Select::make('type')->options(['image' => 'Photograph', 'video' => 'Video'])->required()->default('image')->live(),
                Select::make('src')->label('Existing media')->options(fn ($get) => WebsiteCms::mediaOptions($get('type') ?? 'image'))->searchable()->required(fn ($get) => ! $get('upload') && ! $get('external_url')),
                FileUpload::make('upload')->label('Upload a new file')->disk('public')->directory('site/gallery')->visibility('public')->maxSize(fn ($get) => $get('type') === 'video' ? 51200 : 15360)->acceptedFileTypes(fn ($get) => $get('type') === 'video' ? ['video/mp4', 'video/webm'] : ['image/jpeg', 'image/png', 'image/webp', 'image/gif']),
                TextInput::make('external_url')->label('YouTube link (optional)')->url()->rules(['nullable', 'regex:~^https://(?:www\.)?(?:youtube\.com/|youtu\.be/)~i'])->visible(fn ($get) => $get('type') === 'video')->columnSpanFull(),
                Textarea::make('caption')->label('Caption')->maxLength(2000)->columnSpanFull(),
                TextInput::make('alt')->label('Picture description for screen readers')->maxLength(500)->visible(fn ($get) => $get('type') !== 'video'),
                Toggle::make('published')->label('Visible in gallery')->default(true),
            ])->columns(2)->collapsible()->itemLabel(fn ($state) => $state['title'] ?? 'New gallery item')->defaultItems(0)->addActionLabel('Add photo or video'),
        ])];
    }

    protected function saveEditor(array $data): void
    {
        $overrides = Site::contentOverrides($this->locale);
        $overrides['media']['gallery_photos'] = [];
        $overrides['media']['gallery_videos'] = [];
        foreach ($data['items'] ?? [] as $item) {
            if (! empty($item['upload'])) {
                $item['src'] = 'storage/'.$item['upload'];
            }
            if (! empty($item['external_url'])) {
                $item['src'] = $item['external_url'];
            }
            unset($item['external_url']);
            $item['draft'] = ! $item['published'];
            $key = $item['type'] === 'video' ? 'gallery_videos' : 'gallery_photos';
            unset($item['upload'], $item['published']);
            $overrides['media'][$key][] = $item;
        }
        Site::saveContentOverrides($overrides, $this->locale);
    }

    public function previewUrl(): string
    {
        return url('/'.$this->locale.'/media-centre');
    }
}
