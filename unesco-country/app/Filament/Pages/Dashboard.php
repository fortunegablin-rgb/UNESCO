<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\ContentStatsOverview;
use App\Filament\Widgets\QuickActions;
use App\Filament\Widgets\RecentContent;
use Filament\Actions\Action;
use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Contracts\Support\Htmlable;

class Dashboard extends BaseDashboard
{
    public function getTitle(): string|Htmlable
    {
        return 'Your publishing workspace';
    }

    public function getSubheading(): ?string
    {
        return 'Manage stories, events and resources. Keep the UNESCO Zimbabwe website up to date.';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('website')->label('View website')->icon('heroicon-o-arrow-top-right-on-square')
                ->url(url('/en'))->openUrlInNewTab()->color('gray'),
            Action::make('content')->label('Edit website content')->icon('heroicon-o-pencil-square')
                ->url(SiteContentManager::getUrl()),
        ];
    }

    public function getWidgets(): array
    {
        return [ContentStatsOverview::class, QuickActions::class, RecentContent::class];
    }
}
