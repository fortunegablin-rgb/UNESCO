<?php

namespace App\Filament\Pages;

use App\Support\Site;
use App\Support\WebsiteCms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Illuminate\Support\Str;

class NoticesEditor extends WebsiteEditor
{
    protected static bool $isDiscovered = true;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-megaphone';

    protected static string|\UnitEnum|null $navigationGroup = 'Homepage';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Notices & ticker';

    protected static ?string $title = 'Notices & ticker';

    protected ?string $subheading = 'Publish announcements, choose where they appear, and set their dates.';

    protected function editorData(): array
    {
        $content = Site::content($this->locale);

        return ['heading' => $content['notices']['heading'], 'lead' => $content['notices']['lead'], 'items' => collect($content['notices']['items'])->map(fn ($item) => array_merge($item, ['id' => $item['id'] ?? Str::slug($item['title']), 'published' => $item['published'] ?? ! ($item['draft'] ?? false), 'in_banner' => $item['in_banner'] ?? true, 'in_ticker' => $item['in_ticker'] ?? true]))->all(),
            'ticker_enabled' => $content['home']['ticker_enabled'] ?? true, 'notice_enabled' => $content['home']['notice_enabled'] ?? true,
            'ticker_label' => $content['home']['ticker_label'] ?? $content['notices']['heading'], 'speed' => $content['home']['ticker_speed'] ?? 46];
    }

    protected function editorFields(): array
    {
        return [Section::make('Homepage visibility')->description('Master controls for the entire banner notice panel and moving ticker. Changes save immediately.')->schema([
            Toggle::make('notice_enabled')->label('Show all banner notices')->helperText('Turn off to hide the entire notice panel over the homepage banner.')->live()->afterStateUpdated(fn (bool $state) => $this->saveDisplaySwitch('notice_enabled', $state)),
            Toggle::make('ticker_enabled')->label('Show the moving ticker')->helperText('Controls the scrolling notice strip below the banner separately.')->live()->afterStateUpdated(fn (bool $state) => $this->saveDisplaySwitch('ticker_enabled', $state)),
        ])->columns(2), Section::make('Notice board text')->description('Use Save changes for text, dates and new notices.')->schema([
            TextInput::make('heading')->label('Notice board heading')->required()->maxLength(180),
            Textarea::make('lead')->label('Introduction on the notice board')->maxLength(2000),
            TextInput::make('ticker_label')->label('Ticker label')->required()->maxLength(80),
            TextInput::make('speed')->label('Ticker cycle in seconds')->integer()->minValue(20)->maxValue(120)->required(),
        ])->columns(2), Section::make('Announcements')->description('The switches inside each announcement affect only that notice. Other published notices stay visible. Drafts and future notices stay hidden.')->schema([
            Repeater::make('items')->label('Notices')->schema([
                Hidden::make('id')->default(fn () => (string) Str::uuid()),
                TextInput::make('title')->label('Headline')->required()->maxLength(180)->columnSpanFull(),
                Textarea::make('body')->label('Details')->rows(3)->maxLength(5000)->columnSpanFull(),
                DatePicker::make('date')->label('Publication date'), DatePicker::make('expires_at')->label('Last day to display')->afterOrEqual('date'),
                TextInput::make('url')->label('Link (optional)')->rules(WebsiteCms::linkRules())->columnSpanFull(),
                Toggle::make('published')->label('Published')->default(true)->live()->afterStateUpdated(fn (bool $state, $get) => $this->saveNoticeSwitch((string) $get('id'), 'published', $state)), Toggle::make('in_banner')->label('Show this notice on the banner')->default(true)->live()->afterStateUpdated(fn (bool $state, $get) => $this->saveNoticeSwitch((string) $get('id'), 'in_banner', $state)), Toggle::make('in_ticker')->label('Show this notice in the ticker')->default(true)->live()->afterStateUpdated(fn (bool $state, $get) => $this->saveNoticeSwitch((string) $get('id'), 'in_ticker', $state)),
            ])->columns(2)->itemLabel(fn (array $state) => (($state['published'] ?? false) ? 'Published · ' : 'Draft · ').($state['title'] ?? 'New notice'))->addActionLabel('Add a notice')->defaultItems(0)->collapsible(),
        ])];
    }

    protected function saveDisplaySwitch(string $key, bool $state): void
    {
        $overrides = Site::contentOverrides($this->locale);
        $overrides['home'][$key] = $state;
        Site::saveContentOverrides($overrides, $this->locale);
        $this->switchSaved();
    }

    protected function saveNoticeSwitch(string $id, string $key, bool $state): void
    {
        $items = Site::content($this->locale)['notices']['items'];
        $found = false;
        foreach ($items as &$item) {
            if (($item['id'] ?? Str::slug($item['title'])) !== $id) {
                continue;
            }
            $item[$key] = $state;
            if ($key === 'published') {
                $item['draft'] = ! $state;
            }
            $found = true;
            break;
        }
        unset($item);
        if (! $found) {
            Notification::make()->title('New notice not saved yet')->body('Use Save changes to save this notice and its publication settings.')->info()->send();

            return;
        }
        $overrides = Site::contentOverrides($this->locale);
        $overrides['notices']['items'] = $items;
        Site::saveContentOverrides($overrides, $this->locale);
        $this->switchSaved();
    }

    protected function switchSaved(): void
    {
        Notification::make()->title('Visibility saved')->body('The website display setting has been updated.')->success()->send();
    }

    protected function saveEditor(array $data): void
    {
        $overrides = Site::contentOverrides($this->locale);
        $overrides['notices']['heading'] = $data['heading'];
        $overrides['notices']['lead'] = $data['lead'];
        $overrides['notices']['items'] = collect($data['items'] ?? [])->map(function ($item) {
            $item['draft'] = ! $item['published'];

            return $item;
        })->values()->all();
        foreach (['ticker_enabled', 'notice_enabled'] as $key) {
            $overrides['home'][$key] = (bool) $data[$key];
        }
        $overrides['home']['ticker_label'] = $data['ticker_label'];
        $overrides['home']['ticker_speed'] = (int) $data['speed'];
        Site::saveContentOverrides($overrides, $this->locale);
    }

    public function saveHint(): string
    {
        return 'Visibility switches save immediately. Save changes for text, dates and new notices.';
    }

    public function previewUrl(): string
    {
        return url('/'.$this->locale.'/notices');
    }
}
