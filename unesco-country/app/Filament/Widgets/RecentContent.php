<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ArticleResource;
use App\Filament\Resources\EventResource;
use App\Filament\Resources\PublicationResource;
use App\Models\Article;
use App\Models\Event;
use App\Models\Publication;
use Filament\Widgets\Widget;

class RecentContent extends Widget
{
    protected static ?string $heading = 'Recent Content';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.recent-content';

    public function getRecords(): array
    {
        $articles = Article::query()->latest('updated_at')->limit(5)->get()->map(fn ($item) => [
            'title' => $item->title,
            'type' => 'Article',
            'status' => $item->status,
            'updated_at' => $item->updated_at,
            'url' => ArticleResource::getUrl('edit', ['record' => $item]),
        ]);

        $events = Event::query()->latest('updated_at')->limit(5)->get()->map(fn ($item) => [
            'title' => $item->title,
            'type' => 'Event',
            'status' => $item->status,
            'updated_at' => $item->updated_at,
            'url' => EventResource::getUrl('edit', ['record' => $item]),
        ]);

        $publications = Publication::query()->latest('updated_at')->limit(5)->get()->map(fn ($item) => [
            'title' => $item->title,
            'type' => 'Publication',
            'status' => 'Available',
            'updated_at' => $item->updated_at,
            'url' => PublicationResource::getUrl('edit', ['record' => $item]),
        ]);

        return $articles->concat($events)->concat($publications)
            ->sortByDesc('updated_at')
            ->take(8)
            ->values()
            ->toArray();
    }
}
