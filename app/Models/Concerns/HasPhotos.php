<?php

namespace App\Models\Concerns;

use App\Jobs\MakeWebSizes;
use App\Models\Photo;
use App\Support\Photos\PhotoDetails;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\InteractsWithMedia;

trait HasPhotos
{
    /** @use InteractsWithMedia<Photo> */
    use InteractsWithMedia;

    /**
     * @return MorphMany<Photo, $this>
     */
    public function photos(): MorphMany
    {
        return $this->photosIn('photos')->orderBy('order_column');
    }

    /**
     * @return MorphMany<Photo, $this>
     */
    public function photosIn(string $collection): MorphMany
    {
        return $this->morphMany(Photo::class, 'model')->where('collection_name', $collection);
    }

    /**
     * @return MorphOne<Photo, $this>
     */
    public function cover(): MorphOne
    {
        return $this->newestPhoto('cover');
    }

    /**
     * For collections that show one photo. A replaced one stays until the web sizes of its successor are ready.
     *
     * @return MorphOne<Photo, $this>
     */
    protected function newestPhoto(string $collection): MorphOne
    {
        return $this->morphOne(Photo::class, 'model')
            ->where('collection_name', $collection)
            ->latest('id');
    }

    /**
     * Moves the file at the given path into the private originals and queues its web sizes.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function addPhoto(string $path, string $collection = 'photos', array $attributes = []): Photo
    {
        $details = PhotoDetails::read($path);
        $name = Str::limit(Str::slug($this->photoName()), 80, '') ?: 'photo';

        /** @var Photo $photo */
        $photo = $this->addMedia($path)
            ->usingName($name)
            ->usingFileName($name.'.'.Str::lower(pathinfo($path, PATHINFO_EXTENSION)))
            ->withProperties([
                'width' => $details->width,
                'height' => $details->height,
                'camera' => $details->camera,
                ...$attributes,
            ])
            ->toMediaCollection($collection);

        MakeWebSizes::dispatch($photo);

        return $photo;
    }

    /**
     * The readable part of new file names, for example "uncontrolled".
     */
    abstract protected function photoName(): string;
}
