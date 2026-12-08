<?php

namespace App\Http\Controllers;

use App\Support\Site;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(): View
    {
        return view('about.index', [
            'about' => Site::content()['about'],
            'org' => Site::content()['org'],
        ]);
    }

    public function secretaryGeneral(): View
    {
        $about = Site::content()['about'];

        return view('about.secretary-general', [
            'message' => $about['secretary_general'],
            'chairperson' => $about['chairperson'] ?? null,
        ]);
    }

    public function governance(): View
    {
        $about = Site::content()['about'];

        return view('about.governance', [
            'leadership' => $about['leadership'] ?? [],
            'governance' => $about['governance'],
            'secretariat' => $about['secretariat'],
            'legal' => $about['legal'],
            'functions' => $about['functions'],
        ]);
    }
}
