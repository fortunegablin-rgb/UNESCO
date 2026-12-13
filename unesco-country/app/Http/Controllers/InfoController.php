<?php

namespace App\Http\Controllers;

use App\Support\Site;
use Illuminate\View\View;

class InfoController extends Controller
{
    public function opportunities(): View
    {
        $opportunities = Site::content()['opportunities'];

        return view('info.opportunities', [
            'opportunities' => $opportunities,
            'sectors' => Site::sectors(),
        ]);
    }

    public function media(): View
    {
        $media = Site::content()['media'];
        foreach (['gallery_photos', 'gallery_videos'] as $key) {
            $media[$key] = array_values(array_filter($media[$key] ?? [], fn ($item) => ! ($item['draft'] ?? false)));
        }

        return view('info.media', ['media' => $media]);
    }

    public function partnerships(): View
    {
        return view('info.partnerships', [
            'partnerships' => Site::content()['partnerships'],
        ]);
    }
}
