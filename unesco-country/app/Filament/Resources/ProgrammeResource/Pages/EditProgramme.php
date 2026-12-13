<?php

namespace App\Filament\Resources\ProgrammeResource\Pages;

use App\Filament\Resources\Pages\BaseEditRecord;
use App\Filament\Resources\ProgrammeResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;

class EditProgramme extends BaseEditRecord
{
    protected static string $resource = ProgrammeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('preview')->label('View on website')->icon('heroicon-o-arrow-top-right-on-square')
                ->url(fn () => route('programmes.programme', ['language' => 'en', 'sector' => $this->record->sector, 'programme' => $this->record->slug]))
                ->openUrlInNewTab()->visible(fn () => $this->record->status === 'active'),
            DeleteAction::make(),
        ];
    }
}
