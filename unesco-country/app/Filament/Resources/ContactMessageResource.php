<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactMessageResource\Pages;
use App\Models\ContactMessage;
use App\Services\ContactNotifications;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-inbox';

    protected static string|UnitEnum|null $navigationGroup = 'Administration';

    protected static ?string $navigationLabel = 'Enquiry inbox';

    protected static ?string $modelLabel = 'Enquiry';

    protected static ?string $pluralModelLabel = 'Enquiries';

    protected static ?string $recordTitleAttribute = 'subject';

    protected static ?int $navigationSort = 0;

    public static function getNavigationBadge(): ?string
    {
        $count = ContactMessage::where('status', 'new')->count();

        return $count ? (string) $count : null;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Sender and enquiry')->schema([
                TextInput::make('name')->disabled(), TextInput::make('email')->disabled(),
                TextInput::make('organisation')->disabled(), TextInput::make('phone')->disabled(),
                TextInput::make('enquiry_area')->disabled(), TextInput::make('locale')->disabled(),
                TextInput::make('subject')->disabled()->columnSpanFull(),
                Textarea::make('message')->rows(10)->disabled()->columnSpanFull(),
            ])->columns(2),
            Section::make('Follow-up')->description('Email notifications require a recipient, a live mail service and a queue worker. Failed or unconfigured notifications do not affect the saved enquiry.')->schema([
                Select::make('status')->options(['new' => 'New', 'read' => 'Read', 'replied' => 'Replied'])->required(),
                TextInput::make('notification_status')->label('Email delivery')->disabled(),
                Textarea::make('internal_notes')->rows(5)->maxLength(10000)->columnSpanFull(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('created_at', 'desc')->columns([
            TextColumn::make('subject')->searchable()->limit(60)->weight(fn (ContactMessage $record) => $record->status === 'new' ? 'bold' : 'medium'),
            TextColumn::make('name')->searchable(), TextColumn::make('email')->searchable()->toggleable(),
            TextColumn::make('enquiry_area')->badge(),
            TextColumn::make('status')->badge()->color(fn (string $state) => match ($state) {
                'new' => 'warning', 'replied' => 'success', default => 'gray'
            }),
            TextColumn::make('notification_status')->label('Email delivery')->badge()->color(fn (string $state) => match ($state) {
                'sent' => 'success', 'failed' => 'danger', 'pending' => 'warning', default => 'gray'
            }),
            TextColumn::make('created_at')->dateTime()->sortable(),
        ])->filters([
            SelectFilter::make('status')->options(['new' => 'New', 'read' => 'Read', 'replied' => 'Replied']),
            SelectFilter::make('notification_status')->options(['not_configured' => 'Not configured', 'pending' => 'Pending', 'sent' => 'Sent', 'failed' => 'Failed']),
        ])->recordActions([
            EditAction::make()->label('Review'),
            Action::make('notify')->label('Send notification')->icon('heroicon-o-envelope')->visible(fn (ContactMessage $record) => ! $record->notified_at && $record->notification_status !== 'pending')->action(function (ContactMessage $record) {
                $queued = app(ContactNotifications::class)->dispatch($record);
                Notification::make()->title($queued ? 'Email notification queued' : 'Email not queued. Configure a notification recipient and live mail service.')->status($queued ? 'success' : 'warning')->send();
            }),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListContactMessages::route('/'), 'edit' => Pages\EditContactMessage::route('/{record}/edit')];
    }
}
