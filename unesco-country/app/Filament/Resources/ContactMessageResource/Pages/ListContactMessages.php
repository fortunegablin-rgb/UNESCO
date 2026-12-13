<?php

namespace App\Filament\Resources\ContactMessageResource\Pages;

use App\Filament\Resources\ContactMessageResource;
use App\Models\Setting;
use App\Services\ContactNotifications;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListContactMessages extends ListRecords
{
    protected static string $resource = ContactMessageResource::class;

    protected function getHeaderActions(): array
    {
        return [Action::make('notificationInbox')->label('Notification inbox')->icon('heroicon-o-envelope')
            ->modalDescription('Choose the Secretariat address for new enquiry notifications. A live mail service and queue worker must also be configured on the server.')
            ->fillForm(fn () => ['email' => app(ContactNotifications::class)->recipient()])
            ->schema([TextInput::make('email')->label('Recipient email')->email()->required()->maxLength(190)])
            ->action(function (array $data) {
                Setting::updateOrCreate(['key' => 'contact_notification_email'], ['group' => 'contact', 'value' => $data['email']]);
                Notification::make()->title('Notification inbox saved')->success()->send();
            })];
    }
}
