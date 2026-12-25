<?php

namespace App\Jobs;

use App\Models\Photo;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Imagick;

/**
 * Makes the public sizes of a photo from its private original, which is never changed.
 *
 * Every size is scaled directly from the original and saved once. The colour profile stays, because
 * colours shift without it. All other embedded details (GPS location, camera serial number) go.
 */
class MakeWebSizes implements ShouldQueue
{
    use Queueable;

    private const array WIDTHS = [320, 480, 800, 1200, 1600, 2048, 2560];

    private const int LONGEST_SIDE = 2560;

    private const int QUALITY = 90;

    private const array CACHED_FOREVER = ['CacheControl' => 'public, max-age=31536000, immutable'];

    public int $tries = 3;

    public int $timeout = 80; // Laravel Cloud stops a job after 90 seconds.

    public bool $deleteWhenMissingModels = true;

    public function __construct(public Photo $photo)
    {
        $this->afterCommit();
    }

    public function handle(): void
    {
        $image = $this->readOriginal();
        $widths = $this->widthsFor($image);

        $widths->each(fn (int $width) => Storage::disk('photos')->put(
            $this->photo->webPath($width),
            $this->encode($image, $width),
            self::CACHED_FOREVER,
        ));
        Storage::disk('photos')->put($this->photo->sharePath(), $this->encodeForSharing($image), self::CACHED_FOREVER);

        $this->photo->update(['web_widths' => $widths->all()]);

        if ($this->photo->collection_name !== 'photos') {
            $this->deleteReplacedPhotos();
        }
    }

    private function readOriginal(): Imagick
    {
        $file = sys_get_temp_dir().'/'.Str::uuid().'.'.$this->photo->extension;

        try {
            File::put($file, $this->photo->stream());

            $image = new Imagick;

            if (max($this->photo->width, $this->photo->height) > self::LONGEST_SIDE) {
                // Lets the JPEG decoder shrink while reading, which saves most of the memory. It would enlarge a small photo.
                $image->setOption('jpeg:size', self::LONGEST_SIDE.'x'.self::LONGEST_SIDE);
            }

            $image->readImage($file);
        } finally {
            File::delete($file);
        }

        $image->setFirstIterator();
        $image = $image->getImage();
        $image->autoOrient();

        return $this->withOnlyColourProfile($image);
    }

    private function withOnlyColourProfile(Imagick $image): Imagick
    {
        if ($image->getImageColorspace() === Imagick::COLORSPACE_CMYK) {
            $image->transformImageColorspace(Imagick::COLORSPACE_SRGB);
            $image->stripImage();

            return $image;
        }

        $colourProfile = $image->getImageProfiles('icc')['icc'] ?? null;
        $image->stripImage();

        if ($colourProfile !== null) {
            $image->setImageProfile('icc', $colourProfile);
        }

        return $image;
    }

    /**
     * The fixed widths below the photo's own width, and its own width limited to the longest side.
     *
     * @return Collection<int, int>
     */
    private function widthsFor(Imagick $image): Collection
    {
        $scale = min(1, self::LONGEST_SIDE / max($image->getImageWidth(), $image->getImageHeight()));
        $largest = (int) round($image->getImageWidth() * $scale);

        return collect(self::WIDTHS)
            ->filter(fn (int $width): bool => $width < $largest)
            ->push($largest)
            ->values();
    }

    private function encode(Imagick $image, int $width): string
    {
        $size = clone $image;

        if ($width < $image->getImageWidth()) {
            $size->resizeImage($width, 0, Imagick::FILTER_LANCZOS, 1);
        }

        $size->setImageFormat('webp');
        $size->setImageCompressionQuality(self::QUALITY);
        $size->setOption('webp:use-sharp-yuv', 'true'); // Keeps thin coloured lines crisp.

        return $size->getImageBlob();
    }

    private function encodeForSharing(Imagick $image): string
    {
        $share = clone $image;
        $share->setImageBackgroundColor('white');
        $share->setImageAlphaChannel(Imagick::ALPHACHANNEL_REMOVE);
        $share->resizeImage(...$this->photo->shareSize(), filter: Imagick::FILTER_LANCZOS, blur: 1);
        $share->setImageFormat('jpeg');
        $share->setImageCompressionQuality(85);

        return $share->getImageBlob();
    }

    /**
     * Covers, logos and section images show one photo. Visitors keep seeing the old one until this point.
     */
    private function deleteReplacedPhotos(): void
    {
        Photo::where($this->photo->only('model_type', 'model_id', 'collection_name'))
            ->where('id', '<', $this->photo->id)
            ->get()
            ->each
            ->delete();
    }
}
