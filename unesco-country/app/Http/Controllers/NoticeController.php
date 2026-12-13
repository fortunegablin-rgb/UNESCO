<?php

namespace App\Http\Controllers;

use App\Support\Site;
use App\Support\WebsiteCms;
use Illuminate\View\View;

class NoticeController extends Controller
{
    public function index(): View
    {
        return view('notices.index', [
            'notices' => array_merge(Site::content()['notices'] ?? [], ['items' => WebsiteCms::notices()]),
        ]);
    }
}
