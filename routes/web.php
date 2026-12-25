<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HomeCoverController;
use App\Http\Controllers\Admin\PhotoController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\SeriesController;
use App\Http\Controllers\Admin\SeriesPhotoController;
use App\Http\Controllers\Admin\TemporaryUploadController;
use App\Http\Controllers\CvsController;
use App\Http\Controllers\EmailsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LegacyPhotoController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\Preview\PreviewController;
use Illuminate\Support\Facades\Route;
use Spatie\Honeypot\ProtectAgainstSpam;

Route::get('/', HomeController::class)->name('home');
Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/portfolio/{series}', [PortfolioController::class, 'show'])->name('portfolio.show');
Route::get('/news', NewsController::class)->name('news');
Route::get('/cv', [CvsController::class, 'index']);
Route::view('/bio', 'pages.bio');
Route::view('/artist-statement', 'pages.artist-statement');
Route::view('/purchase', 'pages.purchase');
Route::view('/contact-me', 'pages.contact-me');
Route::post('/send-email', [EmailsController::class, 'send'])->middleware(ProtectAgainstSpam::class);
Route::get('/storage/uploads/{path}', LegacyPhotoController::class)->where('path', '.+');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('index');

    Route::post('/augsupielade', [TemporaryUploadController::class, 'store'])->name('uploads.store');
    Route::delete('/augsupielade', [TemporaryUploadController::class, 'destroy'])->name('uploads.destroy');

    Route::get('/titulbilde', [HomeCoverController::class, 'edit'])->name('cover.edit');
    Route::put('/titulbilde', [HomeCoverController::class, 'update'])->name('cover.update');

    Route::get('/kategorijas', [SeriesController::class, 'index'])->name('series.index');
    Route::get('/kategorijas/jauna', [SeriesController::class, 'create'])->name('series.create');
    Route::post('/kategorijas', [SeriesController::class, 'store'])->name('series.store');
    Route::get('/kategorijas/{series}/rediget', [SeriesController::class, 'edit'])->name('series.edit');
    Route::patch('/kategorijas/{series}', [SeriesController::class, 'update'])->name('series.update');
    Route::delete('/kategorijas/{series}', [SeriesController::class, 'destroy'])->name('series.destroy');
    Route::get('/kategorijas/{series}/bildes', [SeriesPhotoController::class, 'index'])->name('series.photos.index');
    Route::post('/kategorijas/{series}/bildes', [SeriesPhotoController::class, 'store'])->name('series.photos.store');

    Route::patch('/bildes/{photo}', [PhotoController::class, 'update'])->name('photos.update');
    Route::delete('/bildes/{photo}', [PhotoController::class, 'destroy'])->name('photos.destroy');

    Route::get('/zinas', [PostController::class, 'index'])->name('posts.index');
    Route::get('/zinas/jauna', [PostController::class, 'create'])->name('posts.create');
    Route::post('/zinas', [PostController::class, 'store'])->name('posts.store');
    Route::get('/zinas/{post}/rediget', [PostController::class, 'edit'])->name('posts.edit');
    Route::patch('/zinas/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/zinas/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

    Route::get('/cv/edit', [CvsController::class, 'edit'])->name('cv.edit');
    Route::patch('/cv', [CvsController::class, 'update'])->name('cv.update');
});

if (app()->isLocal()) {
    Route::prefix('preview')->name('preview.')->group(function () {
        Route::get('/', [PreviewController::class, 'home'])->name('home');
        Route::get('/portfolio', [PreviewController::class, 'portfolio'])->name('portfolio');
        Route::get('/portfolio/{series}', [PreviewController::class, 'series'])->name('series');
    });
}
