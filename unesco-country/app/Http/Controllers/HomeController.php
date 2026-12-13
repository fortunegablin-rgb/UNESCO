<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Support\Site;
use App\Support\WebsiteCms;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $content = Site::content();

        $latestArticles = Article::published()
            ->latest('published_at')
            ->limit(3)
            ->get();

        $heroClips = WebsiteCms::bannerSlides(app()->getLocale());

        return view('home', [
            'content' => $content,
            'sectors' => Site::sectors(),
            'heritageStats' => $content['heritage']['stats'],
            'featured' => $content['home']['featured']['items'],
            'heroClips' => $heroClips,
            'notices' => array_merge($content['notices'] ?? [], ['items' => WebsiteCms::notices('banner')]),
            'worldHeritage' => Site::collection('world-heritage')['items'],
            'latestArticles' => $latestArticles,
        ]);
    }
}
