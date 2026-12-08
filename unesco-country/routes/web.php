<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HeritageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProgrammeController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public website routes
|--------------------------------------------------------------------------
| All public routes are language-prefixed (en|fr). The SetLocale middleware
| sets the application locale and the URL default for the language segment.
*/

Route::get('/', function () {
    return redirect()->route('home', ['language' => 'en']);
});

Route::prefix('{language}')->whereIn('language', ['en', 'fr'])->group(function () {

    Route::get('/', [HomeController::class, 'index'])->name('home');

    /* About ---------------------------------------------------------------- */
    Route::get('/about', [AboutController::class, 'index'])->name('about');
    Route::get('/about/secretary-general', [AboutController::class, 'secretaryGeneral'])->name('about.secretary-general');
    Route::get('/about/governance', [AboutController::class, 'governance'])->name('about.governance');

    /* Programmes (areas of competence) ------------------------------------ */
    Route::get('/programmes', [ProgrammeController::class, 'index'])->name('programmes.index');
    Route::get('/programmes/{sector}', [ProgrammeController::class, 'sector'])->name('programmes.sector');
    Route::get('/programmes/{sector}/{programme}', [ProgrammeController::class, 'show'])->name('programmes.programme');

    /* UNESCO in Zimbabwe --------------------------------------------------- */
    Route::get('/unesco-in-zimbabwe', [HeritageController::class, 'index'])->name('heritage.index');
    Route::get('/unesco-in-zimbabwe/conventions', [HeritageController::class, 'conventions'])->name('heritage.conventions');
    Route::get('/unesco-in-zimbabwe/{collection}', [HeritageController::class, 'collection'])->name('heritage.collection');
    Route::get('/unesco-in-zimbabwe/{collection}/{slug}', [HeritageController::class, 'show'])->name('heritage.show');

    /* Opportunities, media, partnerships ---------------------------------- */
    Route::get('/opportunities', [InfoController::class, 'opportunities'])->name('opportunities');
    Route::get('/media-centre', [InfoController::class, 'media'])->name('media');
    Route::get('/partnerships', [InfoController::class, 'partnerships'])->name('partnerships');

    /* News ---------------------------------------------------------------- */
    Route::get('/news', [NewsController::class, 'index'])->name('news.index');
    Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');

    /* Events --------------------------------------------------------------- */
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/events/{slug}', [EventController::class, 'show'])->name('events.show');

    /* Publications --------------------------------------------------------- */
    Route::get('/publications', [PublicationController::class, 'index'])->name('publications.index');
    Route::get('/publications/{slug}', [PublicationController::class, 'show'])->name('publications.show');

    /* Notices -------------------------------------------------------------- */
    Route::get('/notices', [NoticeController::class, 'index'])->name('notices.index');

    /* Contact -------------------------------------------------------------- */
    Route::get('/contact', [ContactController::class, 'index'])->name('contact');
    Route::post('/contact', [ContactController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('contact.store');

    /* Search --------------------------------------------------------------- */
    Route::get('/search', [SearchController::class, 'index'])->name('search');
    Route::post('/chatbot/ask', ChatbotController::class)->middleware('throttle:15,1')->name('chatbot.ask');
});
