<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Support\Site;
use Illuminate\Support\Facades\File;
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

        /* Hero showreel — every mp4 dropped into public/videos/clips is picked up
           automatically, with an optional same-named .jpg beside it used as the
           poster (so the banner has a frame to paint before the video decodes).
           Falls back to the configured hero_slides when the folder is empty. */
        $clipDir = public_path('videos/clips');

        $configuredMedia = $content['media'] ?? [];
        $mediaOverrides = Site::contentOverrides()['media'] ?? [];
        $customBannerSlides = array_key_exists('hero_slides', $mediaOverrides) || array_key_exists('hero_images', $mediaOverrides);

        $heroClips = collect(File::glob($clipDir . '/*.mp4'))
            ->sort()
            ->values()
            ->map(function (string $path) use ($clipDir) {
                $name = pathinfo($path, PATHINFO_FILENAME);
                $poster = $clipDir . '/' . $name . '.jpg';

                return [
                    'src' => 'videos/clips/' . basename($path),
                    'poster' => file_exists($poster) ? 'videos/clips/' . basename($poster) : null,
                ];
            })
            ->all();

        $configuredSlides = collect($configuredMedia['hero_slides'] ?? [])->merge($configuredMedia['hero_images'] ?? []);
        if ($customBannerSlides) {
            $configuredSlides = collect($mediaOverrides['hero_slides'] ?? [])->merge($mediaOverrides['hero_images'] ?? []);
        }
        if ($heroClips === [] || $customBannerSlides) {
            $heroClips = $configuredSlides
                ->filter(fn (array $slide) => in_array($slide['type'] ?? 'image', ['video', 'image'], true) && ! empty($slide['src']))
                ->values()
                ->all();
        }

        return view('home', [
            'content' => $content,
            'sectors' => Site::sectors(),
            'heritageStats' => $content['heritage']['stats'],
            'featured' => $content['home']['featured']['items'],
            'heroClips' => $heroClips,
            'notices' => $content['notices'] ?? [],
            'worldHeritage' => Site::collection('world-heritage')['items'],
            'latestArticles' => $latestArticles,
        ]);
    }
}
