<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Site;
use App\Support\Photos\TemporaryUpload;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HomeCoverController extends Controller
{
    public function edit(): View
    {
        return view('admin.cover', ['cover' => Site::current()->cover]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate(['photo' => 'required|string'], ['photo.required' => 'Nav izvēlēta bilde!']);

        Site::current()->addPhoto(TemporaryUpload::path($request->string('photo')), 'cover');

        return to_route('admin.index')->with('success', 'Titulbilde nomainīta!');
    }
}
