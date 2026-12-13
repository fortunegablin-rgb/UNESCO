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

class BannerEditor extends WebsiteEditor
{
    protected static bool $isDiscovered = true;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-photo';

    protected static string|\UnitEnum|null $navigationGroup = 'Homepage';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Banner';

    protected static ?string $title = 'Homepage banner';

    protected ?string $subheading = 'Change the opening words, choose the pictures or videos, and arrange their order.';

    protected function editorData(): array
    {
        $home = Site::content($this->locale)['home'];

        return ['hero' => $home['hero'], 'slides' => WebsiteCms::bannerSlides($this->locale), 'autoplay' => $home['banner_autoplay'] ?? true, 'interval' => $home['banner_interval'] ?? 9];
    }

    protected function editorFields(): array
    {
        return [Section::make('Words on the banner')->schema([
            TextInput::make('hero.banner')->label('Large headline')->required()->maxLength(180),
            TextInput::make('hero.eyebrow')->label('Small line above the headline')->maxLength(180),
            TextInput::make('hero.title')->label('Supporting heading')->maxLength(255)->columnSpanFull(),
            Textarea::make('hero.lead')->label('Introduction')->rows(3)->maxLength(3000)->columnSpanFull(),
            Textarea::make('hero.supporting')->label('Closing line')->rows(2)->maxLength(2000)->columnSpanFull(),
        ])->columns(2),
            Section::make('Pictures & videos')->description('Drag to change the order. Upload a file or choose one already on the website.')->schema([
                Repeater::make('slides')->label('Banner slides')->schema([
                    Select::make('type')->options(['image' => 'Picture', 'video' => 'Video'])->default('image')->required()->live(),
                    Select::make('src')->label('Existing media')->options(fn ($get) => WebsiteCms::mediaOptions($get('type') ?? 'image'))->searchable()->required(fn ($get) => ! $get('upload')),
                    FileUpload::make('upload')->label('Upload a new file')->disk('public')->directory('site/banner')->visibility('public')
                        ->acceptedFileTypes(fn ($get) => $get('type') === 'video' ? ['video/mp4', 'video/webm'] : ['image/jpeg', 'image/png', 'image/webp', 'image/gif'])->maxSize(fn ($get) => $get('type') === 'video' ? 51200 : 15360),
                    Select::make('poster')->label('Video cover picture')->options(fn () => WebsiteCms::mediaOptions('image'))->searchable()->visible(fn ($get) => $get('type') === 'video'),
                    TextInput::make('caption')->label('Description')->maxLength(255),
                ])->itemLabel(fn (array $state) => $state['caption'] ?? (($state['type'] ?? 'image') === 'video' ? 'Banner video' : 'Banner picture'))->addActionLabel('Add a slide')->defaultItems(0)->columns(2)->collapsible(),
                Toggle::make('autoplay')->label('Automatically change slides'),
                TextInput::make('interval')->label('Seconds between slides')->numeric()->integer()->minValue(3)->maxValue(30)->required(),
            ])];
    }

    protected function saveEditor(array $data): void
    {
        $slides = [];
        foreach ($data['slides'] ?? [] as $slide) {
            if (! empty($slide['upload'])) {
                $slide['src'] = 'storage/'.$slide['upload'];
            }
            unset($slide['upload']);
            $slides[] = array_intersect_key($slide, array_flip(['type', 'src', 'caption', 'poster']));
        }
        $overrides = Site::contentOverrides($this->locale);
        $overrides['home']['hero'] = $data['hero'];
        $overrides['home']['banner_slides'] = $slides;
        $overrides['home']['banner_autoplay'] = (bool) $data['autoplay'];
        $overrides['home']['banner_interval'] = (int) $data['interval'];
        Site::saveContentOverrides($overrides, $this->locale);
    }

    public function previewUrl(): string
    {
        return url('/'.$this->locale);
    }
}
