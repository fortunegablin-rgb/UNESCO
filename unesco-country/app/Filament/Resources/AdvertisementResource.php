<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AdvertisementResource\Pages;
use App\Models\Advertisement;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AdvertisementResource extends Resource
{
    protected static ?string $model = Advertisement::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-window';

    protected static string|\UnitEnum|null $navigationGroup = 'Campaigns';

    protected static ?string $navigationLabel = 'Advertisements';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('Advertisement copy')->tabs(array_map(fn ($locale) => Tabs\Tab::make($locale === 'en' ? 'English' : 'Français')->schema([
                TextInput::make('title_'.$locale)->label('Headline')->required($locale === 'en')->maxLength(255),
                Textarea::make('summary_'.$locale)->label('Description')->rows(3)->maxLength(2000),
                TextInput::make('link_label_'.$locale)->label('Link text')->maxLength(80)->default($locale === 'en' ? 'Find out more' : 'En savoir plus'),
            ]), ['en', 'fr']))->columnSpanFull(),
            Section::make('Image and link')->schema([
                FileUpload::make('image')->image()->disk('public')->directory('site/advertisements')->visibility('public')->maxSize(15360),
                TextInput::make('target_url')->label('Destination address')->url()->rules(['url:http,https'])->required()->maxLength(2048),
            ])->columns(2),
            Section::make('Publication')->schema([
                Select::make('placement')->options(['homepage' => 'Homepage', 'site_footer' => 'Above the footer on every page'])->default('homepage')->required(),
                Toggle::make('is_active')->label('Published')->default(false),
                DateTimePicker::make('starts_at')->label('Start showing on'), DateTimePicker::make('ends_at')->label('Stop showing on')->afterOrEqual('starts_at'),
                TextInput::make('sort_order')->label('Display order')->integer()->minValue(0)->default(0)->required(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('sort_order')->reorderable('sort_order')->columns([
            ImageColumn::make('image')->disk('public')->square(), TextColumn::make('title')->searchable(),
            TextColumn::make('placement')->formatStateUsing(fn ($state) => $state === 'homepage' ? 'Homepage' : 'Site footer'),
            IconColumn::make('is_active')->label('Published')->boolean(), TextColumn::make('starts_at')->dateTime(), TextColumn::make('ends_at')->dateTime(),
        ])->filters([SelectFilter::make('placement')->options(['homepage' => 'Homepage', 'site_footer' => 'Site footer'])])->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListAdvertisements::route('/'), 'create' => Pages\CreateAdvertisement::route('/create'), 'edit' => Pages\EditAdvertisement::route('/{record}/edit')];
    }
}
