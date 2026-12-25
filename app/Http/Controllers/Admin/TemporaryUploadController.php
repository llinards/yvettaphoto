<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Photos\TemporaryUpload;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\File;

class TemporaryUploadController extends Controller
{
    private const array PHOTO_TYPES = ['jpg', 'jpeg', 'png', 'webp', 'avif', 'tif', 'tiff', 'heic', 'heif'];

    public function store(Request $request): string
    {
        $file = Arr::first(Arr::flatten($request->allFiles()));

        Validator::validate(['photo' => $file], ['photo' => ['required', File::types(self::PHOTO_TYPES)->max('100mb')]]);

        return TemporaryUpload::store($file);
    }

    public function destroy(Request $request): Response
    {
        TemporaryUpload::forget($request->getContent());

        return response()->noContent();
    }
}
