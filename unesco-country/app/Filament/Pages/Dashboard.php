<?php

namespace App\Filament\Pages;

use App\Filament\Resources\AdvertisementResource;
use App\Filament\Resources\ArticleResource;
use App\Filament\Resources\EventResource;
use App\Filament\Resources\ProgrammeResource;
use App\Filament\Resources\PublicationResource;
use App\Filament\Widgets\ContentStatsOverview;
use Filament\Actions\Action;
use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Contracts\Support\Htmlable;

class Dashboard extends BaseDashboard
{
    protected string $view = 'filament.pages.dashboard';

    public function getTitle(): string|Htmlable
    {
        return 'Website administration';
    }

    public function getSubheading(): ?string
    {
        return 'Choose a section to update. Everything here connects to the public website.';
    }

    protected function getHeaderActions(): array
    {
        return [Action::make('website')->label('Open website')->icon('heroicon-o-arrow-top-right-on-square')->url(url('/en'))->openUrlInNewTab()->color('gray')];
    }

    public function getWidgets(): array
    {
        return [ContentStatsOverview::class];
    }

    public function modules(): array
    {
        return [
            'Homepage' => [
                ['Banner', 'Opening words, photographs, videos and slide order.', 'heroicon-o-photo', BannerEditor::getUrl()],
                ['Notices & ticker', 'Announcements, banner notices and the moving ticker.', 'heroicon-o-megaphone', NoticesEditor::getUrl()],
            ],
            'Content' => [
                ['News', 'Write stories, save drafts and publish updates.', 'heroicon-o-newspaper', ArticleResource::getUrl()],
                ['Pages & content', 'About, programme areas, heritage, contact details and footer.', 'heroicon-o-document-text', PageContentEditor::getUrl()],
                ['Events', 'Dates, locations, registration and the events calendar.', 'heroicon-o-calendar-days', EventResource::getUrl()],
                ['Publications', 'Reports, cover images and downloadable documents.', 'heroicon-o-book-open', PublicationResource::getUrl()],
                ['Programmes', 'Publish new programmes in the right area of competence.', 'heroicon-o-academic-cap', ProgrammeResource::getUrl()],
            ],
            'Media & campaigns' => [
                ['Gallery', 'Publish and arrange photos and videos in the media centre.', 'heroicon-o-squares-2x2', GalleryEditor::getUrl()],
                ['Image library', 'Find and replace pictures used anywhere on the website.', 'heroicon-o-photo', ImageLibrary::getUrl()],
                ['Advertisements', 'Campaign artwork, links, placements and publication dates.', 'heroicon-o-window', AdvertisementResource::getUrl()],
            ],
        ];
    }
}
