<?php

use App\Http\Controllers\EmailsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LegacyPhotoController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\Preview\PreviewController;
use App\Http\Middleware\UseLatvian;
use App\Livewire\Admin\HomeEditor;
use App\Livewire\Admin\PageEditor;
use App\Livewire\Admin\PageList;
use App\Livewire\Admin\PostEditor;
use App\Livewire\Admin\PostList;
use App\Livewire\Admin\SeriesEditor;
use App\Livewire\Admin\SeriesList;
use App\Livewire\Admin\SettingsEditor;
use Illuminate\Support\Facades\Route;
use Spatie\Honeypot\ProtectAgainstSpam;

Route::get('/', HomeController::class)->name('home');
Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/portfolio/{series}', [PortfolioController::class, 'show'])->name('portfolio.show');
Route::get('/news', NewsController::class)->name('news');
Route::post('/send-email', [EmailsController::class, 'send'])->middleware(ProtectAgainstSpam::class);
Route::get('/storage/uploads/{path}', LegacyPhotoController::class)->where('path', '.+');

Route::middleware(['auth', UseLatvian::class])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/portfolio')->name('index');

    Route::livewire('/portfolio', SeriesList::class)->name('series.index');
    Route::livewire('/portfolio/{series}', SeriesEditor::class)->name('series.edit');
    Route::livewire('/zinas', PostList::class)->name('posts.index');
    Route::livewire('/zinas/{post}', PostEditor::class)->name('posts.edit');
    Route::livewire('/lapas', PageList::class)->name('pages.index');
    Route::livewire('/lapas/{page}', PageEditor::class)->name('pages.edit');
    Route::livewire('/sakumlapa', HomeEditor::class)->name('home');
    Route::livewire('/iestatijumi', SettingsEditor::class)->name('settings');
});

if (app()->isLocal()) {
    Route::prefix('preview')->name('preview.')->group(function () {
        Route::get('/', [PreviewController::class, 'home'])->name('home');
        Route::get('/portfolio', [PreviewController::class, 'portfolio'])->name('portfolio');
        Route::get('/portfolio/{series}', [PreviewController::class, 'series'])->name('series');
    });
}

// Last, because it matches every address that nothing else uses.
Route::get('/{page}', PageController::class)->name('page');
