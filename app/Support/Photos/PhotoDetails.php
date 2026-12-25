<?php

namespace App\Support\Photos;

use Imagick;

final readonly class PhotoDetails
{
    /**
     * @param  array{make?: string, model?: string, lens?: string, iso?: int, aperture?: float, exposure?: string}|null  $camera
     */
    public function __construct(
        public int $width,
        public int $height,
        public ?array $camera,
    ) {}

    public static function read(string $path): self
    {
        $image = new Imagick;
        $image->pingImage($path);
        $image->setFirstIterator();

        $isSideways = $image->getImageOrientation() >= Imagick::ORIENTATION_LEFTTOP;
        $size = [$image->getImageWidth(), $image->getImageHeight()];
        [$width, $height] = $isSideways ? array_reverse($size) : $size;

        return new self($width, $height, self::camera($image));
    }

    /**
     * @return array{make?: string, model?: string, lens?: string, iso?: int, aperture?: float, exposure?: string}|null
     */
    private static function camera(Imagick $image): ?array
    {
        $exif = array_map(trim(...), $image->getImageProperties('exif:*'));
        $iso = $exif['exif:PhotographicSensitivity'] ?? $exif['exif:ISOSpeedRatings'] ?? null;

        return array_filter([
            'make' => $exif['exif:Make'] ?? null,
            'model' => $exif['exif:Model'] ?? null,
            'lens' => $exif['exif:LensModel'] ?? null,
            'iso' => $iso === null ? null : (int) $iso,
            'aperture' => self::fraction($exif['exif:FNumber'] ?? null),
            'exposure' => self::exposure($exif['exif:ExposureTime'] ?? null),
        ]) ?: null;
    }

    private static function exposure(?string $value): ?string
    {
        $seconds = self::fraction($value);

        return match (true) {
            $seconds === null => null,
            $seconds >= 1 => (string) round($seconds, 1),
            default => '1/'.round(1 / $seconds),
        };
    }

    private static function fraction(?string $value): ?float
    {
        [$top, $bottom] = array_pad(explode('/', (string) $value), 2, '1');

        return (float) $top > 0 && (float) $bottom > 0 ? round((float) $top / (float) $bottom, 6) : null;
    }
}
