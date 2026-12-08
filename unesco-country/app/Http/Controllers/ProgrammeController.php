<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Support\Site;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ProgrammeController extends Controller
{
    /** Areas of competence hub. */
    public function index(): View
    {
        return view('programmes.index', [
            'sectors' => Site::sectors(),
            'collections' => Site::collections(),
        ]);
    }

    /** A single UNESCO programme sector. */
    public function sector(string $sector): View
    {
        $data = Site::sector($sector);

        if (! $data) {
            throw new NotFoundHttpException('Unknown programme area.');
        }

        return view('programmes.sector', [
            'sector' => $data,
            'otherSectors' => collect(Site::sectors())->except($sector)->values()->all(),
        ]);
    }

    /** A single programme within a sector. */
    public function show(string $sector, string $programme): View
    {
        $sectorData = Site::sector($sector);
        $programmeData = Site::programme($sector, $programme);

        if (! $sectorData || ! $programmeData) {
            throw new NotFoundHttpException('Unknown programme.');
        }

        return view('programmes.show', [
            'sector' => $sectorData,
            'programme' => $programmeData,
            'related' => collect($sectorData['programmes'])->except($programme)->take(3)->values()->all(),
            'relatedArticles' => Article::published()->latest('published_at')->limit(3)->get(),
        ]);
    }
}
