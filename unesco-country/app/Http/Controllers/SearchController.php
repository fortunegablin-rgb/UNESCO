<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Event;
use App\Models\Publication;
use App\Support\Site;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    /**
     * Search across the institutional content published in config/zimnatcom.php
     * plus any news, events and publications held in the database.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate(['q' => ['nullable', 'string', 'max:200']]);
        $query = trim($validated['q'] ?? '');

        $contentResults = Site::search($query);

        $articles = collect();
        $events = collect();
        $publications = collect();

        if (mb_strlen($query) >= 2) {
            $articles = Article::published()
                ->where(function ($q) use ($query) {
                    $q->where('title', 'like', "%{$query}%")
                        ->orWhere('excerpt', 'like', "%{$query}%")
                        ->orWhere('content', 'like', "%{$query}%");
                })
                ->latest('published_at')
                ->limit(10)
                ->get();

            $events = Event::where('title', 'like', "%{$query}%")
                ->orWhere('description', 'like', "%{$query}%")
                ->orWhere('location', 'like', "%{$query}%")
                ->orderByDesc('event_date')
                ->limit(10)
                ->get();

            $publications = Publication::where('title', 'like', "%{$query}%")
                ->orWhere('description', 'like', "%{$query}%")
                ->orWhere('author', 'like', "%{$query}%")
                ->latest('publication_date')
                ->limit(10)
                ->get();
        }

        return view('search', [
            'query' => $query,
            'contentResults' => $contentResults,
            'articles' => $articles,
            'events' => $events,
            'publications' => $publications,
            'totalResults' => count($contentResults) + $articles->count() + $events->count() + $publications->count(),
            'suggestions' => [
                ['label' => 'World Heritage', 'query' => 'World Heritage'],
                ['label' => 'Biosphere reserves', 'query' => 'biosphere'],
                ['label' => 'Intangible cultural heritage', 'query' => 'intangible'],
                ['label' => 'Opportunities', 'query' => 'opportunities'],
                ['label' => 'Education', 'query' => 'education'],
                ['label' => 'O3 PLUS', 'query' => 'O3 PLUS'],
                ['label' => 'Chimanimani', 'query' => 'Chimanimani'],
            ],
        ]);
    }
}
