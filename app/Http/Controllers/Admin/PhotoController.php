<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Photo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PhotoController extends Controller
{
    public function update(Request $request, Photo $photo): RedirectResponse
    {
        $photo->update($request->validate([
            'title' => 'nullable|string|max:255',
            'alt' => 'nullable|string|max:1000',
        ]));

        return back()->with('success', 'Atjaunots!');
    }

    public function destroy(Photo $photo): RedirectResponse
    {
        $photo->delete();

        return back()->with('success', 'Bilde izdzēsta!');
    }
}
