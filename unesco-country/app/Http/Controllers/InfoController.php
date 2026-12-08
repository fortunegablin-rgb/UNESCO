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
        return view('info.media', [
            'media' => Site::content()['media'],
        ]);
    }

    public function partnerships(): View
    {
        return view('info.partnerships', [
            'partnerships' => Site::content()['partnerships'],
        ]);
    }
}
