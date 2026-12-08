<?php

namespace App\Http\Controllers;

use App\Support\Site;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class HeritageController extends Controller
{
    /** UNESCO in Zimbabwe — overview of designations and initiatives. */
    public function index(): View
    {
        $heritage = Site::content()['heritage'];

        return view('heritage.index', [
            'heritage' => $heritage,
            'collections' => Site::collections(),
        ]);
    }

    /** A single designation collection (World Heritage, Biosphere Reserves, …). */
    public function collection(string $collection): View
    {
        $data = Site::collection($collection);

        if (! $data || empty($data['items'])) {
            throw new NotFoundHttpException('Unknown UNESCO designation collection.');
        }

        return view('heritage.collection', [
            'collection' => $data,
        ]);
    }

    /** A single inscribed property, reserve or element. */
    public function show(string $collection, string $slug): View
    {
        $collectionData = Site::collection($collection);
        $item = Site::heritageItem($collection, $slug);

        if (! $collectionData || ! $item) {
            throw new NotFoundHttpException('Unknown UNESCO designation.');
        }

        $siblings = collect($collectionData['items'])
            ->except($slug)
            ->values()
            ->all();

        return view('heritage.show', [
            'collection' => $collectionData,
            'item' => $item,
            'siblings' => $siblings,
        ]);
    }

    /** UNESCO conventions and normative instruments. */
    public function conventions(): View
    {
        return view('heritage.conventions', [
            'conventions' => Site::content()['conventions'],
        ]);
    }
}
