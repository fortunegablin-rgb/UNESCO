<?php

namespace App\Filament\Widgets;

use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\Event;
use App\Models\Publication;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ContentStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $drafts = Article::where('status', 'draft')->count();

        return [
            Stat::make('News stories', Article::count())
                ->description($drafts.' '.($drafts === 1 ? 'draft' : 'drafts').' awaiting publication')
                ->descriptionIcon('heroicon-m-newspaper')
                ->color('success'),
            Stat::make('Upcoming events', Event::upcoming()->count())
                ->description('Ongoing: '.Event::where('status', 'ongoing')->count())
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('info'),
            Stat::make('New enquiries', ContactMessage::where('status', 'new')->count())
                ->description('Contact forms to follow up')
                ->descriptionIcon('heroicon-m-inbox')
                ->color('warning'),
            Stat::make('Publications', Publication::count())
                ->description('This year: '.Publication::whereYear('publication_date', now()->year)->count())
                ->descriptionIcon('heroicon-m-book-open')
                ->color('primary'),
        ];
    }
}
