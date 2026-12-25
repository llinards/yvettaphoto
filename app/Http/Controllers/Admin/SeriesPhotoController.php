<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Series;
use App\Support\Photos\TemporaryUpload;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SeriesPhotoController extends Controller
{
    public function index(Series $series): View
    {
        return view('admin.series.photos', ['series' => $series]);
    }

    public function store(Request $request, Series $series): RedirectResponse
    {
        $request->validate(['photos' => 'required|array', 'photos.*' => 'string'], ['photos.required' => 'Nav izvēlētas bildes!']);

        $request->collect('photos')
            ->map(TemporaryUpload::path(...))
            ->each(fn (string $path) => $series->addPhoto($path));

        return back()->with('success', 'Pievienots!');
    }
}
