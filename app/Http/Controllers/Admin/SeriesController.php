<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SeriesRequest;
use App\Models\Series;
use App\Support\Photos\TemporaryUpload;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SeriesController extends Controller
{
    public function index(): View
    {
        return view('admin.series.index', ['allSeries' => Series::with('cover')->orderByDesc('position')->get()]);
    }

    public function create(): View
    {
        return view('admin.series.create');
    }

    public function store(SeriesRequest $request): RedirectResponse
    {
        $cover = TemporaryUpload::path($request->string('photo'));
        $series = Series::create($request->safe(['title', 'description']));
        $series->addPhoto($cover, 'cover');

        return to_route('admin.series.photos.index', $series)->with('success', 'Kategorija pievienota!');
    }

    public function edit(Series $series): View
    {
        return view('admin.series.edit', ['series' => $series]);
    }

    public function update(SeriesRequest $request, Series $series): RedirectResponse
    {
        $series->update($request->safe(['title', 'description']));

        if ($request->filled('photo')) {
            $series->addPhoto(TemporaryUpload::path($request->string('photo')), 'cover');
        }

        return to_route('admin.series.index')->with('success', 'Kategorija atjaunota!');
    }

    public function destroy(Series $series): RedirectResponse
    {
        $series->delete();

        return to_route('admin.series.index')->with('success', 'Kategorija un tās bildes izdzēstas!');
    }
}
