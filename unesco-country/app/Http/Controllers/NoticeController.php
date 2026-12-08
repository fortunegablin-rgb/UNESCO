<?php

namespace App\Http\Controllers;

use App\Support\Site;
use Illuminate\View\View;

class NoticeController extends Controller
{
    public function index(): View
    {
        return view('notices.index', [
            'notices' => Site::content()['notices'] ?? [],
        ]);
    }
}
